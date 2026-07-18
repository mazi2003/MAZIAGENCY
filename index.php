<?php
// Session Security Settings
ini_set('session.cookie_httponly', 1);
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    ini_set('session.cookie_secure', 1);
}
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_samesite', 'Lax');

session_start();

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/security.php';

$lang = $_SESSION['lang'] ?? 'ar';

// Global CSRF verification for all POST requests routed through index.php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify(false);
}

// ============================================================
// Page routing
// ============================================================
$page = $_GET['page'] ?? '';

// Alias shortcuts
$aliases = [
    'login'          => 'auth/login',
    'register'       => 'auth/register_student',
    'central_login'  => 'auth/login',
];
if (isset($aliases[$page])) $page = $aliases[$page];
if ($page === '') $page = 'home';

$allowed_pages = [
    'home', 'about', 'services', 'universities', '404',
    'dashboard', 'logout', 'verify', 'setup_password',
    'forgot_password', 'reset_password',
    'contract', 'student_contract', 'print_profile',
    'auth/login', 'auth/register_student', 'auth/register_agency',
];

if (!in_array($page, $allowed_pages)) {
    $page = '404';
}

// ============================================================
// Standalone pages (no header/footer)
// ============================================================
$standalone_pages = ['contract', 'student_contract'];
if (in_array($page, $standalone_pages)) {
    $page_path = __DIR__ . "/pages/{$page}.php";
    if (file_exists($page_path)) { include $page_path; exit; }
}

// ============================================================
// Meta / SEO
// ============================================================
$dir          = ($lang === 'ar') ? 'rtl' : 'ltr';
$is_dashboard = ($page === 'dashboard');

$site_name  = htmlspecialchars($AGENCY['name']);
$page_title = $site_name . ' — ' . htmlspecialchars($AGENCY['tagline']);
$meta_desc  = __('hero_subtitle') ?: 'وكالة مازي للدراسة في الخارج — قبول جامعي، تأشيرات، رحلات، سكن، استقبال مطار ودعم طلابي متكامل';
$protocol = 'https://';
$clean_uri = '/';
if ($page !== 'home') {
    $clean_uri = '/?page=' . urlencode($page);
}
$canonical = $protocol . SITE_DOMAIN . $clean_uri;

