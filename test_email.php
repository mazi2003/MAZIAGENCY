<?php
// test_email.php — اختبار إرسال بريد التفعيل الحقيقي
ini_set('display_errors', 1);
error_reporting(E_ALL);

require 'includes/db.php';
require 'includes/mailer.php';

$target_email = $_GET['to'] ?? null;

if (!$target_email) {
    die("<p style='color:red;font-family:sans-serif;'>❌ يرجى تحديد بريد المستلم: <code>?to=EMAIL</code></p>");
}

// جلب إعدادات SMTP للعرض
$settings = getMailSettings();
$use_smtp = !empty($settings['smtp_host']) && !empty($settings['smtp_user']);

echo "<!DOCTYPE html><html lang='ar' dir='rtl'>
<head><meta charset='UTF-8'><title>اختبار البريد</title>
<style>
  body { font-family: 'Segoe UI', sans-serif; padding: 32px; max-width: 700px; margin: auto; background:#f8fafc; }
  .card { background:#fff; border-radius:12px; padding:28px; border:1px solid #e2e8f0; margin-bottom:20px; }
  .badge-ok  { background:#dcfce7; color:#166534; padding:4px 12px; border-radius:99px; font-size:0.82rem; font-weight:700; }
  .badge-err { background:#fee2e2; color:#991b1b; padding:4px 12px; border-radius:99px; font-size:0.82rem; font-weight:700; }
  table td { padding:6px 14px; font-size:0.9rem; }
  table td:first-child { color:#64748b; font-weight:600; }
</style></head><body>";

echo "<div class='card'><h2 style='margin:0 0 16px;'>🔬 اختبار نظام البريد</h2>";
echo "<table>";
echo "<tr><td>المستلم:</td><td><code>{$target_email}</code></td></tr>";
echo "<tr><td>SMTP مُفعَّل:</td><td>" . ($use_smtp ? "<span class='badge-ok'>✅ نعم</span>" : "<span class='badge-err'>❌ لا — يستخدم mail()</span>") . "</td></tr>";
if ($use_smtp) {
    echo "<tr><td>الخادم:</td><td><code>" . htmlspecialchars($settings['smtp_host']) . ":" . htmlspecialchars($settings['smtp_port'] ?: '587') . "</code></td></tr>";
    echo "<tr><td>المرسِل:</td><td><code>" . htmlspecialchars($settings['from_email'] ?? '-') . "</code></td></tr>";
}
echo "</table></div>";

// إرسال الإيميل باستخدام دالة التفعيل الحقيقية
$agency_data = [];
try {
    $stmtA = $pdo->query("SELECT name, primary_color, logo_path FROM agencies LIMIT 1");
    $agency_data = $stmtA->fetch(PDO::FETCH_ASSOC) ?: [];
} catch (Exception $e) {}

$verify_link = 'https://ru-dz-connect.online/?page=verify&token=TEST_TOKEN_123&utm_source=email&utm_medium=verification';

echo "<div class='card'><h3 style='margin:0 0 12px;'>📤 جارٍ الإرسال...</h3>";

$result = sendVerificationEmail($target_email, 'رمزي', $verify_link, $agency_data);

if ($result) {
    echo "<p style='color:#166534;font-size:1.1rem;font-weight:700;'>✅ نجح الإرسال! تحقق من mail-tester.com الآن.</p>";
    echo "<p style='color:#475569;'>تم إرسال رسالة تفعيل حقيقية إلى: <strong>{$target_email}</strong></p>";
} else {
    echo "<p style='color:#991b1b;font-size:1.1rem;font-weight:700;'>❌ فشل الإرسال!</p>";
    echo "<p style='color:#475569;'>تأكد من إعدادات SMTP في لوحة التحكم.</p>";
}

echo "</div>";

// تعليمات SMTP
if (!$use_smtp) {
    echo "<div class='card' style='border-color:#fbbf24;background:#fffbeb;'>
        <h3 style='margin:0 0 10px;color:#92400e;'>⚠️ لم يتم اكتشاف إعدادات SMTP</h3>
        <p style='color:#78350f;margin:0;'>يتم استخدام دالة <code>mail()</code> الافتراضية التي تُصنَّف كـ Spam. 
        يرجى الذهاب إلى <a href='/?page=dashboard&tab=settings'>لوحة التحكم → الإعدادات</a> وإدخال بيانات SMTP (Gmail/SendGrid).</p>
    </div>";
}

echo "</body></html>";
?>
