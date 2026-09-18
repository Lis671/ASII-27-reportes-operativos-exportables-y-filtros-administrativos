# Plan de issue, rama, worktree y PR — Semana 10 (ASII-27)

Entregable de la semana 10 (diseño para movilidad).

## Issue

- **Issue #27** — «ASII-27: Reportes operativos exportables y filtros administrativos».
- Subtarea de la semana 10: propuesta responsive (320–430 px) del flujo del módulo.
- PRs vinculados con `Relates to #27`.

## Rama

- **Nombre:** `feature/asii-27-semana-10-movilidad-lis671`
- **Base:** `origin/develop` (independiente de los merges pendientes de semanas 3-9).
- Rama acumuladora de la semana.

## Worktree

- **Ruta:** `C:\Users\Lisi\Documents\Proyecto Analisis\shi-asii-27-semana-10`
- Caja autocontenida `docs/asii-27/week-10/`; semana conceptual (sin runtime).

## Commits (uno por cambio importante)

| Commit | Cambio |
|---|---|
| 1 | `README.md` de la semana. |
| 2 | `docs/01-issue-rama-worktree-pr.md` (este plan). |
| 3 | `docs/02-propuesta-responsive.md`. |
| 4 | `docs/03-breakpoints-y-navegacion.md`. |
| 5 | `docs/04-escenarios-moviles.md`. |
| 6 | `docs/diagrams/*.puml` (M-01..M-05) y `*.png` renderizados. |
| 7 | `evidencia/README.md`. |

## Pull requests

| PR | Rama head (base) | Contenido | Regla |
|---|---|---|---|
| **10A** | `...semana-10a-docs-lis671` (base `develop`) | README + docs 01-04 | Diff menor/igual 400 líneas |
| **10B** | `...semana-10b-diagramas-lis671` (base 10A) | puml + png + evidencia | Solo si el total supera 400 líneas |

Si el diff total queda ≤400 líneas se entrega un único PR con base `develop`.

## Verificación antes de cada PR

1. Render de los 5 `*.puml` (salt) a `*.png` sin errores.
2. `git diff` vs la base para confirmar ≤400 líneas adicionadas por PR.
3. Confirmar que NO se modifican archivos fuera de `docs/asii-27/week-10/`.