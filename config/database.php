<?php
$host = 'localhost';
$dbname = 'dbyzvjgmpgoxgz';
$username = 'uccum1oo9ko4y';
$password = 'ahad@server';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
