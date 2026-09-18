<?php

declare(strict_types=1);

namespace Asii27\Domain\Exceptions;

final class DomainRuleViolation extends \RuntimeException
{
    public function __construct(string $mensaje, private readonly string $codigoNorma)
    {
        parent::__construct($mensaje);
    }

    public function codigoNorma(): string
    {
        return $this->codigoNorma;
    }
}