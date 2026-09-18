# Semana 11 — Prototipo navegable desktop/móvil (ASII-27)

Entregable de la semana 11: **prototipo navegable** del flujo principal del módulo
«Reportes operativos exportables y filtros administrativos», en escritorio y móvil,
cubriendo el **camino feliz** y un **error crítico** (403 PDF por rol), con roles, estados
y accesibilidad consistentes.

## Contenido

- `prototipo/index.html` — prototipo de una sola página, sin dependencias externas
  (CSS/JS inline), ruteo por hash y simulador de roles.
- `prototipo/capturas/*.png` — 6 capturas reales (Chrome headless): 3 escritorio (1440×900)
  y 3 móvil (390×844).
- `docs/01-issue-rama-worktree-pr.md` — plan de issue, rama, worktree y PR.
- `docs/02-prototipo.md` — rutas, mapa de navegación, camino feliz/error crítico y
  verificación contra los criterios de las semanas 9 y 10.
- `evidencia/README.md` — comando de captura reproducible.

## Rutas del prototipo

| Ruta | Pantalla | Flujo / referencia |
|---|---|---|
| `#reporte` | Reporte con filtros, tabla/tarjetas y paginación | Camino feliz — WF-01/WF-06 + M-01 |
| `#detalle/:id` | Detalle de una admisión | CU-08 (RF-08/RF-11) + M-02 |
| `#exportar` | Exportar CSV/PDF/Imprimir con confirmación | WF-03 + M-03 |
| `#403` | Error crítico: exportación no autorizada por rol | WF-05 + M-04 |
| `#offline` | Conexión limitada conservando filtros | WF-02 + M-05 |

Rol invocable por URL para las capturas: `index.html?role=Personal%20m%C3%A9dico#403`.

## Trazabilidad

- **RF:** RF-02, RF-03, RF-05, RF-06, RF-07, RF-08, RF-10, RF-11.
- **RNF:** RNF-01, RNF-03, RNF-07, RNF-08, RNF-12, accesibilidad WCAG 2.1 AA.
- Corrige en el prototipo los hallazgos H-01/H-02/H-04/H-05 de la semana 9 y aplica las
  pantallas/reglas M-01..M-05 de la semana 10.