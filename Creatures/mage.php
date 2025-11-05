<?php

require_once('../creature.php');

class Mage extends Creature
{
    public function __construct()
    {
        return new Creature("Mage", 100, 30, 5);
    }

    public function attaquer(Creature $adversaire)
    {
        $degatsAInfliger = $this->force - $adversaire->defense;
        $degatsAInfliger += 10;

        if($degatsAInfliger < 0) $degatsAInfliger = 0;

        $adversaire->recevoirDegats($degatsAInfliger);
    }

    public function crier()
    {
        return "Abracadabra!";
    }
}