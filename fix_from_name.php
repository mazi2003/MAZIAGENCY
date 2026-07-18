<?php
require 'includes/db.php';

// تحديث اسم المرسل في قاعدة البيانات
$stmt = $pdo->prepare("UPDATE platform_settings SET setting_value = ? WHERE setting_key = 'from_name'");
$result = $stmt->execute(['Mazi Agency']);

if ($result && $stmt->rowCount() > 0) {
    echo "<h2 style='color:green;font-family:sans-serif;'>✅ تم تغيير اسم المرسل إلى: <strong>Mazi Agency</strong></h2>";
} else {
    // إذا لم يكن السجل موجوداً، نضيفه
    $stmt2 = $pdo->prepare("INSERT INTO platform_settings (setting_key, setting_value) VALUES ('from_name', 'Mazi Agency') ON DUPLICATE KEY UPDATE setting_value = 'Mazi Agency'");
    $stmt2->execute();
    echo "<h2 style='color:green;font-family:sans-serif;'>✅ تم إضافة وتعيين اسم المرسل: <strong>Mazi Agency</strong></h2>";
}

// عرض القيمة الحالية للتأكيد
$check = $pdo->query("SELECT setting_value FROM platform_settings WHERE setting_key = 'from_name'")->fetchColumn();
echo "<p style='font-family:sans-serif;'>القيمة الحالية في قاعدة البيانات: <strong>{$check}</strong></p>";
echo "<p style='font-family:sans-serif;color:#666;'>يمكنك حذف هذا الملف من السيرفر بعد التأكيد.</p>";
?>
