<?php
class Cat
{
    private $name;
    private $color;

    public function __construct(string $name, string $color)
    {
        $this->name = $name;
        $this->color = $color;
    }

    public function sayHello()
    {
        echo 'Привет! Меня зовут ' . $this->name . '.'. ' ';
        echo 'Мой цвет шерсти ' . $this->color . '.' . ' '. "\n";
    }

    public function setName(string $name)
    {
        $this->name = $name;
    }
    public function setColor($color)
    {
        $this->color = $color;
    }

    public function getName(): string
    {
        return $this->name;
    }
    public function getColor(): string
    {
        return $this->color;
    }
}

$cat1 = new Cat('', '');
$cat1->setName('Снежок');
$cat1->setColor('Белый');
$cat1->sayHello(). "\n";

$cat2 = new Cat('', '');
$cat2->setName('Барсик');
$cat2->setColor('Рыжий');
$cat2->sayHello(). "\n";