<?php

require_once __DIR__ . '/ASpaceMarine.php';
require_once __DIR__ . '/PlasmaRifle.php';

class TacticalMarine extends ASpaceMarine
{
    public function __construct(string $name)
    {
        parent::__construct($name, 100, 20);
        echo $this->name . " on duty.\n";
        $this->equip(new PlasmaRifle());
    }

    public function recoverAP(): bool
    {
        return $this->gainAp(12);
    }
}
