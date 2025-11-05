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
        return "";
    }

    // Getters & Setters

    function getNom()
    {
        return $this->getCri();
    }

    function setNom($nom)
    {
        $this->nom = $nom;
    }

    function getSante()
    {
        return $this->sante;
    }

    function setSante($sante)
    {
        $this->sante = $sante;
    }

    function getForce()
    {
        return $this->force;
    }

    function setForce($force)
    {
        $this->force = $force;
    }

    function getDefense()
    {
        return $this->defense;
    }

    function setDefense($defense)
    {
        $this->defense = $defense;
    }
}