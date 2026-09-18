<?php

declare(strict_types=1);

namespace Asii27\Presentation\Exportacion;

use Asii27\Domain\TablaReporte;

interface ExportadorReporte
{
    public function exportar(TablaReporte $tabla): string;
}