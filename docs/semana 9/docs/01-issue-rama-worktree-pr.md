# Plan de issue, rama, worktree y PR — Semana 9 (ASII-27)

Entregable de la semana 9 (evaluación de usabilidad y accesibilidad).

## Issue

- **Issue #27** — «ASII-27: Reportes operativos exportables y filtros administrativos».
- Subtarea de la semana 9: **evaluación heurística + WCAG del diseño UX de la semana 8**.
- PRs vinculados con `Relates to #27` (no cierran el issue).

## Rama

- **Nombre:** `feature/asii-27-semana-09-usabilidad-accesibilidad-lis671`
- **Base:** `origin/develop` (independiente de los merges pendientes de semanas 3-8).
- Rama acumuladora de la semana con todo el diff.

## Worktree

- **Ruta:** `C:\Users\Lisi\Documents\Proyecto Analisis\shi-asii-27-semana-09`
- Caja autocontenida `docs/asii-27/week-09/`; semana conceptual (sin runtime).

## Commits (uno por cambio importante)

| Commit | Cambio |
|---|---|
| 1 | `README.md` de la semana. |
| 2 | `docs/01-issue-rama-worktree-pr.md` (este plan). |
| 3 | `docs/02-checklist-usabilidad.md`. |
| 4 | `docs/03-checklist-wcag.md`. |
| 5 | `docs/04-hallazgos-y-backlog.md`. |
| 6 | `evidencia/README.md`. |

## Pull requests

| PR | Rama head (base) | Contenido | Regla |
|---|---|---|---|
| **9A** | `...semana-09a-docs-lis671` (base `develop`) | README + docs 01-04 | Diff menor/igual 400 líneas |
| **9B** | `...semana-09b-evidencias-lis671` (base 9A) | evidencia | Solo si el total supera 400 líneas |

Si el diff total queda ≤400 líneas se entrega un único PR con base `develop`.

## Verificación antes de cada PR

1. `git diff` vs la base para confirmar ≤400 líneas adicionadas por PR.
2. Confirmar que NO se modifican archivos fuera de `docs/asii-27/week-09/`.