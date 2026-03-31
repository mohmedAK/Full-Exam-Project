<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306', 'root', '');
    $pdo->exec('CREATE DATABASE IF NOT EXISTS `exam_project` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;');
    echo 'Database created successfully' . PHP_EOL;
} catch (PDOException $e) {
    echo 'Connection failed: ' . $e->getMessage() . PHP_EOL;
    exit(1);
}
