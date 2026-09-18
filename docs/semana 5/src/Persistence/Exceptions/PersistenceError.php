<?php

declare(strict_types=1);

namespace Asii27\Persistence\Exceptions;

final class PersistenceError extends \RuntimeException
{
    public function __construct(string $mensaje, ?\Throwable $anterior = null)
    {
        parent::__construct($mensaje, 0, $anterior);
    }
}