<?php
// update_agency_theme.php — تحديث لون الوكالة في قاعدة البيانات إلى الكحلي والأحمر والذهبي للشعار الرسمي
require 'includes/db.php';

try {
    // إضافة عمود accent_color إن لم يكن موجوداً
    try {
        $pdo->exec("ALTER TABLE agencies ADD COLUMN accent_color VARCHAR(20) DEFAULT '#c5a059'");
    } catch (Exception $e) {}

    // تحديث لون الوكالة إلى الكحلي الملكي
    $stmt = $pdo->prepare("UPDATE agencies SET primary_color = '#0c1b33'");
    $stmt->execute();

    try {
        $pdo->exec("UPDATE agencies SET accent_color = '#c5a059'");
    } catch (Exception $e) {}

    // تحديث التفضيلات العامة لجميع اللوحات
    $pdo->exec("INSERT INTO platform_settings (setting_key, setting_value) VALUES ('primary_color', '#0c1b33') ON DUPLICATE KEY UPDATE setting_value = '#0c1b33'");
    $pdo->exec("INSERT INTO platform_settings (setting_key, setting_value) VALUES ('currency', 'د.ج') ON DUPLICATE KEY UPDATE setting_value = 'د.ج'");
    $pdo->exec("UPDATE student_invoices SET currency = 'د.ج'");
    $pdo->exec("UPDATE payment_receipts SET currency = 'د.ج'");

    echo "<h2 style='color:green;padding:20px;font-family:sans-serif;direction:rtl;'>✅ تم تحديث ألوان الوكالة والعملة في قاعدة البيانات حياً إلى الكحلي والذهبي والدينار الجزائري بنجاح!</h2>";
} catch (Exception $e) {
    echo "<h2 style='color:red;padding:20px;font-family:sans-serif;'>خطأ: " . htmlspecialchars($e->getMessage()) . "</h2>";
}
?>
