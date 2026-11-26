<?php

require_once __DIR__ . '/AUnit.php';

abstract class AMonster extends AUnit
{
    protected int $damage = 0;
    protected int $apcost = 0;

    public function getDamage(): int
    {
        return $this->damage;
    }

    public function getApcost(): int
    {
        return $this->apcost;
    }

    protected function getDamageAgainst(IFighter $target): int
    {
        return $this->damage;
    }

    public function equip(AWeapon $weapon): bool
    {
        echo "Monsters are proud and fight with their own bodies.\n";
        return false;
    }

    public function attack(IFighter $target): bool
    {
        if ($this->hp <= 0) {
            return false;
        }
        if ($this->closeTarget !== $target) {
            echo $this->name . ": I'm too far away from " . $target->getName() . ".\n";
            return false;
        }
        if ($this->ap < $this->apcost) {
            return false;
        }
        $this->ap -= $this->apcost;
        echo $this->name . " attacks " . $target->getName() . ".\n";
        $target->receiveDamage($this->getDamageAgainst($target));
        return true;
    }
}
