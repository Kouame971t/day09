<?php

require_once __DIR__ . '/AWeapon.php';

class PowerFist extends AWeapon
{
    protected string $output = "SBAM";

    public function __construct()
    {
        parent::__construct("Power Fist", 8, 50, true);
    }

    public function attack(): void
    {
        echo $this->output . "\n";
    }
}
