<?php 
$pageTitle = "Варіант 12 - Головна";
$headerText = "IT-студія WebSolutions";

$menuItems = [
    "index.php" => "Головна",
    "about.php" => "Про нас", 
    "services.php" => "Послуги",
    "gallery.php" => "Галерея",
    "contact.php" => "Контакти"
];

$blockContent = [
    "block1" => "Ласкаво просимо до нашої IT-студії! Ми спеціалізуємося на створенні сучасних веб-рішень для вашого бізнесу.",
    "block3" => "Ласкаво просимо!", 
    "block4" => "Наші переваги",
    "block5" => "Чому обирають нас",
    "block6" => "© 2024 IT-студія WebSolutions. Всі права захищені."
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
        .welcome-text { font-size: 18px; line-height: 1.6; }
    </style>
</head>
<body>
    <div class="container">
        <!-- Блок 1 -->
        <div class="block1">
            <h3>Меню</h3>
            <ul class="menu">
                <?php foreach($menuItems as $link => $title): ?>
                    <li><a href="<?php echo $link; ?>" <?php echo ($link == 'index.php') ? 'class="active"' : ''; ?>><?php echo $title; ?></a></li>
                <?php endforeach; ?>
            </ul>
            <p><?php echo $blockContent['block1']; ?></p>
        </div>
        
        <!-- Блок 2 -->
        <div class="block2">
            <h1><?php echo $headerText; ?></h1>
            <div class="marker">Інновації</div>
        </div>
        
        <!-- Блок 3 -->
        <div class="block3">
            <p class="welcome-text"><?php echo $blockContent['block3']; ?><br>
            Ми - команда професіоналів, яка створює якісні веб-рішення для бізнесу. 
            Від простих сайтів-візиток до складних інтернет-магазинів та корпоративних порталів.</p>
        </div>
        
        <!-- Блок 4 -->
        <div class="block4">
            <p><strong><?php echo $blockContent['block4']; ?></strong></p>
            <ul>
                <li>Сучасні технології розробки</li>
                <li>Індивідуальний підхід до кожного клієнта</li>
                <li>Технічна підтримка 24/7</li>
                <li>Конкурентні ціни</li>
                <li>Гарантія якості</li>
            </ul>
        </div>
        
        <!-- Блок 5 -->
        <div class="block5">
            <p><strong><?php echo $blockContent['block5']; ?></strong></p>
            <ol>
                <li><strong>Досвід</strong> - понад 5 років на ринку IT-послуг</li>
                <li><strong>Портфоліо</strong> - більше 100 успішних проектів</li>
                <li><strong>Команда</strong> - кваліфіковані спеціалісти</li>
                <li><strong>Терміни</strong> - дотримуємося дедлайнів</li>
                <li><strong>Якість</strong> - гарантія на всі роботи</li>
            </ol>
            
            <p style="margin-top: 15px;">Зв'яжіться з нами вже сьогодні, щоб обговорити ваш проект!</p>
        </div>
        
        <!-- Блок 6 -->
        <div class="block6">
            <div class="marker">WebSolutions</div>
            <div><?php echo $blockContent['block6']; ?></div>
        </div>
    </div>
</body>
</html>