<?php
declare(strict_types=1);

$messageSent = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['subject']) && !empty($_POST['body'])) {
    $subject = htmlspecialchars(trim(strip_tags($_POST['subject'])));
    $body = htmlspecialchars(trim(strip_tags($_POST['body'])));
    
    $to = 'makaroshka776@mail.ru'; 
    $from = 'admin@center.ogu';
    
=    $headers = [
        'From' => $from,
        'Reply-To' => $from,
        'Content-Type' => 'text/html; charset=UTF-8'
    ];
    
    $headersStr = '';
    foreach ($headers as $key => $value) {
        $headersStr .= "{$key}: {$value}\r\n";
    }

=    if (mail($to, $subject, $body, $headersStr)) {
        $messageSent = true;
    }
}
?>

<!-- Область основного контента -->
<h3>Адрес</h3>
<address>123456 Москва, Малый Американский переулок 21</address>

<?php if ($messageSent): ?>
    <p style="color: green;"><b>Сообщение успешно отправлено!</b></p>
<?php endif; ?>

<h3>Задайте вопрос</h3>
<form method='post' action="<?=$_SERVER['REQUEST_URI']?>">
    <label>Тема письма: </label><br>
    <input name='subject' type='text' size="50" required><br>
    <label>Содержание: </label><br>
    <textarea name='body' cols="50" rows="10" required></textarea><br><br>
    <input type='submit' value='Отправить'>
</form>
