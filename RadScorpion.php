<?php

require_once __DIR__ . '/AMonster.php';
require_once __DIR__ . '/ASpaceMarine.php';
require_once __DIR__ . '/AssaultTerminator.php';

class RadScorpion extends AMonster
{
    private static int $count = 0;

    public function __construct()
    {
        self::$count++;
        parent::__construct("RadScorpion #" . self::$count, 80, 50);
        $this->damage = 25;
        $this->apcost = 8;
        echo $this->name . ": Crrr!.\n";
    }

    protected function getDamageAgainst(IFighter $target): int
    {
        if ($target instanceof ASpaceMarine && !($target instanceof AssaultTerminator)) {
            return $this->damage * 2;
        }
        return $this->damage;
    }
}
