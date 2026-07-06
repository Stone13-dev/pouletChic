<?php
// app/models/ModeleBase.php
require_once __DIR__ . '/../../config/base_de_donnees.php';

abstract class ModeleBase
{
    protected PDO $bdd;

    public function __construct()
    {
        $this->bdd = BaseDeDonnees::getInstance();
    }
}
