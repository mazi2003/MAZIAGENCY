<?php
header('Content-Type: text/html; charset=utf-8');
echo "<h2>Database Diagnostics Script</h2>";

$root_dir = __DIR__;
$env_path = $root_dir . '/.env';

echo "<b>Current Directory:</b> " . htmlspecialchars($root_dir) . "<br>";
echo "<b>Checking .env file:</b> ";
if (file_exists($env_path)) {
    echo "<span style='color:green;font-weight:bold;'>Found!</span><br>";
    echo "<b>Reading .env (passwords hidden):</b><br><pre style='background:#f4f4f4;padding:10px;'>";
    $lines = file($env_path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if (empty($line) || strpos($line, '#') === 0) continue;
        if (strpos($line, '=') !== false) {
            list($name, $val) = explode('=', $line, 2);
            $name = trim($name);
            $val = trim($val);
            if (stripos($name, 'password') !== false || stripos($name, 'key') !== false || stripos($name, 'secret') !== false) {
                $val = "********";
            }
            echo htmlspecialchars("$name = $val") . "\n";
        }
    }
    echo "</pre>";
} else {
    echo "<span style='color:red;font-weight:bold;'>Not Found!</span> (Expected path: " . htmlspecialchars($env_path) . ")<br>";
}

// Check what is currently loaded
echo "<b>Loaded DB Connection Variables:</b><br>";
$env_host = getenv('DB_HOST');
$env_user = getenv('DB_USERNAME');
$env_db   = getenv('DB_DATABASE');
echo "Host: " . htmlspecialchars($env_host ? $env_host : '[EMPTY / DEFAULT]') . "<br>";
echo "Username: " . htmlspecialchars($env_user ? $env_user : '[EMPTY / DEFAULT]') . "<br>";
echo "Database: " . htmlspecialchars($env_db ? $env_db : '[EMPTY / DEFAULT]') . "<br>";

// Manual load test
echo "<br><b>Attempting Manual Load & Connection:</b><br>";
if (file_exists($env_path)) {
    $lines = file($env_path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $dbname = 'mazi_agency';
    foreach ($lines as $line) {
        $line = trim($line);
        if (empty($line) || strpos($line, '#') === 0) continue;
        if (strpos($line, '=') !== false) {
            list($name, $value) = explode('=', $line, 2);
            $name = trim($name);
            $value = trim($value);
            if ((strpos($value, '"') === 0 && strrpos($value, '"') === strlen($value) - 1) ||
                (strpos($value, "'") === 0 && strrpos($value, "'") === strlen($value) - 1)) {
                $value = substr($value, 1, -1);
            }
            if ($name === 'DB_HOST') $host = $value;
            if ($name === 'DB_USERNAME') $user = $value;
            if ($name === 'DB_PASSWORD') $pass = $value;
            if ($name === 'DB_DATABASE') $dbname = $value;
        }
    }
    echo "Parsed from file directly: Host=$host, User=$user, Database=$dbname<br>";
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
        echo "<span style='color:green;font-weight:bold;'>Direct connection successful!</span><br>";
    } catch (PDOException $e) {
        echo "<span style='color:red;font-weight:bold;'>Direct connection failed:</span> " . htmlspecialchars($e->getMessage()) . "<br>";
    }
} else {
    echo "Cannot attempt manual load: .env file is missing.<br>";
}
?>

