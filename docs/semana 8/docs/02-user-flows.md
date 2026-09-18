# Semana 8 — User flows por rol (ASII-27)

Cuatro flujos, uno por rol autorizado. Cada flujo cubre: ingreso, autorización (rol),
estados de carga/vacío/error, exportación y trazabilidad. Diagramas editables y PNG en
`docs/diagrams/`.

## Flujo (a) — Admin hospitalario (uso completo)

Diagrama: `docs/diagrams/user-flow-admin.puml`.

1. Ingresa al módulo «Reportes operativos» con su sesión autenticada (tenant por contexto).
2. **Autorización:** rol `Admin` → ve todas las acciones. `RNF-01`.
3. Ajusta filtros (desde, hasta, tipo de reporte, tenant). `RF-02`.
4. Solicita el reporte → estado carga → tabla paginada total (orden determinístico). `RF-03`, `RF-10`.
5. Ve detalle de un registro (relés) `CU-08` → `RF-08`.
6. **Exporta lo visible:** CSV (`RF-06`), PDF con filtros visible (`RF-05`), imprime (`RF-07`).
7. Si la API falla → error recuperable que mantiene los filtros (`RNF-08`).
8. Fin con auditoría de la exportación (`RNF-12`).

Estado en WF-01 (lleno), WF-04 (detalle), WF-06 (paginación). WF-03 exportación.

## Flujo (b) — Coordinador administrativo (filtra y exporta CSV)

Diagrama: `docs/diagrams/user-flow-coordinador.puml`.

1. Ingresa al módulo; **autorización** `Coordinador` → filtra y exporta **CSV**; PDF/impresión
   ocultos (no autorizado). `RF-06`.
2. Si intenta `PDF`/`Imprimir` por URL → estado `403` sin permiso (mantiene filtros). `RNF-08`.
3. Filtra, revisa tabla paginada y exporta CSV con los filtros aplicados. `RF-06`/`RF-10`.
4. Visualiza detalle de registro (read) `CU-08`.
5. Fin con registro de auditoría (`RNF-12`).

Estado de restricción en WF-05.

## Flujo (c) — Personal médico (consulta de solo lectura)

Diagrama: `docs/diagrams/user-flow-medico.puml`.

1. Consulta la tabla de admisiones operativas (solo lectura). `RF-11`.
2. **Autorización:** rol `Médico` → sin acciones de exportación (botones ocultos); puede abrir
   el detalle de un registro para lectura. `CU-08`.
3. Sin descargas: el módulo devuelve datos fuentes sin permitir mutación. `RF-11`.
4. Si la API responde `403` → mensaje explícito y retorno a la tabla visible. `RNF-08`.

Estado de restricción en WF-05.

## Flujo (d) — Auditor (consulta y trazabilidad CSV)

Diagrama: `docs/diagrams/user-flow-auditor.puml`.

1. Consulta de solo lectura con exportación **CSV** para evidencia de trazabilidad. `RF-06`, `RF-11`.
2. **Autorización:** `Auditor` → sin PDF ni impresión (solo CSV). `RF-10`.
3. Verifica en la tabla que el **contenido exportado coincide con lo visible** (cepillado
   determinístico). `RF-10`.
4. Cada exportación queda registrada (quién, cuándo, filtros, formato). `RNF-12`.
5. Estado de error → reintentable, sin perder los filtros. `RNF-08`.

## Estado de error y vacío (transversal)

Diagrama: `docs/diagrams/user-flow-estados.puml`.

- `GET /api/v1/reportes/operativos` con fecha desde>hasta → `422` explícito en el formulario.
- Red/timeout → error recuperable que **mantiene los filtros** y permite reintentar (`RNF-08`).
- Sin resultados → estado vacío «Sin resultados para el filtro indicado» + CTA volver a filtros. `RF-03`.
- Formato `pdf`/`print` no autorizado → oculta la acción (`WF-05`) o `403` si se fuerza.

Wireframes asociados: WF-02 (vacío/error) y WF-05 (permiso).