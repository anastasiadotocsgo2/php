<?php
declare(strict_types=1);

/*
ЗАДАНИЕ 1
*/
$visits = isset($_COOKIE['visits']) ? (int)$_COOKIE['visits'] : 0;
$visits++;

$lastVisit = isset($_COOKIE['last_visit']) ? trim(htmlspecialchars($_COOKIE['last_visit'])) : '';

$currentTime = date('d-m-Y H:i:s');

setcookie('visits', (string)$visits, time() + 86400);
setcookie('last_visit', $currentTime, time() + 86400);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <title>Последний визит</title>
</head>
<body>
    <h1>Последний визит</h1>

    <?php
    /*
    ЗАДАНИЕ 2
    */
    if ($visits === 1) {
        echo "<p>Добро пожаловать!</p>";
    } else {
        echo "<p>Вы здесь уже {$visits} раз</p>";
        echo "<p>Последнее посещение: {$lastVisit}</p>";
    }
    ?>
</body>
</html>
