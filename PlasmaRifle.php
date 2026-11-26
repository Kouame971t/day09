<?php

require_once __DIR__ . '/AWeapon.php';

class PlasmaRifle extends AWeapon
{
    protected string $output = "PIOU";

    public function __construct()
    {
        parent::__construct("Plasma Rifle", 5, 21, false);
    }

    public function attack(): void
    {
        echo $this->output . "\n";
    }
}
