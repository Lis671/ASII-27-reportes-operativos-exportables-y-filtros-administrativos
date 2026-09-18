# Plan de issue, rama, worktree y PR — Semana 5 (ASII-27)

Entregable declarado por la ficha de la semana 5. Documenta cómo el trabajo de esta semana
se registra en el repositorio, respetando las reglas del plan individual.

## Issue

- **Issue #27** — «ASII-27: Reportes operativos exportables y filtros administrativos» (módulo propio).
- Subtarea de la semana 5: **contrato API + prototipo REST + decisión de microservicio**.
- Los PRs se vinculan con `Relates to #27` (no lo cierran: el módulo continúa).

## Rama

- **Nombre:** `feature/asii-27-semana-05-api-integracion-lis671`
- **Base:** `origin/develop` (regla: cada semana nace desde develop para PRs limpios).
- **Rama acumuladora de la semana:** contiene los 3 commits (5A, 5B, 5C) con el diff completo.

## Worktree

- **Ruta:** `C:\Users\Lisi\Documents\Proyecto Analisis\shi-asii-27-semana-05`
- Motivo: evidencia y ejecución del micro-HIS sin tocar el checkout principal ni el HIS Laravel.
- App autocontenida en `docs/asii-27/week-05/` (caja por semana, precedente semanas 3-4).

## Pull requests (apiladas, límite 400 líneas por PR)

| PR | Rama head (base) | Contenido | Líneas aprox. |
|---|---|---|---|
| **5A** | `...semana-05a-docs-lis671` (base `develop`) | Contrato API, migración, plan issue/rama/worktree/PR, diagramas, README | ~380 |
| **5B** | `...semana-05b-api-lis671` (base 5A) | `public/api.php`, `ApiReporteController`, mapeo de errores | ~340 |
| **5C** | `...semana-05c-pruebas-lis671` (base 5B) | `run-tests.php` (casos API) + evidencia | ~300 |

- Orden de merge en develop: **5A → 5B → 5C** (cadena apilada).

## Verificación antes de cada PR

1. `php -l` en todos los archivos PHP de la semana.
2. `php scripts/init-db.php` y `php scripts/run-tests.php` (0 fallidos).
3. `git diff` vs la base para confirmar ≤400 líneas adicionadas.
4. Confirmar que NO se modifican archivos fuera de `docs/asii-27/week-05/`.