<?php

declare(strict_types=1);

namespace MicroHIS\Domain;

/**
 * Puerto (interfaz) para exportar un conjunto de resultados ya
 * filtrados a un archivo reproducible. Igual que el repositorio,
 * el Dominio solo conoce el contrato, no la implementación (CSV,
 * TXT u otro) que vive en Persistence.
 */
interface ExportadorReporte
{
    public function formato(): FormatoExportacion;

    /**
     * @param SolicitudAdministrativa[] $resultados
     * @return string Ruta absoluta del archivo generado
     */
    public function exportar(array $resultados): string;
}
