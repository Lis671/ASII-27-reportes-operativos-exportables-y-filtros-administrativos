# Plan de issue, rama, worktree y PR — Semana 7 (ASII-27)

Entregable de la semana 7 (diseño de componentes y refactorización). Documenta cómo esta
semana se registra en el repositorio respetando las reglas del plan individual.

## Issue

- **Issue #27** — «ASII-27: Reportes operativos exportables y filtros administrativos» (módulo propio).
- Subtarea de la semana 7: **componentes del módulo + refactor conceptual del punto de mayor acoplamiento**.
- Los PRs se vinculan con `Relates to #27` (no lo cierran: el módulo continúa).

## Rama

- **Nombre:** `feature/asii-27-semana-07-componentes-refactor-lis671`
- **Base:** `origin/develop` (regla: cada semana nace desde develop para PRs limpios; no depende
  de los merges pendientes de las semanas 3-5).
- **Rama acumuladora de la semana:** contiene todos los commits con el diff completo de la semana.

## Worktree

- **Ruta:** `C:\Users\Lisi\Documents\Proyecto Analisis\shi-asii-27-semana-07`
- Motivo: caja autocontenida `docs/asii-27/week-07/` sin tocar el checkout principal ni otras semanas.
- Semana sin runtime: solo documentación y diagramas.

## Commits (uno por cambio importante)

| Commit | Cambio |
|---|---|
| 1 | `README.md` de la semana. |
| 2 | `docs/01-issue-rama-worktree-pr.md` (este plan). |
| 3 | `docs/02-componentes.md`. |
| 4 | `docs/03-contratos.md`. |
| 5 | `docs/04-refactor-antes-despues.md`. |
| 6 | `docs/diagrams/*.puml` y `*.png` renderizados. |
| 7 | `evidencia/` (render de diagramas + nota de trazabilidad). |

## Pull requests

| PR | Rama head (base) | Contenido | Regla |
|---|---|---|---|
| **7A** | `...semana-07a-docs-lis671` (base `develop`) | docs 01-04 + README | Diff menor/igual 400 líneas |
| **7B** | `...semana-07b-diagramas-lis671` (base 7A) | puml + png + evidencia | Solamente si el total supera 400 líneas |

Si el diff total queda por debajo de 400 líneas se entrega un único PR con base `develop`.

## Verificación antes de cada PR

1. Render de todos los `*.puml` a `*.png` sin errores.
2. `git diff` vs la base para confirmar ≤400 líneas adicionadas por PR.
3. Confirmar que NO se modifican archivos fuera de `docs/asii-27/week-07/`.