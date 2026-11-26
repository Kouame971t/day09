<?php

require_once __DIR__ . '/AWeapon.php';

interface IFighter
{
    public function equip(AWeapon $weapon): bool;
    public function attack(IFighter $target): bool;
    public function receiveDamage(int $damage): void;
    public function moveCloseTo(IFighter $target): bool;
    public function recoverAP(): bool;
    public function getName(): string;
    public function getAp(): int;
    public function getHp(): int;
}
