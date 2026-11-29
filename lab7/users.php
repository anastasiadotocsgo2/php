<?php
declare(strict_types=1);

require 'src/Classes/User.php';

use App\Classes\User;

$user1 = new User('Иван', 'ivan_01', 'pass123');
$user2 = new User('Анна', 'anna_02', 'qwerty');
$user3 = new User('Петр', 'petr_03', '12345');

$user1->showInfo();
$user2->showInfo();
$user3->showInfo();
