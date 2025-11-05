<?php

header('Content-type: text/plain');
require_once('arene.php');

$arene = new Arene();

$arene->initialiserCombat();