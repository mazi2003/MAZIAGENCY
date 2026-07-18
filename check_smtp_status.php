<?php
// check_smtp_status.php — فحص حالة SMTP على السيرفر المباشر
require 'includes/db.php';

echo "<body style='font-family:sans-serif;padding:30px;direction:rtl;'>";
echo "<h2>🔍 فحص إعدادات SMTP في المنصة</h2>";

$stmt = $pdo->query("SELECT setting_key, setting_value FROM platform_settings WHERE setting_key LIKE 'smtp_%' OR setting_key LIKE 'from_%'");
$settings = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

echo "<table border='1' cellpadding='8' style='border-collapse:collapse;margin-bottom:20px;'>";
echo "<tr><th>الإعداد</th><th>القيمة الحاليّة</th></tr>";
foreach (['smtp_host', 'smtp_port', 'smtp_user', 'smtp_pass', 'from_email', 'from_name'] as $key) {
    $val = $settings[$key] ?? ' غير محدد';
    if ($key === 'smtp_pass' && !empty($val)) $val = '••••••••';
    echo "<tr><td><code>{$key}</code></td><td><strong>{$val}</strong></td></tr>";
}
echo "</table>";

$use_smtp = !empty($settings['smtp_host']) && !empty($settings['smtp_user']);
if ($use_smtp) {
    echo "<p style='color:green;font-weight:bold;'>✅ نظام SMTP مفعل بالأداء الكامل.</p>";
} else {
    echo "<p style='color:red;font-weight:bold;'>⚠️ نظام SMTP غير مفعل في قاعدة البيانات! الإرسال يتم حالياً بواسطة دالة mail() الافتراضية، وهو السبب الرئيسي لوصول الرسائل إلى Spam في Gmail.</p>";
}
echo "</body>";
?>
