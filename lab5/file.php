<?php
declare(strict_types=1);

/*
ЗАДАНИЕ 1
*/
define('GUEST_FILE', __DIR__ . '/db/messages.txt');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['fname']) && !empty($_POST['lname'])) {
    $fname = htmlspecialchars(trim(strip_tags($_POST['fname'])));
    $lname = htmlspecialchars(trim(strip_tags($_POST['lname'])));
    
    $line = $fname . ' ' . $lname . PHP_EOL;
    
    file_put_contents(GUEST_FILE, $line, FILE_APPEND | LOCK_EX);
    
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <title>Работа с файлами</title>
</head>
<body>
    <h1>Заполните форму</h1>

    <form method="post" action="<?=$_SERVER['PHP_SELF']?>">
        Имя: <input type="text" name="fname" required><br>
        Фамилия: <input type="text" name="lname" required><br>
        <br>
        <input type="submit" value="Отправить!">
    </form>

    <?php
    /*
    ЗАДАНИЕ 2
    */
    if (file_exists(GUEST_FILE)) {
        $lines = file(GUEST_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        
        if (count($lines) > 0) {
            foreach ($lines as $index => $line) {
                $num = $index + 1;
                echo "{$num} {$line}<br>";
            }
        }
        
        $size = filesize(GUEST_FILE);
        echo "<br>Размер файла: {$size} байт";
    }
    ?>
</body>
</html>
