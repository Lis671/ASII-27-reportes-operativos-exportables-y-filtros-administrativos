# Semana 10 — Diseño para movilidad (ASII-27)

Entregable conceptual de la semana 10: adaptación del módulo «Reportes operativos exportables
y filtros administrativos» a móvil (viewport 320–430 px), reduciendo carga cognitiva y
respetando roles, estados y recuperación ante conexión limitada.

## Alcance

- Propuesta responsive de **5 pantallas móviles (M-01..M-05)**: ASCII aquí y PNG en
  `docs/diagrams/`.
- Reglas de **breakpoint** (xs/sm/md/lg) y de navegación/foco móvil.
- **2 escenarios móviles** con decisiones de contenido y de error.

## Roles en móvil (misma matriz que semana 8)

| Rol | Filtrar | Ver detalle | CSV | PDF | Imprimir |
|---|---|---|---|---|---|
| Admin hospitalario | sí | sí | sí | sí | sí |
| Coordinador administrativo | sí | sí | sí | no | no |
| Personal médico | consulta | sí | no | no | no |
| Auditor | consulta | sí | sí | no | no |

## Pantallas

| Pantalla | Contenido | Traza |
|---|---|---|
| M-01 Reporte (filtros colapsados + tabla en tarjetas) | Filtros con disclosure; filas táctiles ≥ 48 px | RF-02, RF-03, RNF-01 |
| M-02 Detalle de admisión (CU-08) | Tarjeta de detalle de solo lectura | RF-11, RF-08 |
| M-03 Hojas de exportación (CSV/PDF/Imprimir) | Bottom sheet por rol; confirma «lo visible» | RF-05/06/07, RF-10, RNF-07 |
| M-04 Restricción por rol | Botones ocultos/deshabilitados; 403 con ayuda | RF-06, RF-11, RNF-08 (H-01/H-05, semana 9) |
| M-05 Recuperación sin conexión | Error recuperable conservando filtros; reintento | RNF-03, RNF-08 (H-02, semana 9) |

## Trazabilidad

- **RF:** RF-02, RF-03, RF-05, RF-06, RF-07, RF-08, RF-10, RF-11.
- **RNF:** RNF-01, RNF-03, RNF-07, RNF-08, RNF-12.