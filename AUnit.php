<?php

require_once __DIR__ . '/IFighter.php';

abstract class AUnit implements IFighter
{
    protected string $name;
    protected int $hp = 0;
    protected int $ap = 0;
    protected ?AUnit $closeTarget = null;

    protected function __construct(string $name, int $hp, int $ap)
    {
        $this->name = $name;
        $this->hp = $hp;
        $this->ap = $ap;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getHp(): int
    {
        return $this->hp;
    }

    public function getAp(): int
    {
        return $this->ap;
    }

    public function getCloseTarget(): ?AUnit
    {
        return $this->closeTarget;
    }

    public function receiveDamage(int $damage): void
    {
        if ($this->hp <= 0) {
            return;
        }
        $this->hp = max(0, $this->hp - $damage);
    }

    public function moveCloseTo(IFighter $target): bool
    {
        if ($this->hp <= 0 || $target === $this || !($target instanceof AUnit)) {
            return false;
        }
        if ($this->closeTarget === $target) {
            return false;
        }
        echo $this->name . " is moving closer to " . $target->getName() . ".\n";
        $this->closeTarget = $target;
        return true;
    }

    public function recoverAP(): bool
    {
        return $this->gainAp(7);
    }

    protected function gainAp(int $amount): bool
    {
        if ($this->hp <= 0) {
            return false;
        }
        $this->ap = min(50, $this->ap + $amount);
        return true;
    }
}
