<?php

declare(strict_types=1);

namespace Asii27\Domain;

final class TablaReporte
{
    /** @var list<array<string, string>> */
    private array $filas = [];

    /** @param list<string> $columnas */
    public function __construct(private readonly array $columnas)
    {
    }

    /** @param array<string, string> $fila */
    public function agregarFila(array $fila): void
    {
        $this->filas[] = $fila;
    }

    /** @return list<string> */
    public function columnas(): array
    {
        return $this->columnas;
    }

    /** @return list<array<string, string>> */
    public function filas(): array
    {
        return $this->filas;
    }

    public function esVacia(): bool
    {
        return $this->filas === [];
    }

    public function totalFilas(): int
    {
        return count($this->filas);
    }
}