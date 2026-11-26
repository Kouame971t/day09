<?php

require_once __DIR__ . '/ASpaceMarine.php';
require_once __DIR__ . '/PowerFist.php';

class AssaultTerminator extends ASpaceMarine
{
    public function __construct(string $name)
    {
        parent::__construct($name, 150, 30);
        echo $this->name . " has teleported from space.\n";
        $this->equip(new PowerFist());
    }

    public function receiveDamage(int $damage): void
    {
        parent::receiveDamage(max(1, $damage - 3));
    }
}
