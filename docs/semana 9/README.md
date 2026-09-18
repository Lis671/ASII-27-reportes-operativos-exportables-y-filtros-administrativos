# Semana 9 — Evaluación del diseño, usabilidad y accesibilidad (ASII-27)

Entregable conceptual de la semana 9: evaluación heurística y de accesibilidad del flujo UX
del módulo «Reportes operativos exportables y filtros administrativos» (diseñado en la semana 8,
WF-01..WF-06 y user flows por rol).

## Objeto evaluado

| Elemento | Referencia de la semana 8 |
|---|---|
| WF-01 Vista del módulo (filtros + tabla + exportar) | `week-08/docs/03-wireframes.md` |
| WF-02 Estados vacío y error recuperable | ibíd. |
| WF-03 Exportación e impresión (CSV/PDF/Imprimir) | ibíd. |
| WF-04 Detalle de un registro (CU-08) | ibíd. |
| WF-05 Restricción por rol (solo lectura / 403) | ibíd. |
| WF-06 Paginación y orden determinístico | ibíd. |
| User flows por rol (Admin, Coordinador, Médico, Auditor) | `week-08/docs/02-user-flows.md` |

## Entregables de la semana

- `docs/01-issue-rama-worktree-pr.md` — plan de issue, rama, worktree y PR.
- `docs/02-checklist-usabilidad.md` — 10 heurísticas de Nielsen aplicadas a WF-01..WF-06.
- `docs/03-checklist-wcag.md` — checklist WCAG 2.1 AA (teclado, foco, contraste, etiquetas,
  mensajes y prevención de errores).
- `docs/04-hallazgos-y-backlog.md` — 6 hallazgos con evidencia y backlog priorizado P1/P2/P3.
- `evidencia/README.md` — cómo se pueden verificar los hallazgos.

## Trazabilidad

- **RF involucrados:** RF-02 (filtros administrativos), RF-03 (tabla paginada y estados),
  RF-05/06/07 (exportación e impresión), RF-10 (exportar lo visible y reproducible),
  RF-11 (datos fuente en lectura).
- **RNF involucrados:** RNF-01 (tenant por contexto autenticado), RNF-03 (comportamiento ante
  conexión/red), RNF-07 (CSV UTF-8 con BOM), RNF-08 (errores explícitos y recuperables),
  RNF-12 (trazabilidad) y los criterios de accesibilidad WCAG 2.1 AA.