# Semana 8 — Matriz de trazabilidad RF/RNF por pantalla y estado (ASII-27)

## Requisitos funcionales (week-02)

| RF | Descripción | WF / flujo | Estado que lo cubre |
|---|---|---|---|
| RF-02 | Filtros administrativos (desde, hasta, tipo, tenant) | WF-01, WF-02 | Formulario + validaciones en línea; tenant del contexto autenticado |
| RF-03 | Tabla paginada con estado vacío/lleno | WF-01, WF-02, WF-06 | Paginación, totales, «volver a filtros» en vacío |
| RF-04 | Contrato de datos del endpoint | WF-01, WF-02 | `GET /api/v1/reportes/operativos` JSON normalizado |
| RF-05 | Exportación PDF con filtros visibles | WF-03, flujo (a) | Diálogo exportar → `PdfEscritura` (planeado) |
| RF-06 | Exportación CSV | WF-03, WF-05, flujos (a)(b)(d) | CSV con BOM (RNF-07) |
| RF-07 | Impresión | WF-03, flujo (a) | Vista imprimible del navegador |
| RF-08 | Detalle de un registro (CU-08) | WF-04 | Consulta de solo lectura |
| RF-10 | Exportar exactamente lo visible y reproducible | WF-01, WF-06, WF-03 | Orden determinístico + tabla == exportación |
| RF-11 | Datos fuente en lectura (no mutación) | WF-01, WF-04, WF-05 | Contrato de solo lectura |

## Requisitos no funcionales (week-02)

| RNF | Descripción | Cómo se garantiza en el diseño |
|---|---|---|
| RNF-01 | Aislamiento por tenant (seguridad) | Tenant desde contexto autenticado; jamás en la URL (WF-01) |
| RNF-02 | Rendimiento de consultas filtradas | Paginación (WF-01, WF-06) con total; SQL preparado en `PdoAdmissionRepository` (semana 7) |
| RNF-03 | Disponibilidad / comportamiento ante red lenta | Estados de carga y reintento manteniendo filtros (WF-02) |
| RNF-07 | CSV UTF-8 con BOM | `CsvEscritura` preparación del archivo (WF-03) |
| RNF-08 | Errores explícitos y recuperables | Mensajes por estado + `403/422` documentados (WF-02, WF-05) |
| RNF-10 | Arquitectura extensible (formatos) | Fábrica única `RespuestaEscritura`; agregar PDF sin tocar CSV/JSON (semana 7 + WF-03) |
| RNF-12 | Trazabilidad / auditoría de exportaciones | Auditoría quién/cuándo/formatos; flujo (d) y WF-03 |

## Cobertura por estado de UI

| Estado UI | WF | RF cubiertos | RNF cubiertos |
|---|---|---|---|
| Carga (skeleton) | WF-01 | RF-04 | RNF-03 |
| Lleno (tabla + filtros) | WF-01, WF-06 | RF-02, RF-03, RF-04, RF-10 | RNF-01, RNF-02 |
| Vacío (sin resultados) | WF-02 | RF-03 | RNF-08 |
| Error recuperable | WF-02 | RF-03, RF-04 | RNF-03, RNF-08 |
| Exportar (diálogo) | WF-03 | RF-05, RF-06, RF-07, RF-10 | RNF-07, RNF-10, RNF-12 |
| Detalle (CU-08) | WF-04 | RF-08, RF-11 | RNF-01 |
| Restricción por rol | WF-05 | RF-06, RF-11 | RNF-01, RNF-08 |
| Perfil: Admin / Coordinador / Médico / Auditor | flujos (a)-(d) | todos | RNF-12 |

## Estado de implementación

- **Semana 8 = diseño de UX** (conceptual). La implementación de los estados y la matriz de
  permisos real (seed SHI) se materializa en las semanas 13-15 del plan individual.