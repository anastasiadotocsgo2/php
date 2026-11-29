<?php
declare(strict_types=1);

use App\Classes\User;
use App\Classes\SuperUser;

spl_autoload_register(function (string $className): void {
    $classPath = str_replace('App\\', 'src/', $className);
    $file = __DIR__ . '/' . str_replace('\\', '/', $classPath) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

$user1 = new User('Иван', 'ivan_01', 'pass123');
$user2 = new User('Анна', 'anna_02', 'qwerty');
$user3 = new User('Петр', 'petr_03', '12345');

$user1->showInfo();
$user2->showInfo();
$user3->showInfo();

$admin = new SuperUser('Админ', 'admin_root', 'secret', 'Администратор');
$admin->showInfo();
