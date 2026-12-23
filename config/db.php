<?php // Used by includes/app.php. XAMPP defaults.
$pdo = new PDO('mysql:host=localhost;dbname=shop;charset=utf8mb4', 'root', 'mysql', [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
