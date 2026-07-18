<?php
// update_currency_dzd.php — تغيير العملة إلى الدينار الجزائري في قاعدة البيانات
require 'includes/db.php';

try {
    $pdo->exec("UPDATE agencies SET currency = 'د.ج' WHERE currency IS NULL OR currency = '$' OR currency = 'USD'");
    $pdo->exec("UPDATE student_invoices SET currency = 'د.ج' WHERE currency IS NULL OR currency = '$' OR currency = 'USD'");
    $pdo->exec("UPDATE payment_receipts SET currency = 'د.ج' WHERE currency IS NULL OR currency = '$' OR currency = 'USD'");
    $pdo->exec("INSERT INTO platform_settings (setting_key, setting_value) VALUES ('currency', 'د.ج') ON DUPLICATE KEY UPDATE setting_value = 'د.ج'");
    echo "<h2 style='color:green;font-family:sans-serif;padding:20px;direction:rtl;'>✅ تم تحديث العملة الافتراضية في قاعدة البيانات إلى الدينار الجزائري (د.ج)!</h2>";
} catch (Exception $e) {
    echo "<h2 style='color:red;font-family:sans-serif;padding:20px;direction:rtl;'>خطأ: " . htmlspecialchars($e->getMessage()) . "</h2>";
}
?>
