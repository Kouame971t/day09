<?php

require_once __DIR__ . '/AMonster.php';
require_once __DIR__ . '/ASpaceMarine.php';

class SpaceArena
{
    private array $monsters = [];
    private array $spaceMarines = [];
    private array $inArena = [];

    public function enlistMonsters(array $monsters): void
    {
        foreach ($monsters as $monster) {
            if ($monster instanceof AMonster && !in_array($monster, $this->monsters, true)) {
                $this->monsters[] = $monster;
            }
        }
    }

    public function enlistSpaceMarines(array $spaceMarines): void
    {
        foreach ($spaceMarines as $marine) {
            if ($marine instanceof ASpaceMarine && !in_array($marine, $this->spaceMarines, true)) {
                $this->spaceMarines[] = $marine;
            }
        }
    }

    public function fight(): bool
    {
        if (count($this->monsters) === 0) {
            echo "No monsters available to fight.\n";
        }
        if (count($this->spaceMarines) === 0) {
            echo "Those cowards ran away.\n";
        }
        if (count($this->monsters) === 0 || count($this->spaceMarines) === 0) {
            return false;
        }

        while (count($this->monsters) > 0 && count($this->spaceMarines) > 0) {
            $marine = $this->spaceMarines[0];
            $monster = $this->monsters[0];
            $this->enter($marine);
            $this->enter($monster);

            while ($marine->getHp() > 0 && $monster->getHp() > 0) {
                $this->playTurn($marine, $monster);
                if ($monster->getHp() <= 0) {
                    break;
                }
                $this->playTurn($monster, $marine);
            }

            if ($marine->getHp() <= 0) {
                array_shift($this->spaceMarines);
                $monster->recoverAP();
            } else {
                array_shift($this->monsters);
                $marine->recoverAP();
            }
        }

        if (count($this->monsters) > 0) {
            echo "The monsters are victorious.\n";
        } else {
            echo "The spaceMarines are victorious.\n";
        }
        return true;
    }

    private function enter(IFighter $fighter): void
    {
        $id = spl_object_id($fighter);
        if (!isset($this->inArena[$id])) {
            echo $fighter->getName() . " has entered the arena.\n";
            $this->inArena[$id] = true;
        }
    }

    private function playTurn(IFighter $fighter, IFighter $opponent): void
    {
        if ($fighter->attack($opponent)) {
            return;
        }
        if ($fighter->moveCloseTo($opponent)) {
            return;
        }
        $fighter->recoverAP();
    }
}
