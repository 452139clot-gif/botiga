<?php

namespace App\Classes;

class Producte
{
    private int $id;
    private string $nom;
    private float $preu;

    public function __construct(int $id, string $nom, float $preu)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->preu = $preu;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getPreu(): float
    {
        return $this->preu;
    }

    public function setPreu(float $preu): void
    {
        $this->preu = $preu;
    }

    public function __toString(): string
    {
        return $this->nom . " (" . $this->preu . "€)";
    }
}
