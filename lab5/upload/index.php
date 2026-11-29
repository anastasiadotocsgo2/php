<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <title>Галерея загруженных файлов</title>
    <style>
        .gallery { display: flex; flex-wrap: wrap; gap: 15px; }
        .gallery img { width: 200px; height: 200px; object-fit: cover; border: 2px solid #ccc; border-radius: 8px; }
    </style>
</head>
<body>
    <h1>Галерея загруженных файлов</h1>
    <div class="gallery">
        <?php
        $files = scandir(__DIR__);
        
        foreach ($files as $file) {
            if (is_file(__DIR__ . '/' . $file) && $file !== 'index.php' && $file !== '.htaccess') {
                $mime = mime_content_type(__DIR__ . '/' . $file);
                
                if (str_starts_with($mime, 'image/')) {
                    echo "<a href='{$file}' target='_blank'><img src='{$file}' alt='{$file}'></a>";
                }
            }
        }
        ?>
    </div>
</body>
</html>
