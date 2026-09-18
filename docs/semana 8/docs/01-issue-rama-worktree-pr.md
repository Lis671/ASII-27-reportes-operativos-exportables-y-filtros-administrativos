# Plan de issue, rama, worktree y PR — Semana 8 (ASII-27)

Entregable de la semana 8 (diseño de UX). Mismo esquema que la semana 7.

## Issue

- **Issue #27** — «ASII-27: Reportes operativos exportables y filtros administrativos».
- Subtarea de la semana 8: **user flows por rol y wireframes anotados del módulo**.
- PRs vinculados con `Relates to #27` (no cierran el issue).

## Rama

- **Nombre:** `feature/asii-27-semana-08-diseno-ux-lis671`
- **Base:** `origin/develop` (independiente de los merges pendientes de semanas 3-7).
- **Rama acumuladora de la semana** con todo el diff.

## Worktree

- **Ruta:** `C:\Users\Lisi\Documents\Proyecto Analisis\shi-asii-27-semana-08`
- Caja autocontenida `docs/asii-27/week-08/`; semana conceptual (sin runtime).

## Commits (uno por cambio importante)

| Commit | Cambio |
|---|---|
| 1 | `README.md` de la semana. |
| 2 | `docs/01-issue-rama-worktree-pr.md` (este plan). |
| 3 | `docs/02-user-flows.md`. |
| 4 | `docs/03-wireframes.md`. |
| 5 | `docs/04-matriz-rf-rnf.md`. |
| 6 | `docs/diagrams/*.puml` (4 user flows + 6 wireframes) y `*.png` renderizados. |
| 7 | `evidencia/` (render de diagramas + nota de trazabilidad). |

## Pull requests

| PR | Rama head (base) | Contenido | Regla |
|---|---|---|---|
| **8A** | `...semana-08a-docs-lis671` (base `develop`) | README + docs 01-04 | Diff menor/igual 400 líneas |
| **8B** | `...semana-08b-diagramas-lis671` (base 8A) | puml + png + evidencia | Solo si el total supera 400 líneas |

Si el diff total queda ≤400 líneas se entrega un único PR con base `develop`.

## Verificación antes de cada PR

1. Render de todos los `*.puml` (user flows con `activity`; wireframes con `salt`) sin errores.
2. `git diff` vs la base para confirmar ≤400 líneas adicionadas por PR.
3. Confirmar que NO se modifican archivos fuera de `docs/asii-27/week-08/`.