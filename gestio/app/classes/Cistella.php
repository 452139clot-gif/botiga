<?php

namespace App\Classes;

class Cistella
{
    private array $items = []; // [ productId => ['product' => object, 'quantity' => int] ]

    public function __construct(array $existingItems = [])
    {
        $this->items = $existingItems;
    }

    public function afegirProducte(Producte $producte, int $quantitat): void
    {
        $id = $producte->getId();
        if (isset($this->items[$id])) {
            $this->items[$id]['quantitat'] += $quantitat;
        } else {
            $this->items[$id] = [
                'producte' => $producte, // Alerta: Serialitzar objectes complets pot ser complex en JSON, millor guardar ID i reconstruir
                'quantitat' => $quantitat,
                'preu_unitari' => $producte->getPreu(),
                'nom' => $producte->getNom()
            ];
        }
    }

    public function eliminarProducte(int $idProducte): void
    {
        if (isset($this->items[$idProducte])) {
            unset($this->items[$idProducte]);
        }
    }

    public function buidar(): void
    {
        $this->items = [];
    }

    public function getItems(): array
    {
        return $this->items;
    }

    public function calcularTotal(): float
    {
        $total = 0;
        foreach ($this->items as $item) {
            $total += $item['preu_unitari'] * $item['quantitat'];
        }
        return $total;
    }

    public function calcularTotalAmbIva(): float
    {
        return $this->calcularTotal() * 1.21;
    }
}
