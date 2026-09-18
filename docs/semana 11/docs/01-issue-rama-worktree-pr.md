# Plan de issue, rama, worktree y PR — Semana 11 (ASII-27)

Entregable de la semana 11 (prototipo navegable desktop/móvil).

## Issue

- **Issue #27** — «ASII-27: Reportes operativos exportables y filtros administrativos».
- Subtarea de la semana 11: prototipo navegable del flujo principal (camino feliz + error crítico).
- PRs vinculados con `Relates to #27`.

## Rama

- **Nombre:** `feature/asii-27-semana-11-prototipo-lis671`
- **Base:** `origin/develop` (independiente de los merges pendientes de semanas 3-10).
- Rama acumuladora de la semana.

## Worktree

- **Ruta:** `C:\Users\Lisi\Documents\Proyecto Analisis\shi-asii-27-semana-11`
- Caja autocontenida `docs/asii-27/week-11/`. El prototipo vive dentro de la semana
  (`prototipo/`) y no toca el módulo de otro estudiante (delimitación del plan).

## Commits (uno por cambio importante)

| Commit | Cambio |
|---|---|
| 1 | `README.md` de la semana. |
| 2 | `docs/01-issue-rama-worktree-pr.md` (este plan). |
| 3 | `docs/02-prototipo.md`. |
| 4 | `prototipo/index.html` (prototipo navegable). |
| 5 | `prototipo/capturas/*.png` (6 capturas desktop/móvil). |
| 6 | `evidencia/README.md`. |

## Pull requests

| PR | Rama head (base) | Contenido | Regla |
|---|---|---|---|
| **11A** | `...semana-11a-docs-lis671` (base `develop`) | README + docs + evidencia | Diff menor/igual 400 líneas |
| **11B** | `...semana-11b-prototipo-lis671` (base 11A) | `index.html` + capturas PNG | Solo si el total supera 400 líneas |

Si el diff total queda ≤400 líneas se entrega un único PR con base `develop`.

## Verificación antes de cada PR

1. El prototipo abre y navega por hash sin errores (verificado por `--dump-dom`).
2. Las 6 capturas se generan con Chrome headless (código de salida 0).
3. `git diff` vs la base para confirmar ≤400 líneas adicionadas por PR.
4. Confirmar que NO se modifican archivos fuera de `docs/asii-27/week-11/`.