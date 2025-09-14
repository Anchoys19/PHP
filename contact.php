<?php
$pageTitle = "Контакти - Варіант 12";
$headerText = "Наші контакти";

$menuItems = [
    "index.php" => "Головна",
    "about.php" => "Про нас", 
    "services.php" => "Послуги",
    "gallery.php" => "Галерея",
    "contact.php" => "Контакти"
];

$blockContent = [
    "block1" => "Зв'язатися з нами",
    "block3" => "Контактна інформація", 
    "block4" => "Офіси компанії",
    "block5" => "Форма зворотного зв'язку",
    "block6" => "Дякуємо за звернення"
];

$message = "";
if ($_POST) {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $messageText = $_POST['message'] ?? '';
    
    if ($name && $email && $messageText) {
        $message = "Повідомлення надіслано!";
    } else {
        $message = "Заповніть всі поля.";
    }
}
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
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; }
        .form-group input, .form-group textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        .form-group textarea { height: 80px; }
        .submit-btn { background-color: #4CAF50; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <!-- Блок 1 -->
        <div class="block1">
            <h3>Меню</h3>
            <ul class="menu">
                <?php foreach($menuItems as $link => $title): ?>
                    <li><a href="<?php echo $link; ?>" <?php echo ($link == 'contact.php') ? 'class="active"' : ''; ?>><?php echo $title; ?></a></li>
                <?php endforeach; ?>
            </ul>
            <p><?php echo $blockContent['block1']; ?></p>
        </div>
        
        <!-- Блок 2 -->
        <div class="block2">
            <h1><?php echo $headerText; ?></h1>
            <div class="marker">Форма</div>
        </div>
        
        <!-- Блок 3 -->
        <div class="block3">
            <p><?php echo $blockContent['block3']; ?></p>
            <p>Телефон: +38 044 123-45-67</p>
        </div>
        
        <!-- Блок 4 -->
        <div class="block4">
            <p><?php echo $blockContent['block4']; ?></p>
            <ul>
                <li>Київ - головний офіс</li>
                <li>Львів - філіал</li>
                <li>Одеса - представництво</li>
            </ul>
        </div>
        
        <!-- Блок 5 -->
        <div class="block5">
            <p><?php echo $blockContent['block5']; ?></p>
            
            <?php if ($message): ?>
                <div style="padding: 10px; background-color: #dff0d8; border: 1px solid #d6e9c6; margin-bottom: 15px;">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Ім'я:</label>
                    <input type="text" name="name" required>
                </div>
                
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label>Повідомлення:</label>
                    <textarea name="message" required></textarea>
                </div>
                
                <button type="submit" class="submit-btn">Надіслати</button>
            </form>
            
            <ol style="margin-top: 20px;">
                <li>Заповнити форму</li>
                <li>Надіслати запит</li>
                <li>Отримати відповідь</li>
            </ol>
            
            <img src="images/about.jpg" alt="Контакти" width="30" height="30">
            <a href="index.php">Повернутися на головну</a>
        </div>
        
        <!-- Блок 6 -->
        <div class="block6">
            <div class="marker">WebSolutions</div>
            <div><?php echo $blockContent['block6']; ?></div>
        </div>
    </div>
</body>
</html>