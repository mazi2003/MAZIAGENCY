<?php
require 'includes/db.php';

try {
    $pdo->exec("ALTER TABLE universities ADD COLUMN agency_id INTEGER NULL");
    echo "Added agency_id to universities table successfully.\n";
} catch (Exception $e) {
    if (strpos($e->getMessage(), 'duplicate column name') !== false || strpos($e->getMessage(), 'already exists') !== false) {
        echo "Column agency_id already exists.\n";
    } else {
        echo "Error: " . $e->getMessage() . "\n";
    }
}
?>
