<?php
// test_connection.php
header('Content-Type: text/plain');
echo "Testing MySQL Connection...\n\n";

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'bitbarc8_karsongs';

try {
    // Test with basic MySQLi first
    echo "1. Testing with MySQLi...\n";
    $mysqli = new mysqli($host, $username, $password, $database);

    if ($mysqli->connect_error) {
        echo "✗ MySQLi Failed: " . $mysqli->connect_error . "\n";
    } else {
        echo "✓ MySQLi Connected Successfully!\n";
        echo "   Server: " . $mysqli->server_info . "\n";
        echo "   Host: " . $mysqli->host_info . "\n";
        $mysqli->close();
    }
} catch (Exception $e) {
    echo "✗ MySQLi Exception: " . $e->getMessage() . "\n";
}

echo "\n2. Testing with PDO...\n";
try {
    $pdo = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✓ PDO Connected Successfully!\n";

    // Check if songs table exists
    $tables = $pdo->query("SHOW TABLES LIKE 'songs'")->fetchAll();
    if (count($tables) > 0) {
        echo "✓ 'songs' table exists\n";

        // Count songs
        $count = $pdo->query("SELECT COUNT(*) as total FROM songs")->fetch()['total'];
        echo "✓ Total songs in database: " . $count . "\n";
    } else {
        echo "✗ 'songs' table does NOT exist\n";
    }
} catch (PDOException $e) {
    echo "✗ PDO Failed: " . $e->getMessage() . "\n";
}

echo "\n3. Testing Server Environment...\n";
echo "PHP Version: " . PHP_VERSION . "\n";
echo "MySQLi Enabled: " . (extension_loaded('mysqli') ? 'Yes' : 'No') . "\n";
echo "PDO MySQL Enabled: " . (extension_loaded('pdo_mysql') ? 'Yes' : 'No') . "\n";
