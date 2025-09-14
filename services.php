<?php
$pageTitle = "Послуги - Варіант 12";
$headerText = "Наші послуги";

$menuItems = [
    "index.php" => "Головна",
    "about.php" => "Про нас", 
    "services.php" => "Послуги",
    "gallery.php" => "Галерея",
    "contact.php" => "Контакти"
];

$blockContent = [
    "block1" => "Список послуг",
    "block3" => "Ціни та тарифи", 
    "block4" => "Додаткова інформація",
    "block5" => "Детальний опис послуг",
    "block6" => "Замовити послуги"
];

$services = [
    "Веб-розробка" => "від 5000 грн",
    "Мобільні додатки" => "від 15000 грн", 
    "SEO оптимізація" => "від 3000 грн"
];
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title><?php echo $pageTitle; ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background-color: #f5f5f5; }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: white;
            min-height: 100vh;
            display: grid;
            grid-template-columns: 200px 1fr 200px;
            grid-template-rows: 100px 150px 1fr 80px;
            gap: 2px;
        }
        
        .block1 { background-color: #f4d4c7; padding: 20px; grid-column: 1; grid-row: 1 / 4; }
        
        /* Блок 2 тепер справа зверху */
        .block2 { background-color: #c7d4f4; padding: 20px; grid-column: 2 / 4; grid-row: 1; display: flex; align-items: center; justify-content: space-between; }
        
        /* Блок 3 по центру під блоком 2 */
        .block3 { background-color: #d4f4c7; padding: 20px; grid-column: 2; grid-row: 2; }
        
        /* Блок 4 під блоком 2 справа */
        .block4 { background-color: #d4f4c7; padding: 20px; grid-column: 3; grid-row: 2 / 4; }
        
        /* Блок 5 під блоком 3 */
        .block5 { background-color: white; padding: 20px; grid-column: 2; grid-row: 3; border: 1px solid #ddd; }
        
        .block6 { background-color: #c7d4f4; padding: 20px; grid-column: 1 / 4; grid-row: 4; display: flex; align-items: center; }
        
        .marker { background-color: white; padding: 10px 20px; border: 2px solid #333; }
        .menu { list-style: none; margin-top: 20px; }
        .menu li { margin-bottom: 10px; }
        .menu a { text-decoration: none; color: #333; display: block; padding: 10px; background-color: rgba(255,255,255,0.7); border-radius: 5px; }
        .menu a:hover, .menu a.active { background-color: #333; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <!-- Блок 1 -->
        <div class="block1">
            <h3>Меню</h3>
            <ul class="menu">
                <?php foreach($menuItems as $link => $title): ?>
                    <li><a href="<?php echo $link; ?>" <?php echo ($link == 'services.php') ? 'class="active"' : ''; ?>><?php echo $title; ?></a></li>
                <?php endforeach; ?>
            </ul>
            <p><?php echo $blockContent['block1']; ?></p>
        </div>
        
        <!-- Блок 2 -->
        <div class="block2">
            <h1><?php echo $headerText; ?></h1>
            <div class="marker">Каталог</div>
        </div>
        
        <!-- Блок 3 -->
        <div class="block3">
            <p><?php echo $blockContent['block3']; ?></p>
        </div>
        
        <!-- Блок 4 -->
        <div class="block4">
            <p><?php echo $blockContent['block4']; ?></p>
            <ul>
                <?php foreach($services as $service => $price): ?>
                    <li><?php echo $service; ?> - <?php echo $price; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        
        <!-- Блок 5 -->
        <div class="block5">
            <p><?php echo $blockContent['block5']; ?></p>
            
            <ol>
                <li>Консультація</li>
                <li>Планування</li>
                <li>Розробка</li>
                <li>Тестування</li>
            </ol>
            
            <img src="images/about.jpg" alt="Послуги" usemap="#servicesMap" width="30" height="30">
            <a href="contact.php">Замовити послугу</a>
            
            <map name="servicesMap">
                <area shape="rect" coords="0,0,75,100" href="gallery.php" alt="Галерея">
                <area shape="rect" coords="75,0,150,100" href="contact.php" alt="Контакти">
            </map>
        </div>
        
        <!-- Блок 6 -->
        <div class="block6">
            <div class="marker">Замовити</div>
            <div><?php echo $blockContent['block6']; ?></div>
        </div>
    </div>
</body>
</html>