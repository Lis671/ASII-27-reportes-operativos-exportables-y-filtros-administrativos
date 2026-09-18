<?php

declare(strict_types=1);

namespace Asii27\Domain;

use Asii27\Domain\Exceptions\DomainRuleViolation;
use DateTimeImmutable;

final class RangoFechas
{
    public function __construct(
        private readonly DateTimeImmutable $desde,
        private readonly DateTimeImmutable $hasta,
    ) {
        if ($this->desde > $this->hasta) {
            throw new DomainRuleViolation(
                'Rango de fechas invalido: la fecha "desde" no puede ser posterior a "hasta".',
                'RANGO_INVALIDO',
            );
        }
    }

    public function desde(): DateTimeImmutable
    {
        return $this->desde;
    }

    public function hasta(): DateTimeImmutable
    {
        return $this->hasta;
    }
}