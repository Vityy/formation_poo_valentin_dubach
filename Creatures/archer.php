<?php

require_once('../creature.php');

class Archer extends Creature
{
    public function __construct()
    {
        return new Creature("Archer", 120, 15, 8);
    }

    public function crier()
    {
        return "Prêt à viser!";
    }

    public function recevoirDegats(int $degats)
    {
        if(esquive())
        {
            echo "L'archer esquive!";
        }
        else
        {
            $this->sante -= $degats;
        }

        if($this->sante < 0)
        {
            $this->sante = 0;
        }
    }

    public function esquive()
    {
        $testEsquive = rand(0, 100);

        if($testEsquive <= 30)
        {
            return true;
        }
        else
        {
            return false;
        }
    }
}