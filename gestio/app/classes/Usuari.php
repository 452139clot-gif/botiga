<?php

namespace App\Classes;

abstract class Usuari
{
    protected string $nomUsuari;
    protected string $contrasenya;
    protected string $nomComplet;
    protected string $correu;

    public function __construct(string $nomUsuari, string $contrasenya, string $nomComplet, string $correu)
    {
        $this->nomUsuari = $nomUsuari;
        $this->contrasenya = $contrasenya;
        $this->nomComplet = $nomComplet;
        $this->correu = $correu;
    }

    public function getNomUsuari(): string
    {
        return $this->nomUsuari;
    }

    public function setNomUsuari(string $nomUsuari): void
    {
        $this->nomUsuari = $nomUsuari;
    }

    // Mètode màgic __toString
    public function __toString(): string
    {
        return "Usuari: " . $this->nomUsuari . " (" . $this->nomComplet . ")";
    }

    // Mètodes abstractes que les subclasses han d'implementar
    abstract public function getTipusUsuari(): string;
}
