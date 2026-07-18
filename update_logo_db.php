<?php
require 'includes/db.php';

try {
    $pdo->exec("UPDATE agencies SET logo_path = 'assets/images/logo.png', logo_url = 'assets/images/logo.png'");
    echo "<h3 style='color:green'>✅ Updated agencies table logo_path to assets/images/logo.png</h3>";
} catch (Exception $e) {
    echo "<p style='color:red'>Agencies update: " . $e->getMessage() . "</p>";
}

try {
    $pdo->exec("INSERT INTO platform_settings (setting_key, setting_value) VALUES ('agency_logo', 'assets/images/logo.png') ON DUPLICATE KEY UPDATE setting_value = 'assets/images/logo.png'");
    echo "<h3 style='color:green'>✅ Updated platform_settings agency_logo</h3>";
} catch (Exception $e) {
    echo "<p style='color:red'>Settings update: " . $e->getMessage() . "</p>";
}
?>
