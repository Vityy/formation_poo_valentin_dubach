<?php

class creature
{
    private string $nom = "";
    private int $sante = 0;
    private int $force = 0;
    private int $defense = 0;

    public function __construct(string $nom, int $sante, int $force, int $defense)
    {
        $this->nom = $nom;
        $this->sante = $sante;
        $this->force = $force;
        $this->defense = $defense;
    }

    public function attaquer(creature $adversaire)
    {
        $degatsAInfliger = $this->force - $adversaire->defense;

        if($degatsAInfliger < 0) $degatsAInfliger = 0;

        $adversaire->recevoirDegats($degatsAInfliger);
    }

    public function recevoirDegats(int $degats)
    {
        $this->sante -= $degats;

        if($this->sante < 0)
        {
            $this->sante = 0;
        }
    }

    public function estEnVie()
    {
        return $this->sante > 0;
    }

    public function crier()
    {
        return "Crea.. Crea.. Creature!!!";
    }
}