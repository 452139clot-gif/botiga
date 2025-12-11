<?php

namespace App\Classes;

require_once 'Usuari.php';

class Client extends Usuari
{
    private int $idClient;
    private string $adreca;
    private string $telefon;
    private string $numTargeta;
    private string $ccv;

    public function __construct(string $nomUsuari, string $contrasenya, string $nomComplet, string $correu, int $idClient, string $adreca, string $telefon, string $numTargeta, string $ccv)
    {
        parent::__construct($nomUsuari, $contrasenya, $nomComplet, $correu);
        $this->idClient = $idClient;
        $this->adreca = $adreca;
        $this->telefon = $telefon;
        $this->numTargeta = $numTargeta;
        $this->ccv = $ccv;
    }

    public function getTipusUsuari(): string
    {
        return 'client';
    }

    public function getId(): int
    {
        return $this->idClient;
    }

    // Getters per dades sensibles (amb cura)
    public function getAdreca(): string
    {
        return $this->adreca;
    }
    public function getTelefon(): string
    {
        return $this->telefon;
    }

    // Validació bàsica de targeta (només exemple)
    public function mascaraTargeta(): string
    {
        return "**** **** **** " . substr($this->numTargeta, -4);
    }
}
