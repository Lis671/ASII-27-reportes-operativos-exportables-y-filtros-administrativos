# Semana 8 — Wireframes anotados (ASII-27)

Seis pantallas/estados del módulo. En ASCII aquí y como PNG (PlantUML salt) en
`docs/diagrams/`.

## WF-01 — Vista del módulo (estado lleno)

Pantalla: `docs/diagrams/wf-01-vista-principal.puml`.

```
+----------------------------------------------------------------------------------+
|  [logo]  SHI · Reportes operativos      Admin hospitalario      [Salir]          |
+----------------------------------------------------------------------------------+
|  FILTROS (RF-02)                                                                  |
|  Desde [  2026-01-01 ]   Hasta [  2026-01-31 ]   Tipo [Admisiones v]  [Buscar]   |
|  Tenant: Hospital Central   (desde contexto autenticado · RNF-01)                 |
+----------------------------------------------------------------------------------+
|  RESULTADOS · 12 admisiones encontradas                              WF-06        |
|  +----+---------+----------+----------+----------+----------+----------+        |
|  | #  | Paciente| Servicio | Ingreso  | Egreso   | Estado   | Acciones |        |
|  +----+---------+----------+----------+----------+----------+----------+        |
|  | 1  | M. Ríos | Urgencias| 2026-01-02| 2026-01-04| Alta     | [Ver]    |        |
|  | 2  | J. Lema | Cirugía  | 2026-01-03| 2026-01-08| Alta     | [Ver]    |        |
|  | ...          (paginado · orden admitted_at, id · RF-10)             |        |
|  +----+---------+----------+----------+----------+----------+----------+        |
|          « 1 2 3 »   | mostrando 1-10 de 12                                  |    |
+----------------------------------------------------------------------------------+
|  EXPORTAR (RF-06 / RF-05 / RF-07 - WF-03)      [CSV]  [PDF]  [Imprimir]          |
+----------------------------------------------------------------------------------+
```

**Reglas anotadas:** tenant jamás por parámetro (`RNF-01`); la tabla es paginada (`RF-03`);
el orden es determinístico (`RF-10`); cada acción de exportación se audita (`RNF-12`).

## WF-02 — Estados vacío y error recuperable

Pantalla: `docs/diagrams/wf-02-estados.puml`.

```
+----------------------------------------------------------------------------------+
|  FILTROS (RF-02)                                                                  |
|  Desde [  2026-02-01 ]   Hasta [  2026-02-29 ]   Tipo [Admisiones v]  [Buscar]   |
+----------------------------------------------------------------------------------+
|  (A) ESTADO VACIO                                                (B) ERROR       |
|                                                                                  |
|        []  Sin resultados para el filtro indicado                 [!] No pudimos |
|        proba ajustar rango o cambiar el tipo                cargar el reporte.  |
|        [Volver a filtros] (RF-03)                    [Reintentar] [Ajustar filtros]|
|        los filtros se conservan                                             |
+----------------------------------------------------------------------------------+
```

**Reglas anotadas:** ambos estados **no pierden los filtros** (`RNF-08`); los mensajes son
explícitos y accionables.

## WF-03 — Exportación e impresión («lo visible»)

Pantallas: `docs/diagrams/wf-03-exportacion.puml`.

```
(1) Dialogo EXPORTAR (RF-06 / RF-05)
+-------------------------------------------+
|  Exportar reporte operativo               |
|  Se exporta exactamente lo que se ve (RF-10)|
|                                           |
|  (o) CSV      -> reporte-operativo.csv    |
|  ( ) PDF      -> reporte-operativo.pdf    |
|  [Exportar]  [Cancelar]                   |
+-------------------------------------------+

(2) IMPRIMIR (RF-07)
+-------------------------------------------+
|  Imprimir tabla visible                   |
|  vista previa del navegador con la tabla  |
|  [Imprimir]  [Cancelar]                   |
+-------------------------------------------+

(3) Exito de exportacion
+-------------------------------------------+
|  [x] CSV descargado (reporte-operativo.csv)|
|      con la tabla y los filtros aplicados |
+-------------------------------------------+
```

**Reglas anotadas:** el CSV lleva BOM UTF-8 (`RNF-07`); el PDF (planeado) muestra los filtros
aplicados (`RF-05`); la impresión usa la vista imprimible (`RF-07`); la acción queda en auditoría
(`RNF-12`).

## WF-04 — Detalle de un registro (CU-08)

Pantalla: `docs/diagrams/wf-04-detalle.puml`.

```
+----------------------------------------------------------------------------------+
|  DETALLE DE ADMISION  #12 · M. Ríos                     [Volver a la tabla]     |
+----------------------------------------------------------------------------------+
|  Paciente      Maria Rios G.                                                      |
|  Identificador 000-1234-5678                                                     |
|  Servicio      Urgencias                                                         |
|  Ingreso       2026-01-02 08:14                                                   |
|  Egreso        2026-01-04 11:05                                                   |
|  Estado        Alta                                                                |
|  Notas         Diagnostico preliminar: gastroenteritis aguda                       |
+----------------------------------------------------------------------------------+
```

**Regla anotada:** consulta de solo lectura del dato fuente (`RF-11`); visible según el rol
(Admin, Coordinador, Médico, Auditor).

## WF-05 — Restricción por rol (solo lectura / 403)

Pantallas: `docs/diagrams/wf-05-rol.puml`.

```
(1) Personal medico / Auditor
+----------------------------------------------------------------------------------+
|  FILTROS ...  [Buscar]     EXPORTAR: [CSV] (PDF e impresion ocultos)              |
|                                  [CSV solo para Auditor]                         |
|  RESULTADOS ...                                                                   |
|  +----+----------+----------+----------+----------+----------+                   |
|  | 1  | M. Ríos | Urgencias| 2026-01-02| 2026-01-04| Alta     | [Ver]    |        |
|  +----+----------+----------+----------+----------+----------+                   |
+----------------------------------------------------------------------------------+

(2) Intento forzado de PDF (rol sin permiso)
+-------------------------------------------+
|  [!] 403 · No autorizado para exportar PDF|
|  Su rol permite solo CSV en este modulo.  |
|  [Volver a la tabla]                      |
+-------------------------------------------+
```

**Reglas anotadas:** las acciones no autorizadas **se ocultan** (no se muestran); si se fuerzan
por URL el backend responde `403` explícito (`RNF-08`) sin perder la tabla visible.

## WF-06 — Paginación y orden determinístico

Pantallas: `docs/diagrams/wf-06-paginacion.puml`.

```
+----------------------------------------------------------------------------------+
|  RESULTADOS · 12 admisiones encontradas · paginas: « 1 2 3 »                     |
|  +----+----------+----------+----------+----------+----------+                   |
|  | #  | Paciente | Servicio | Ingreso  | Egreso   | Estado   |                   |
|  | 1  | M. Ríos | Urgencias| 2026-01-02| 2026-01-04| Alta     |   (pagina 1-3)   |
|  | ...                                                                 |         |
|  +----+----------+----------+----------+----------+----------+                   |
|  mostrando 1-10 de 12 · orden estable: admitted_at asc, id asc (RF-10)           |
+----------------------------------------------------------------------------------+
```

**Regla anotada:** orden y total reproducibles entre peticiones (`RF-10`), base de la
exportación y de la trazabilidad (`RNF-12`).

## Resumen de navegacion

```
WF-01 (central) -> WF-04 (detalle)  \ 
           -> WF-03 (exportar)       -> WF-06 (paginacion en toda tabla)
           -> WF-02 (vacio/error)   /
           -> WF-05 (restriccion por rol)
```