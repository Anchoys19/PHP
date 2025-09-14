<?php
$pageTitle = "Галерея - Варіант 12";
$headerText = "Наша галерея";

$menuItems = [
    "index.php" => "Головна",
    "about.php" => "Про нас", 
    "services.php" => "Послуги",
    "gallery.php" => "Галерея",
    "contact.php" => "Контакти"
];

$blockContent = [
    "block1" => "Наші роботи",
    "block3" => "Категорії робіт", 
    "block4" => "Статистика проектів",
    "block5" => "Портфоліо проектів",
    "block6" => "Замовити проект"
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
        .project-list { margin-top: 15px; }
        .project-list li { margin-bottom: 10px; padding: 10px; background-color: #f9f9f9; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <!-- Блок 1 -->
        <div class="block1">
            <h3>Меню</h3>
            <ul class="menu">
                <?php foreach($menuItems as $link => $title): ?>
                    <li><a href="<?php echo $link; ?>" <?php echo ($link == 'gallery.php') ? 'class="active"' : ''; ?>><?php echo $title; ?></a></li>
                <?php endforeach; ?>
            </ul>
            <p><?php echo $blockContent['block1']; ?></p>
        </div>
        
        <!-- Блок 2 -->
        <div class="block2">
            <h1><?php echo $headerText; ?></h1>
            <div class="marker">Проекти</div>
        </div>
        
        <!-- Блок 3 -->
        <div class="block3">
            <p><?php echo $blockContent['block3']; ?></p>
        </div>
        
        <!-- Блок 4 -->
        <div class="block4">
            <p><?php echo $blockContent['block4']; ?></p>
            <ul>
                <li>30+ проектів</li>
                <li>15+ клієнтів</li>
                <li>100% якість</li>
            </ul>
        </div>
        
        <!-- Блок 5 -->
        <div class="block5">
            <p><?php echo $blockContent['block5']; ?></p>
            
            <ol>
                <li>Веб-сайти</li>
                <li>Мобільні додатки</li>
                <li>Інтернет-магазини</li>
            </ol>
            
            <!-- Список проектів замість зображень -->
            <div class="project-list">
                <h4>Наші проекти:</h4>
                <ul>
                    <li>Сайт компанії А - корпоративний сайт з системою управління</li>
                    <li>Додаток Б - мобільний додаток для iOS та Android</li>
                    <li>Магазин В - інтернет-магазин з інтеграцією платіжних систем</li>
                </ul>
            </div>
            
            <a href="services.php">Замовити подібний проект</a>
        </div>
        
        <!-- Блок 6 -->
        <div class="block6">
            <div class="marker">Портфоліо</div>
            <div><?php echo $blockContent['block6']; ?></div>
        </div>
    </div>
</body>
</html>