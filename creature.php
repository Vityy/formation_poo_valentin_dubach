<?php

class Creature
{
    private string $nom = "";
    private int $sante = 0;
    private int $force = 0;
    private int $defense = 0;

    public function __construct(string $nom, int $sante, int $force, int $defense)
    {
        $this->setNom($nom);
        $this->setSante($sante);
        $this->setForce($force);
        $this->setDefense($defense);
    }

    public function attaquer(Creature $adversaire)
    {
        $degatsAInfliger = $this->getForce() - $adversaire->getDefense();

        if($degatsAInfliger < 0) $degatsAInfliger = 0;

        echo $this->getNom() . " attaque avec une force de " . $this->getForce() . "\n";

        $adversaire->recevoirDegats($degatsAInfliger);
    }

    public function recevoirDegats(int $degats)
    {
        echo $this->getNom() . " a une défense de " . $this->getDefense() . ", il prend donc " . $degats . " dégâts\n";

        $santeRestante = $this->getSante() - $degats;
        
        $this->setSante($santeRestante);

        if($this->getSante() < 0)
        {
            $this->setSante(0);
        }

        echo "la santé de " . $this->getNom() . " est maintenant de " . $this->getSante() . "\n\n";
    }

    public function estEnVie()
    {
        return $this->sante > 0;
    }

    public function crier()
    {
        return "";
    }

    // Getters & Setters

    public function getNom()
    {
        return $this->nom;
    }

    protected function setNom($nom)
    {
        $this->nom = $nom;
    }

    public function getSante()
    {
        return $this->sante;
    }

    protected function setSante($sante)
    {
        $this->sante = $sante;
    }

    public function getForce()
    {
        return $this->force;
    }

    protected function setForce($force)
    {
        $this->force = $force;
    }

    public function getDefense()
    {
        return $this->defense;
    }

    protected function setDefense($defense)
    {
        $this->defense = $defense;
    }
}

class Guerrier extends Creature
{
    public function __construct()
    {
        $this->setNom("Guerrier");
        $this->setSante(150);
        $this->setForce(20);
        $this->setDefense(10);
        // return new Creature("Guerrier", 150, 20, 10);
    }

    public function crier()
    {
        return "Pour la gloire!";
    }
}

class Mage extends Creature
{
    public function __construct()
    {
        $this->setNom("Mage");
        $this->setSante(100);
        $this->setForce(30);
        $this->setDefense(5);
        // return new Creature("Mage", 100, 30, 5);
    }

    public function attaquer(Creature $adversaire)
    {
        $degatsAInfliger = $this->getForce() - $adversaire->getDefense();
        $degatsAInfliger += 10;

        if($degatsAInfliger < 0) $degatsAInfliger = 0;

        echo $this->getNom() . " attaque avec une force de " . $this->getForce() . " et inflige 10 dégâts magiques bonus pour un total de " . $this->getForce() + 10 . " dégâts!\n";

        $adversaire->recevoirDegats($degatsAInfliger);
    }

    public function crier()
    {
        return "Abracadabra!";
    }
}

class Archer extends Creature
{
    public function __construct()
    {
        $this->setNom("Archer");
        $this->setSante(120);
        $this->setForce(15);
        $this->setDefense(8);
        // return new Creature("Archer", 120, 15, 8);
    }

    public function crier()
    {
        return "Prêt à viser!";
    }

    public function recevoirDegats(int $degats)
    {
        // if(esquive())
        // {
        //     echo "L'archer esquive!";
        // }
        // else
        // {
        //     $this->sante -= $degats;
        // }
        $degats *= 0.3;

        echo $this->getNom() . " a une défense de " . $this->getDefense() . " mais grâce à son esquive, il ne prend que 30% des dégâts" . ", il prend donc " . intval($degats) . " dégâts\n";

        $santeRestante = $this->getSante() - intval($degats);
        
        $this->setSante($santeRestante);

        if($this->getSante() < 0)
        {
            $this->setSante(0);
        }

        echo "la santé de " . $this->getNom() . " est maintenant de " . $this->getSante() . "\n\n";
    }

    // public function esquive()
    // {
    //     $testEsquive = rand(0, 100);

    //     if($testEsquive <= 30)
    //     {
    //         return true;
    //     }
    //     else
    //     {
    //         return false;
    //     }
    // }
}