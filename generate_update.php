<?php
// generate_update.php — مولد حزمة التحديث التلقائية الكاملة للموقع المباشر
$files = [
    "index.php",
    "includes/config.php",
    "includes/header.php",
    "includes/sidebar.php",
    "includes/mailer.php",
    "includes/whatsapp.php",
    "pages/dashboard.php",
    "pages/superadmin/dashboard.php",
    "pages/student/dashboard.php",
    "pages/agency/students.php",
    "pages/agency/overview.php",
    "pages/agency/financials.php",
    "pages/agency/settings.php",
    "pages/auth/register_student.php",
    "pages/student_contract.php",
    "pages/print_profile.php",
    "print_contract.php",
    "api/auth_handler.php",
    "assets/css/core.css",
    "assets/css/style.css"
];

$php = "<?php\n";
$php .= "session_start();\n";
$php .= "require_once __DIR__ . '/includes/db.php';\n";
$php .= "\$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);\n";
$php .= "\$msg = '';\n";

// DB Migrations
$php .= "try { \$pdo->exec(\"ALTER TABLE users ADD COLUMN study_level VARCHAR(50) DEFAULT NULL\"); } catch (Exception \$e) {}\n";
$php .= "try { \$pdo->exec(\"ALTER TABLE users ADD COLUMN study_language VARCHAR(50) DEFAULT NULL\"); } catch (Exception \$e) {}\n";
$php .= "try { \$pdo->exec(\"ALTER TABLE users ADD COLUMN prep_year VARCHAR(10) DEFAULT NULL\"); } catch (Exception \$e) {}\n";
$php .= "try { \$pdo->exec(\"ALTER TABLE users ADD COLUMN desired_major VARCHAR(255) DEFAULT NULL\"); } catch (Exception \$e) {}\n";
$php .= "try { \$pdo->exec(\"ALTER TABLE users ADD COLUMN pending_preferences TEXT DEFAULT NULL\"); } catch (Exception \$e) {}\n";
$php .= "try { \$pdo->exec(\"ALTER TABLE agencies ADD COLUMN accent_color VARCHAR(20) DEFAULT '#c5a059'\"); } catch (Exception \$e) {}\n";
$php .= "try { \$pdo->exec(\"UPDATE agencies SET primary_color = '#0c1b33', accent_color = '#c5a059'\"); } catch (Exception \$e) {}\n";
$php .= "try { \$pdo->exec(\"INSERT INTO platform_settings (setting_key, setting_value) VALUES ('currency', 'د.ج') ON DUPLICATE KEY UPDATE setting_value = 'د.ج'\"); } catch (Exception \$e) {}\n";
$php .= "try { \$pdo->exec(\"UPDATE student_invoices SET currency = 'د.ج'\"); } catch (Exception \$e) {}\n";
$php .= "try { \$pdo->exec(\"UPDATE payment_receipts SET currency = 'د.ج'\"); } catch (Exception \$e) {}\n";

foreach ($files as $file) {
    $fullPath = __DIR__ . '/' . $file;
    if (file_exists($fullPath)) {
        $base64 = base64_encode(file_get_contents($fullPath));
        $php .= "\$dir = dirname(__DIR__ . '/$file');\n";
        $php .= "if (!is_dir(\$dir)) { mkdir(\$dir, 0755, true); }\n";
        $php .= "file_put_contents(__DIR__ . '/$file', base64_decode('$base64'));\n";
    }
}

$php .= 'echo "<div style=\"font-family:sans-serif; text-align:center; margin-top:50px;\">";' . "\n";
$php .= 'echo "<h1 style=\"color:green;\">✅ تم التحديث الشامل ورفع أحدث الكود والملفات والعملة والألوان للسيرفر بنجاح!</h1>";' . "\n";
$php .= 'echo "<p><a href=\"/?page=dashboard\" style=\"padding:10px 20px; background:#0c1b33; color:white; text-decoration:none; border-radius:5px;\">اضغط هنا لمعاينة لوحة التحكم والمنصة</a></p>";' . "\n";
$php .= 'echo "</div>";' . "\n";

file_put_contents(__DIR__ . '/update.php', $php);
echo "Full update.php package generated successfully.\n";
?>
