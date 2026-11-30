<?php
header('Content-Type: text/html; charset=utf-8');

$host = 'db';
$dbname = 'portal';
$user = 'portaluser';
$pass = 'portalpass';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    
    $pdo->exec("ALTER TABLE courses MODIFY course_name VARCHAR(255) NOT NULL");
    $pdo->exec("TRUNCATE TABLE courses");
    
    $c1 = html_entity_decode('&#1042;&#1077;&#1073;-&#1088;&#1072;&#1079;&#1088;&#1072;&#1073;&#1086;&#1090;&#1082;&#1072;'); 
    $t1 = html_entity_decode('&#1052;&#1086;&#1088;&#1086;&#1079;&#1086;&#1074; &#1044;.&#1045;.'); 
    
    $c2 = html_entity_decode('&#1041;&#1072;&#1079;&#1099; &#1076;&#1072;&#1085;&#1085;&#1099;&#1093;'); 
    $t2 = html_entity_decode('&#1054;&#1088;&#1083;&#1086;&#1074; &#1040;.&#1042;.'); 
    
    $c3 = html_entity_decode('&#1054;&#1087;&#1090;&#1080;&#1084;&#1080;&#1079;&#1072;&#1094;&#1080;&#1103; &#1074;&#1077;&#1073;-&#1087;&#1088;&#1080;&#1083;&#1086;&#1078;&#1077;&#1085;&#1080;&#1081;'); 
    $t3 = html_entity_decode('&#1040;&#1075;&#1072;&#1092;&#1086;&#1085;&#1086;&#1074;&#1072; &#1040;.&#1042;.'); 

    $stmt = $pdo->prepare("INSERT INTO courses (course_name, teacher) VALUES (?, ?)");
    $stmt->execute([$c1, $t1]);
    $stmt->execute([$c2, $t2]);
    $stmt->execute([$c3, $t3]);

    $stmt = $pdo->query("SELECT course_name, teacher FROM courses");
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h1>Учебный портал</h1>";
    echo "<p>Подключение к базе данных успешно</p>";
    echo "<h2>Список курсов</h2><ul>";
    foreach ($courses as $c) {
        echo "<li>{$c['course_name']} — {$c['teacher']}</li>";
    }
    echo "</ul>";
} catch (PDOException $e) {
    echo "Ошибка подключения к базе данных: " . $e->getMessage();
}
?>