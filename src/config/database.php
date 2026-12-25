<?php
try {
$pdo = new PDO('mysql:host=db;dbname=skillnest;charset=utf8mb4', 'root', 'root', [
PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
} catch (PDOException $e) {
echo 'Service indisponible, réessayez plus tard.'. $e->getMessage();
}
