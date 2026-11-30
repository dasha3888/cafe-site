<?php
$host = 'db';
$dbname = 'portal';
$user = 'portaluser';
$pass = 'portalpass';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    echo "<h1>Каталог услуг</h1>";
    echo "<p>Подключение к базе данных: <b>Успешно</b></p>";
    echo "<p>1. Разработка сайтов<br>
          2. Настройка серверов<br>
          3. Консультации</p>";
} catch (PDOException $e) {
    echo "Ошибка подключения к базе данных: " . $e->getMessage();
}
?>