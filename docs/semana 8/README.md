# Semana 8 — Diseño de experiencia de usuario (ASII-27)

Entregable conceptual de la semana 8: **user flows por rol** y **wireframes anotados**
del módulo «Reportes operativos exportables y filtros administrativos».

Flujo objetivo: «un usuario autorizado filtra las admisiones operativas, revisa la tabla y
exporta/imprime exactamente lo visible (CSV, PDF, impresión), manteniendo trazabilidad y
respetando el alcance de su rol».

## Roles autorizados (week-01)

| Rol | Filtrar tabla | Ver detalle (CU-08) | Exportar CSV | Exportar PDF* | Imprimir |
|---|---|---|---|---|---|
| Admin hospitalario | sí | sí | sí | sí | sí |
| Coordinador administrativo | sí | sí | sí | no | no |
| Personal médico | consulta (solo lectura) | sí | no | no | no |
| Auditor | consulta de solo lectura | sí | sí (trazabilidad) | no | no |

- **Admin / Coordinador:** uso completo del reporte operativo administrativo.
- **Personal médico / Auditor:** lectura y trazabilidad; la exportación PDF e impresión quedan
  limitadas (en semanas 9-10 la matriz se afina con el seed real de permisos del SHI).

## Wireframes (WF-01..06)

| WF | Pantalla / estado | Contenido |
|---|---|---|
| WF-01 | Vista del módulo (estado lleno) | Filtros + tabla + acciones exportar |
| WF-02 | Estados vacío y error recuperable | Mensajes + CTA mantenimiento de filtros |
| WF-03 | Exportación e impresión | CSV / PDF / Imprimir + nota «lo visible» |
| WF-04 | Detalle de un registro (CU-08) | Datos completos de la admisión |
| WF-05 | Restricción por rol (solo lectura) | Botón PDF/imprimir oculto + 403 explícito |
| WF-06 | Paginación y orden determinístico | Total + orden reproducible (RF-10) |

## Trazabilidad con requisitos (week-02)

- **RF:** RF-02 (filtros administrativos), RF-03 (tabla paginada), RF-04 (contrato del endpoint),
  RF-05 (PDF), RF-06 (CSV), RF-07 (imprimir), RF-10 (exportar lo visible y reproducible),
  RF-11 (datos fuente solo lectura).
- **RNF:** RNF-01 (tenant por contexto autenticado), RNF-02/RNF-03 (rendimiento/paginación),
  RNF-07 (CSV UTF-8 con BOM), RNF-08 (errores explícitos y recuperables), RNF-10 (formatos
  extensibles), RNF-12 (trazabilidad/auditoría).

Detalle completo en `docs/04-matriz-rf-rnf.md`.

## Archivos de esta semana

- `docs/01-issue-rama-worktree-pr.md` — plan de issue, rama, worktree y PRs.
- `docs/02-user-flows.md` — flujos por rol (4 flujos) con diagramas .puml y PNG.
- `docs/03-wireframes.md` — WF-01..06 en ASCII y PNG (via PlantUML salt).
- `docs/04-matriz-rf-rnf.md` — matriz de cobertura RF/RNF por pantalla y estado.
- `docs/diagrams/` — user flows y wireframes editables y renderizados.
- `evidencia/README.md` — cómo se generaron los PNG.