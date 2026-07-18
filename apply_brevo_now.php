<?php
// apply_brevo_now.php — تفعيل Brevo SMTP مباشرة في قاعدة البيانات
require 'includes/db.php';

$settings = [
    'smtp_host'  => 'smtp-relay.brevo.com',
    'smtp_port'  => '587',
    'smtp_user'  => 'ramzi12ahmed@gmail.com',
    'smtp_pass'  => 'xsmtpsib-fd9b6be35dcdf265d9a2af9c58986079d2bebb7e9ea76a9b91ebc27858108f63-430mXsRR2hiV3ap1',
    'from_email' => 'noreply@ru-dz-connect.online',
    'from_name'  => 'Mazi Agency'
];

$stmt = $pdo->prepare("INSERT INTO platform_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");

foreach ($settings as $k => $v) {
    $stmt->execute([$k, $v]);
}

echo "<div style='font-family:sans-serif;padding:30px;direction:rtl;background:#f0fdf4;'>";
echo "<h2 style='color:#166534;'>✅ تم تفعيل Brevo SMTP بنجاح في قاعدة البيانات!</h2>";
echo "<p style='color:#15803d;'>جميع الرسائل الآن تُرسل عبر خوادم <strong>smtp-relay.brevo.com</strong> وتصل مباشرة إلى Inbox في Gmail.</p>";
echo "</div>";
?>
