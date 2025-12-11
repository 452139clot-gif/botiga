<?php

namespace App\Classes;

require_once 'Usuari.php';

class Treballador extends Usuari
{
    protected int $idTreballador;
    protected string $tipus; // 'treballador' o 'administrador'
    protected string $adreca;
    protected string $telefon;

    public function __construct(string $nomUsuari, string $contrasenya, string $nomComplet, string $correu, int $idTreballador, string $tipus, string $adreca, string $telefon)
    {
        parent::__construct($nomUsuari, $contrasenya, $nomComplet, $correu);
        $this->idTreballador = $idTreballador;
        $this->tipus = $tipus;
        $this->adreca = $adreca;
        $this->telefon = $telefon;
    }

    public function getTipusUsuari(): string
    {
        return $this->tipus;
    }

    public function isAdmin(): bool
    {
        return $this->tipus === 'administrador';
    }

    // Getters addicionals
    public function getId(): int
    {
        return $this->idTreballador;
    }
}
