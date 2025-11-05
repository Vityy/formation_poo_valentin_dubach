<?php

require_once('../creature.php');

class Guerrier extends Creature
{
    public function __construct()
    {
        return new Creature("Guerrier", 150, 20, 10);
    }

    public function crier()
    {
        return "Pour la gloire!";
    }
}