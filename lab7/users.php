<?php
declare(strict_types=1);

require 'src/Classes/User.php';
require 'src/Classes/SuperUser.php';

use App\Classes\User;
use App\Classes\SuperUser;

$user1 = new User('Иван', 'ivan_01', 'pass123');
$user2 = new User('Анна', 'anna_02', 'qwerty');
$user3 = new User('Петр', 'petr_03', '12345');

$user1->showInfo();
$user2->showInfo();
$user3->showInfo();

$admin = new SuperUser('Админ', 'admin_root', 'secret', 'Администратор');
$admin->showInfo();