// Primary color vars
$primary_color   = $AGENCY['primary_color'];
$accent_color    = $AGENCY['accent_color'];
$hex             = ltrim($primary_color, '#');
if (strlen($hex) === 6) {
    $pr = hexdec(substr($hex,0,2));
    $pg = hexdec(substr($hex,2,2));
    $pb = hexdec(substr($hex,4,2));
    $primary_rgb_str = "$pr, $pg, $pb";
} else {
    $primary_rgb_str = '30, 58, 95';
}
// Accent color vars
$ahex = ltrim($accent_color, '#');
if (strlen($ahex) === 6) {
    $ar = hexdec(substr($ahex,0,2));
    $ag = hexdec(substr($ahex,2,2));
    $ab = hexdec(substr($ahex,4,2));
    $accent_rgb_str = "$ar, $ag, $ab";
} else {
    $accent_rgb_str = '201, 162, 39';
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">

    <!-- Security: CSRF Token for JavaScript AJAX requests -->
    <meta name="csrf-token" content="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">

    <!-- ===== SEO ===== -->
    <title><?php echo $page_title; ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($meta_desc); ?>">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?php echo htmlspecialchars($canonical); ?>">
    <link rel="alternate" hreflang="ar" href="<?php echo 'https://' . SITE_DOMAIN . '/?lang=ar' . ($page !== 'home' ? '&page=' . urlencode($page) : ''); ?>">
    <link rel="alternate" hreflang="en" href="<?php echo 'https://' . SITE_DOMAIN . '/?lang=en' . ($page !== 'home' ? '&page=' . urlencode($page) : ''); ?>">
    <link rel="alternate" hreflang="fr" href="<?php echo 'https://' . SITE_DOMAIN . '/?lang=fr' . ($page !== 'home' ? '&page=' . urlencode($page) : ''); ?>">
    <link rel="alternate" hreflang="x-default" href="<?php echo 'https://' . SITE_DOMAIN . '/' . ($page !== 'home' ? '?page=' . urlencode($page) : ''); ?>">

    <!-- Open Graph -->
    <meta property="og:type"        content="website">
    <meta property="og:title"       content="<?php echo $page_title; ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($meta_desc); ?>">
    <meta property="og:url"         content="<?php echo htmlspecialchars($canonical); ?>">
    <?php if (!empty($AGENCY['logo_path'])): ?>
    <meta property="og:image" content="<?php echo htmlspecialchars($AGENCY['logo_path']); ?>">
    <?php endif; ?>

    <!-- Twitter Card -->
    <meta name="twitter:card"        content="summary_large_image">
    <meta name="twitter:title"       content="<?php echo $page_title; ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($meta_desc); ?>">

    <!-- PWA / Mobile -->
    <meta name="theme-color" content="<?php echo htmlspecialchars($primary_color); ?>">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">

    <?php if (!empty($AGENCY['favicon_path'])): ?>
    <link rel="icon" type="image/png" href="<?php echo htmlspecialchars($AGENCY['favicon_path']); ?>">
    <link rel="apple-touch-icon"      href="<?php echo htmlspecialchars($AGENCY['favicon_path']); ?>">
    <?php endif; ?>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://unpkg.com">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/core.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Theme Tokens -->
    <style>
        :root {
            --primary:          <?php echo htmlspecialchars($primary_color); ?>;
            --primary-color:    <?php echo htmlspecialchars($primary_color); ?>;
            --primary-rgb:      <?php echo $primary_rgb_str; ?>;
            --accent:           <?php echo htmlspecialchars($accent_color); ?>;
            --accent-rgb:       <?php echo $accent_rgb_str; ?>;
            --danger:           #c8102e;
            --danger-rgb:       200, 16, 46;
            --primary-gradient: linear-gradient(135deg, <?php echo htmlspecialchars($primary_color); ?> 0%, #0c1b33 100%);
            --accent-gradient:  linear-gradient(135deg, <?php echo htmlspecialchars($accent_color); ?> 0%, #c8102e 100%);
            --hero-gradient:    linear-gradient(165deg, #0c1b33 0%, <?php echo htmlspecialchars($primary_color); ?> 50%, #c8102e 100%);
            --dark-gradient:    linear-gradient(180deg, #0c1b33 0%, <?php echo htmlspecialchars($primary_color); ?> 100%);
        }
    </style>

    <?php if ($is_dashboard): ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
    <?php endif; ?>

    <!-- Structured Data -->
    <?php if (!$is_dashboard): ?>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "EducationalOrganization",
        "name": "<?php echo addslashes($site_name); ?>",
        "url": "https://<?php echo $_SERVER['HTTP_HOST'] ?? SITE_DOMAIN; ?>",
        "description": "<?php echo addslashes($meta_desc); ?>",
        "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "<?php echo addslashes($AGENCY['phone']); ?>",
            "contactType": "customer support"
        }
    }
    </script>
    <?php endif; ?>
</head>
<body dir="<?php echo $dir; ?>">

    <!-- Anti-FOUC Body Script -->
    <script>
        (function() {
            try {
                const savedTheme = localStorage.getItem('theme');
                if (savedTheme === 'dark' || (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.body.classList.add('dark-theme');
                }
            } catch(e) {}
        })();
    </script>

    <?php if (!$is_dashboard): ?>
    <!-- Background Blobs -->
    <div class="bg-shape blob-1" aria-hidden="true"></div>
    <div class="bg-shape blob-2" aria-hidden="true"></div>
    <div class="bg-shape blob-3" aria-hidden="true"></div>

    <?php include __DIR__ . '/includes/header.php'; ?>
    <main class="main-content" id="main-content">
        <?php
        $page_path = __DIR__ . "/pages/{$page}.php";
        if (file_exists($page_path)) include $page_path;
        else include __DIR__ . '/pages/home.php';
        ?>
    </main>
    <?php include __DIR__ . '/includes/footer.php'; ?>

    <!-- WhatsApp Float Button -->
    <?php if (!empty($AGENCY['whatsapp'])): 
        $wa_number = preg_replace('/[^0-9]/', '', $AGENCY['whatsapp']);
    ?>
    <a href="https://wa.me/<?php echo $wa_number; ?>?text=<?php echo urlencode('مرحباً، أريد الاستفسار عن الدراسة في الخارج'); ?>"
       class="whatsapp-float"
       target="_blank"
       rel="noopener"
       aria-label="تواصل عبر واتساب"
       title="تواصل معنا عبر واتساب">
        <i class='bx bxl-whatsapp'></i>
    </a>
    <?php endif; ?>

    <?php else: ?>
    <!-- Dashboard Layout -->
    <?php include __DIR__ . "/pages/dashboard.php"; ?>
    <?php endif; ?>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.js" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // AOS init
            if (typeof AOS !== 'undefined') {
                AOS.init({ duration: 700, once: true, offset: 80, easing: 'ease-out-cubic' });
            }

            // Dark Mode
            const themeToggle = document.getElementById('theme-toggle');
            if (themeToggle) {
                const savedTheme = localStorage.getItem('theme');
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                const isDarkActive = savedTheme === 'dark' || (!savedTheme && prefersDark);
                
                if (isDarkActive) {
                    document.body.classList.add('dark-theme');
                    themeToggle.innerHTML = "<i class='bx bx-sun'></i>";
                } else {
                    document.body.classList.remove('dark-theme');
                    themeToggle.innerHTML = "<i class='bx bx-moon'></i>";
                }

                themeToggle.addEventListener('click', () => {
                    document.body.classList.toggle('dark-theme');
                    const isDark = document.body.classList.contains('dark-theme');
                    themeToggle.innerHTML = isDark ? "<i class='bx bx-sun'></i>" : "<i class='bx bx-moon'></i>";
                    localStorage.setItem('theme', isDark ? 'dark' : 'light');
                });
            }

            // Header scroll shrink
            const header = document.querySelector('.glass-header');
            if (header) {
                window.addEventListener('scroll', () => {
                    if (window.scrollY > 80) {
                        header.style.boxShadow = 'var(--shadow-md)';
                        header.style.backdropFilter = 'blur(24px) saturate(200%)';
                    } else {
                        header.style.boxShadow = '';
                        header.style.backdropFilter = '';
                    }
                }, { passive: true });
            }
        });

        // Global CSRF Injector for all forms
        document.addEventListener('submit', function(e) {
            const form = e.target;
            // Only inject if it's a POST form and doesn't already have the token
            if (form.tagName === 'FORM' && form.method.toUpperCase() === 'POST') {
                if (!form.querySelector('input[name="_csrf_token"]')) {
                    const meta = document.querySelector('meta[name="csrf-token"]');
                    if (meta) {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = '_csrf_token';
                        input.value = meta.getAttribute('content');
                        form.appendChild(input);
                    }
                }
            }
        });


    </script>
</body>
</html>
