<?php

require_once __DIR__ . '/AMonster.php';

class SuperMutant extends AMonster
{
    private static int $count = 0;
    private const MAX_HP = 170;

    public function __construct()
    {
        self::$count++;
        parent::__construct("SuperMutant #" . self::$count, self::MAX_HP, 20);
        $this->damage = 60;
        $this->apcost = 20;
        echo $this->name . ": Roaarrr!.\n";
    }

    public function recoverAP(): bool
    {
        if (!parent::recoverAP()) {
            return false;
        }
        $this->hp = min(self::MAX_HP, $this->hp + 10);
        return true;
    }
}
