<?php

declare(strict_types=1);

namespace Asii27\Application\DTO;

final class FiltroReporteOperativo
{
    public function __construct(
        public readonly string $desde,
        public readonly string $hasta,
        public readonly int $tenantId,
        public readonly string $formato = 'web',
    ) {
    }
}