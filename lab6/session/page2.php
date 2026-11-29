<?php
declare(strict_types=1);
session_start();

include('savepage.inc.php');
?>
<!doctype html>
<html lang="ru">
<head>
    <title>Страница 2</title>
</head>
<body>
    <h1>Страница 2</h1>
    <?php
    include('menu.inc.php');
    include('visited.inc.php');
    ?>
</body>
</html>
