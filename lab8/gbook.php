<?php
declare(strict_types=1);
/* ЗАДАНИЕ 1
- Создайте файл config.php и определите в нём константы DB_NAME, DB_USER, DB_PASSWORD, DB_HOST, DB_CHARSET
- С помощью require_once подключите config.php 
- Подключитесь к серверу MySQL, выберите базу данных
- Установите кодировку по умолчанию для текущего соединения
- Проверьте, была ли корректным образом отправлена форма
- Если она была отправлена: отфильтруйте полученные данные 
  с помощью функций trim(), htmlspecialchars() и mysqli_real_escape_string(),
  сформируйте SQL-оператор на вставку данных в таблицу msgs и выполните его с помощью функции mysqli_query(). 
  После этого с помощью функции header() выполните перезапрос страницы, 
  чтобы избавиться от информации, переданной через форму
*/
require_once 'config.php';

// Подключение к БД
$link = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
if (!$link) {
    die('Ошибка подключения: ' . mysqli_connect_error());
}
mysqli_set_charset($link, DB_CHARSET);

// Обработка добавления записи (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($link, htmlspecialchars(trim($_POST['name'] ?? '')));
    $email = mysqli_real_escape_string($link, htmlspecialchars(trim($_POST['email'] ?? '')));
    $msg = mysqli_real_escape_string($link, htmlspecialchars(trim($_POST['msg'] ?? '')));

    if (!empty($name) && !empty($msg)) {
        $sql = "INSERT INTO msgs (name, email, msg) VALUES ('$name', '$email', '$msg')";
        mysqli_query($link, $sql);
        // Перезапрос страницы
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
}

/*
ЗАДАНИЕ 3
- Проверьте, был ли запрос методом GET на удаление записи
- Если он был: отфильтруйте полученные данные,
  сформируйте SQL-оператор на удаление записи и выполните его.
  После этого выполните перезапрос страницы, чтобы избавиться от информации, переданной методом GET
*/
if (isset($_GET['del'])) {
    $id = (int)$_GET['del'];
    if ($id > 0) {
        $sql = "DELETE FROM msgs WHERE id = $id";
        mysqli_query($link, $sql);
        // Перезапрос страницы (ИСПРАВЛЕНО ЗДЕСЬ)
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<title>Гостевая книга</title>
</head>
<body>

<h1>Гостевая книга</h1>

<form action="<?= $_SERVER['PHP_SELF'] ?>" method="post">
    Ваше имя:<br>
    <input type="text" name="name" required><br>
    Ваш E-mail:<br>
    <input type="email" name="email"><br>
    Сообщение:<br>
    <textarea name="msg" cols="50" rows="5" required></textarea><br>
    <br>
    <input type="submit" value="Добавить!">
</form>

<?php
/*
ЗАДАНИЕ 2
- Сформируйте SQL-оператор на выборку всех данных из таблицы
  msgs в обратном порядке и выполните его. Результат выборки
  сохраните в переменной.
- Закройте соединение с БД
-	С помощью функции mysqli_num_rows() получите количество рядов результата выборки и выведите его на экран
- В цикле функцией mysqli_fetch_assoc() получите очередной ряд результата выборки в виде ассоциативного массива.
  Таким образом, используя этот цикл, выведите на экран все сообщения, а также информацию
  об авторе каждого сообщения. После каждого сообщения сформируйте ссылку для удаления этой
  записи. Информацию об идентификаторе удаляемого сообщения передавайте методом GET. 
  Для каждой ссылки добавьте в обработчик onclick запрос на подверждение удаления записи.
*/
$sql = "SELECT * FROM msgs ORDER BY id DESC";
$result = mysqli_query($link, $sql);
$num = mysqli_num_rows($result);
mysqli_close($link);

echo "<p>Записей в гостевой книге: $num</p>";

if ($num > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<hr>";
        echo "<strong>" . htmlspecialchars($row['name']) . "</strong>";
        if (!empty($row['email'])) {
            echo " (" . htmlspecialchars($row['email']) . ")";
        }
        echo "<p>" . nl2br(htmlspecialchars($row['msg'])) . "</p>";
        
        // Ссылка на удаление с подтверждением
        echo "<div style='text-align: right;'>";
        echo "<a href='?del={$row['id']}' onclick=\"return confirm('Вы уверены, что хотите удалить это сообщение?');\">Удалить</a>";
        echo "</div>";
    }
}
?>

</body>
</html>
