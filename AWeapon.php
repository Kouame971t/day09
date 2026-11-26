<?php

abstract class AWeapon
{
    protected string $name;
    protected int $apcost;
    protected int $damage;
    protected bool $melee;
    protected bool $owned = false;

    protected function __construct(string $name, int $apcost, int $damage, bool $melee)
    {
        $this->name = $name;
        $this->apcost = $apcost;
        $this->damage = $damage;
        $this->melee = $melee;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getApcost(): int
    {
        return $this->apcost;
    }

    public function getDamage(): int
    {
        return $this->damage;
    }

    public function isMelee(): bool
    {
        return $this->melee;
    }

    public function isOwned(): bool
    {
        return $this->owned;
    }

    public function setOwned(bool $owned): void
    {
        $this->owned = $owned;
    }

    abstract public function attack(): void;
}
