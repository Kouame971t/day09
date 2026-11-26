<?php

require_once __DIR__ . '/AUnit.php';

abstract class ASpaceMarine extends AUnit
{
    protected ?AWeapon $weapon = null;

    public function getWeapon(): ?AWeapon
    {
        return $this->weapon;
    }

    public function equip(AWeapon $weapon): bool
    {
        if ($this->hp <= 0 || $weapon->isOwned()) {
            return false;
        }
        if ($this->weapon !== null) {
            $this->weapon->setOwned(false);
        }
        $weapon->setOwned(true);
        $this->weapon = $weapon;
        echo $this->name . " has been equipped with a " . $weapon->getName() . ".\n";
        return true;
    }

    public function attack(IFighter $target): bool
    {
        if ($this->hp <= 0) {
            return false;
        }
        if ($this->weapon === null) {
            echo $this->name . ": Hey, this is crazy. I'm not going to fight this empty handed.\n";
            return false;
        }
        if ($this->weapon->isMelee() && $this->closeTarget !== $target) {
            echo $this->name . ": I'm too far away from " . $target->getName() . ".\n";
            return false;
        }
        if ($this->ap < $this->weapon->getApcost()) {
            return false;
        }
        $this->ap -= $this->weapon->getApcost();
        echo $this->name . " attacks " . $target->getName() . " with a " . $this->weapon->getName() . ".\n";
        $this->weapon->attack();
        $target->receiveDamage($this->weapon->getDamage());
        return true;
    }

    public function moveCloseTo(IFighter $target): bool
    {
        if ($this->weapon === null || !$this->weapon->isMelee()) {
            return false;
        }
        return parent::moveCloseTo($target);
    }

    public function recoverAP(): bool
    {
        return $this->gainAp(9);
    }
}
