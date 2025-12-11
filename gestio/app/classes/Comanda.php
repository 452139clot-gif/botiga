<?php

namespace App\Classes;

class Comanda
{
    private string $hashId;
    private string $data;
    private array $productes; // Array de productes amb quantitat
    private float $total;
    private string $usuariClient;

    public function __construct(string $usuariClient, array $productes, float $total)
    {
        $this->usuariClient = $usuariClient;
        $this->productes = $productes;
        $this->total = $total;
        $this->data = date('Y-m-d H:i:s');
        $this->hashId = md5($this->data . $this->usuariClient);
    }

    public function getHashId(): string
    {
        return $this->hashId;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->hashId,
            'client' => $this->usuariClient,
            'data' => $this->data,
            'productes' => $this->productes,
            'total' => $this->total
        ];
    }
}
