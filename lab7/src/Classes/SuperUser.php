<?php
declare(strict_types=1);

namespace App\Classes;

require_once 'User.php';

/**
 * Класс SuperUser наследуется от User и имеет роль.
 */
class SuperUser extends User
{
    public string $role;

    /**
     * Конструктор класса SuperUser.
     * 
     * @param string $name Имя.
     * @param string $login Логин.
     * @param string $password Пароль.
     * @param string $role Роль пользователя.
     */
    public function __construct(string $name, string $login, string $password, string $role)
    {
        parent::__construct($name, $login, $password);
        $this->role = $role;
    }

    public function showInfo(): void
    {
        echo "Супер-пользователь: {$this->name} (Логин: {$this->login}, Роль: {$this->role})<br>";
    }
}
