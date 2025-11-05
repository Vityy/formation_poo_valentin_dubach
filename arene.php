<?php

require_once('creature.php');

class Arene
{
    private Creature $creature1;
    private Creature $creature2;
    private int $nombreAttaque = 0;

    public function initialiserCombat()
    {
        // $this->creature1 = $this->getCreatureAleatoire();
        // $this->creature2 = $this->getCreatureAleatoire();

        $this->initialiserCreatures();

        // $this->creature1 = $this->getCreatureAleatoire();
        // $this->creature2 = $this->getCreatureAleatoire();

        echo "Dans le coin gauche " . $this->creature1->getNom() . " et son célèbre cri de guerre: " . $this->creature1->crier() . "\n";
        echo "Dans le coin droit " . $this->creature2->getNom() . " et son célèbre cri de guerre: " . $this->creature2->crier() . "\n\n";

        echo $this->creature1->getNom() . " a une santé de départ de: " . $this->creature1->getSante() . "\n";
        echo $this->creature2->getNom() . " a une santé de départ de: " . $this->creature2->getSante() . "\n\n\n";

        echo "-----------------------------DEBUT DU COMBAT!!!-----------------------------\n\n";

        // echo $creature1->getNom();
        // echo $creature2->getNom();

        // $vainqueur = $this->lancerCombat($this->creature1, $this->creature2);
        $vainqueur = $this->lancerCombat($this->creature1, $this->creature2);

        echo "-----------------------------LE COMBAT EST TERMINE!!!-----------------------------\n\n";
        echo "Le vainqueur est: " . $vainqueur->getNom() . " en " . $this->nombreAttaque . " attaques!";
    }

    public function lancerCombat($creature1, $creature2)
    {
        while($creature1->getSante() > 0 || $creature2->getSante() > 0)
        {
            $this->nombreAttaque++;

            $creature1->attaquer($creature2);

            if($creature2->getSante() <= 0)
            {
                return $creature1;
            }

            $creature2->attaquer($creature1);

            if($creature1->getSante() <= 0)
            {
                return $creature2;
            }
        }
    }

    public function initialiserCreatures()
    {
        $index = rand(0, 2);

        switch($index)
        {
            case 0:
                $this->creature1 = new Guerrier();
                break;
            case 1:
                $this->creature1 = new Mage();
                break;
            case 2:
                $this->creature1 = new Archer();
                break;
        }

        $index = rand(0, 2);

        switch($index)
        {
            case 0:
                $this->creature2 = new Guerrier();
                break;
            case 1:
                $this->creature2 = new Mage();
                break;
            case 2:
                $this->creature2 = new Archer();
                break;
        }
    }
}