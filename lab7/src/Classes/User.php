<?php
declare(strict_types=1);

namespace App\Classes;

/**
 * Класс User представляет обычного пользователя.
 */
class User
{
    public string $name;
    public string $login;
    private string $password;

    /**
     * Конструктор класса User с продвижением свойств (PHP 8.0+).
     * 
     * @param string $name Имя пользователя.
     * @param string $login Логин пользователя.
     * @param string $password Пароль пользователя.
     */
    public function __construct(string $name, string $login, string $password)
    {
        $this->name = $name;
        $this->login = $login;
        $this->password = $password;
    }

    public function showInfo(): void
    {
        echo "Пользователь: {$this->name} (Логин: {$this->login})<br>";
    }

    public function __destruct()
    {
        echo "Пользователь {$this->login} удален.<br>";
    }
}
