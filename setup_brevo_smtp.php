<?php
// setup_brevo_smtp.php — تفعيل Brevo SMTP مباشرة في قاعدة البيانات
require 'includes/db.php';

$brevo_user = $_GET['user'] ?? 'ramzi12ahmed@gmail.com';
$brevo_pass = 'xsmtpsib-fd9b6be35dcdf265d9a2af9c58986079d2bebb7e9ea76a9b91ebc27858108f63-430mXsRR2hiV3ap1';

$settings = [
    'smtp_host'  => 'smtp-relay.brevo.com',
    'smtp_port'  => '587',
    'smtp_user'  => $brevo_user,
    'smtp_pass'  => $brevo_pass,
    'from_email' => 'noreply@ru-dz-connect.online',
    'from_name'  => 'Mazi Agency'
];

$stmt = $pdo->prepare("INSERT INTO platform_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");

foreach ($settings as $k => $v) {
    $stmt->execute([$k, $v]);
}

echo "<div style='font-family:sans-serif;padding:30px;direction:rtl;'>";
echo "<h2 style='color:green;'>✅ تم حفظ إعدادات Brevo SMTP في قاعدة البيانات بنجاح!</h2>";
echo "<ul>";
echo "<li><strong>SMTP Host:</strong> smtp-relay.brevo.com</li>";
echo "<li><strong>SMTP Port:</strong> 587</li>";
echo "<li><strong>SMTP User:</strong> " . htmlspecialchars($brevo_user) . "</li>";
echo "<li><strong>From Email:</strong> noreply@ru-dz-connect.online</li>";
echo "<li><strong>From Name:</strong> Mazi Agency</li>";
echo "</ul>";
echo "<p style='color:blue;'>يمكنك الآن تجربة إرسال إيميل تفعيل جديد للتحقق من وصوله مباشرة إلى Inbox.</p>";
echo "</div>";
?>
