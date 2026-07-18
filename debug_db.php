<?php
require 'includes/db.php';
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

try {
    $pdo->exec("ALTER TABLE users ADD COLUMN study_level VARCHAR(50) DEFAULT NULL");
    echo "Added study_level.\n";
} catch(Exception $e) { echo $e->getMessage() . "\n"; }

try {
    $stmt = $pdo->prepare("UPDATE users SET study_level = 'Test' WHERE id = 1");
    $stmt->execute();
    echo "Updated successfully.\n";
} catch(Exception $e) { echo $e->getMessage() . "\n"; }

try {
    $stmt = $pdo->query("SELECT id, name, study_level FROM users LIMIT 3");
    print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch(Exception $e) { echo $e->getMessage() . "\n"; }
?>
