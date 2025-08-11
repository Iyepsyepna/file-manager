<?php
// Buat variabel $pdo global
global $pdo;

try {
    $pdo = new PDO("mysql:host=localhost;dbname=file_manager_db", "root", "");
    // ... set attributes ...
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>