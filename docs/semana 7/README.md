# ASII-27 — Semana 7 · Diseño de componentes y refactorización

**Módulo 27:** Reportes operativos exportables y filtros administrativos
**Flujo objetivo:** «filtrado y exportación reproducible de un reporte operativo»
**Estudiante:** Lis Ivette Rosales Colindrez (`Lis671`)
**Entrega:** diagrama de componentes, contratos de entrada/salida y refactor antes/después con justificación.

## Alcance

Diseño de los componentes backend y frontend del Micro-HIS de las semanas 3-5, y un
refactor **conceptual** (sin ampliar el módulo) del punto con mayor acoplamiento entre
reportes operativos, filtros administrativos, datos fuente, exportación CSV/PDF e impresión.

No se implementa código esta semana: los componentes propuestos son el target del diseño
y pueden ejecutarse en la caja `week-05` sin modificar Application/Domain/Persistence.

## Documentos

| Archivo | Contenido |
|---|---|
| `docs/01-issue-rama-worktree-pr.md` | Plan de issue, rama, worktree y PR. |
| `docs/02-componentes.md` | Diagrama de componentes backend/frontend y fronteras de dependencia. |
| `docs/03-contratos.md` | Contratos de entrada/salida por componente y por formato. |
| `docs/04-refactor-antes-despues.md` | Punto de acoplamiento, antes/después, justificación y métricas. |
| `docs/diagrams/*.puml` + `*.png` | Diagramas editables y renderizados. |

## Trazabilidad

- Toma los **RF** (filtros `RF-02`/`RF-03`, tabla `RF-04`, exportación PDF `RF-05`, CSV `RF-06`,
  impresión `RF-07`, reproducible `RF-10`, solo lectura `RF-11`) y **RNF** (autenticación/tenant
  `RNF-01`, permisos 403 `RNF-02`, minimización `RNF-03`, usabilidad `RNF-08`, OCP `RNF-10`)
  definidos en la semana 2.
- Mantiene la arquitectura por capas del Micro-HIS (Presentation / Application / Domain / Persistence)
  de las semanas 3-4 y el contrato cliente-servidor de la semana 5.

## Verificación

- Diagramas editables en `docs/diagrams/*.puml` y render probado a `*.png`.
- Sin cambios fuera de `docs/asii-27/week-07/` (regla de delimitación de módulos).