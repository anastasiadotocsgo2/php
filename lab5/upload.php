<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <title>Загрузка файла на сервер</title>
</head>
<body>
    <div>
    <?php
  
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['fupload'])) {
        $file = $_FILES['fupload'];

        if ($file['error'] === UPLOAD_ERR_OK) {
            echo "Имя файла: " . htmlspecialchars($file['name']) . "<br>";
            echo "Размер: " . $file['size'] . "<br>";
            echo "Имя врем. файла: " . $file['tmp_name'] . "<br>";
            echo "Тип: " . $file['type'] . "<br>";
            echo "Код ошибки: " . $file['error'] . "<br><hr>";

            $mime = mime_content_type($file['tmp_name']);
            
            if ($mime === 'image/jpeg') {
                $hashName = hash('sha256', $file['name'] . microtime()) . '.jpg';
                $destination = __DIR__ . '/upload/' . $hashName;

                if (move_uploaded_file($file['tmp_name'], $destination)) {
                    echo "<p style='color:green;'>Файл успешно загружен!</p>";
                    echo "<img src='upload/{$hashName}' width='400' alt='Загруженное фото'>";
                } else {
                    echo "<p style='color:red;'>Ошибка при сохранении файла.</p>";
                }
            } else {
                echo "<p style='color:red;'>Можно загружать только JPEG.</p>";
            }
        } else {
            echo "Ошибка загрузки. Код: " . $file['error'];
        }
    }
    ?>
    </div>

    <form enctype="multipart/form-data" action="<?=$_SERVER['PHP_SELF']?>" method="post">
        <p>
            <input type="hidden" name="MAX_FILE_SIZE" value="10485760">
            <input type="file" name="fupload" required><br>
            <button type="submit">Загрузить</button>
        </p>
    </form>
</body>
</html>
