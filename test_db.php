<?php
require_once __DIR__.'/includes/db.php';

try {
    $stmt = $pdo->query("SELECT 1");
    echo "Koneksi database berhasil!";
    echo "<pre>";
    print_r($pdo->getAvailableDrivers());
    echo "</pre>";
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>