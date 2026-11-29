<?php
declare(strict_types=1);
require_once 'inc/lib.inc.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $cols = abs((int) $_POST['cols']);
    $rows = abs((int) $_POST['rows']);
    $color = trim(strip_tags($_POST['color']));
}
$cols = ($cols ?? 0) ? $cols : 10;
$rows = ($rows ?? 0) ? $rows : 10;
$color = ($color ?? '') ? $color : '#ffff00';
?>

<form action="<?=$_SERVER['REQUEST_URI']?>" method="POST">
    <label>Количество колонок: </label><br>
    <input name='cols' type='number' value='<?=$cols?>'><br>
    
    <label>Количество строк: </label><br>
    <input name='rows' type='number' value='<?=$rows?>'><br>
    
    <label>Цвет: </label><br>
    <input name='color' type='color' value='<?=$color?>'><br><br>
    
    <input type='submit' value='Создать'>
</form>
<br>

<!-- Таблица -->
<?php drawTable($cols, $rows, $color); ?>
