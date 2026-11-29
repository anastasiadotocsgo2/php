<?php
declare(strict_types=1);

$result = null;
$num1 = '';
$num2 = '';
$operator = '+';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $num1 = (float) $_POST['num1'];
    $num2 = (float) $_POST['num2'];
    $operator = $_POST['operator'];

    switch ($operator) {
        case '+': $result = $num1 + $num2; break;
        case '-': $result = $num1 - $num2; break;
        case '*': $result = $num1 * $num2; break;
        case '/':
            if ($num2 == 0) {
                $result = "Ошибка: деление на ноль!";
            } else {
                $result = $num1 / $num2;
            }
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <title>Калькулятор</title>
</head>
<body>
    <h1>Калькулятор</h1>

    <?php if ($result !== null): ?>
        <p>Результат: <?= $num1 ?> <?= $operator ?> <?= $num2 ?> = <?= $result ?></p>
    <?php endif; ?>

    <form action="<?= $_SERVER['PHP_SELF'] ?>" method="post">
        <p>
            <label for="num1">Число 1</label><br>
            <input type="text" name="num1" id="num1" value="<?= htmlspecialchars((string)($_POST['num1'] ?? '')) ?>" required>
        </p>
        <p>
            <label for="operator">Оператор</label><br>
            <select name="operator" id="operator">
                <option value="+" <?= (($_POST['operator'] ?? '') === '+') ? 'selected' : '' ?>>+</option>
                <option value="-" <?= (($_POST['operator'] ?? '') === '-') ? 'selected' : '' ?>>-</option>
                <option value="*" <?= (($_POST['operator'] ?? '') === '*') ? 'selected' : '' ?>>*</option>
                <option value="/" <?= (($_POST['operator'] ?? '') === '/') ? 'selected' : '' ?>>/</option>
            </select>
        </p>
        <p>
            <label for="num2">Число 2</label><br>
            <input type="text" name="num2" id="num2" value="<?= htmlspecialchars((string)($_POST['num2'] ?? '')) ?>" required>
        </p>
        <button type="submit">Считать!</button>
    </form>
</body>
</html>
