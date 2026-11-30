<?php
$host='db';$dbname='portal';$user='portaluser';$pass='portalpass';
try{
$pdo=new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4",$user,$pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
$pdo->exec("CREATE TABLE IF NOT EXISTS menu(id INT AUTO_INCREMENT PRIMARY KEY,dish VARCHAR(255),price INT)");
if($_SERVER['REQUEST_METHOD']==='POST'&&!empty($_POST['dish'])){
$stmt=$pdo->prepare("INSERT INTO menu(dish,price)VALUES(?,?)");
$stmt->execute([$_POST['dish'],$_POST['price']]);}
$stmt=$pdo->query("SELECT dish,price FROM menu");
$dishes=$stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <!-- 1. Оптимизированный Title -->
    <title>Меню кафе — Вкусная еда с доставкой | Наше Кафе</title>
    <!-- 2. Мета-описание (Description) -->
    <meta name="description" content="Актуальное меню нашего кафе: паста, блины, салаты. Быстрая доставка и уютная атмосфера. Заходите!">
    <!-- 3. Микроразметка для поисковиков -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Restaurant",
      "name": "Наше Кафе",
      "servesCuisine": "Русская, Европейская",
      "priceRange": ")"
    }
    </script>
</head>
<body>
    <!-- 4. Правильный H1 (только один на страницу) -->
    <h1>Меню кафе — Добро пожаловать!</h1>
    
    <form method="POST"><input type="text" name="dish" placeholder="Блюдо" required> <input type="number" name="price" placeholder="Цена" required> <button>Добавить</button></form><br>

    <?php if(count($dishes)>0): ?>
        <ul>
        <?php foreach($dishes as $d): ?>
            <li><?= $d['dish'] ?> — <?= $d['price'] ?> руб.</li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <!-- 5. Перелинковка (ссылки на другие разделы) -->
    <hr>
    <p>Смотрите также:</p>
    <ul>
        <li><a href="/about">О нашем кафе</a></li>
        <li><a href="/contacts">Контакты и адрес</a></li>
        <li><a href="/delivery">Условия доставки</a></li>
    </ul>
</body>
</html>
<?php
}catch(PDOException $e){echo "Ошибка: ".$e->getMessage();}
?>