<?php
require 'includes/db.php';
$stmt = $pdo->query("SELECT setting_key, setting_value FROM platform_settings WHERE setting_key LIKE 'smtp_%' OR setting_key LIKE 'from_%'");
$settings = $stmt->fetchAll(PDO::FETCH_ASSOC);
print_r($settings);
?>
