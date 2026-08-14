# Semana 2 — Principio SOLID: Open/Closed (OCP)

## ASII-27 — Reportes operativos exportables y filtros administrativos

**Estudiante:** Lis Ivette Rosales Colindrez
**GitHub:** Lis671
**Módulo:** Reportes operativos exportables y filtros administrativos
**Proceso trabajado:** Filtrado y exportación reproducible de un reporte operativo (mismo proceso modelado en la Semana 1)
**Consigna individual:** Aplicar OCP al diseño de este flujo, definiendo RF/RNF, criterios de aceptación, diseño antes/después, y justificando responsabilidades y dependencias con evidencia verificable.
**Stack:** Laravel 12

---

## 1. Introducción

Esta actividad toma el proceso de negocio modelado en la Semana 1
(«filtrado y exportación reproducible de un reporte operativo») y lo
lleva a una mejora de diseño concreta aplicando el **Principio de
Abierto/Cerrado (OCP)**, tomado de la fuente obligatoria de la
actividad: MVP Cluster, *Diseño de software 2* (ver bibliografía).
El objetivo no es solo etiquetar el código con el nombre del
principio, sino mostrar una justificación arquitectónica: qué
responsabilidad tenía cada clase antes, por qué violaba el
principio, cómo quedó después, y qué evidencia (pruebas, commits)
demuestra el cumplimiento.

## 2. Problema identificado (diseño "antes")

El flujo de filtrado y exportación se implementó inicialmente en una
única clase, `ReporteOperativoService`, que:

- Encadena un `if` por cada filtro administrativo (rango de fecha,
  departamento, estado) directamente sobre el query.
- Encadena un `if/elseif` por cada formato de exportación soportado
  (`csv`, `pdf`).

Código completo en [`01-diseno-antes/ReporteOperativoService.php`](01-diseno-antes/ReporteOperativoService.php)
y diagrama en [`05-diagramas-clases/antes.puml`](05-diagramas-clases/antes.puml).

Según la fuente obligatoria de la actividad, el principio de
abierto-cerrado establece que "no se debe modificar el código de una
clase o entidad, sino que estas deben de ser extendidas" (MVP
Cluster, *Diseño de software 2*). El diseño "antes" incumple
esto de forma directa: **cada filtro o formato nuevo obliga a abrir y
editar `ReporteOperativoService`**, arriesgando el comportamiento de
los filtros y formatos que ya funcionan y ya fueron probados. La
fuente señala también que cumplir el principio de responsabilidad
única (SRP) favorece el cumplimiento de OCP, aunque uno no garantiza
el otro; en este caso, la clase además concentra dos responsabilidades
distintas (filtrar y exportar) en el mismo método, lo que agrava el
problema pero no es el foco de esta entrega (el foco es OCP).

## 3. Diseño aplicando OCP (diseño "después")

Se introdujeron dos abstracciones (contratos) de las que depende el
orquestador, en lugar de depender de implementaciones concretas:

- **`FiltroReporte`** — contrato para cualquier filtro administrativo.
- **`ExportadorReporte`** — contrato para cualquier formato de
  exportación.

`ReporteOperativoService` queda **cerrado a modificación**: solo
recorre colecciones de `FiltroReporte` y `ExportadorReporte`
inyectadas por el contenedor de Laravel, sin conocer sus
implementaciones concretas. El catálogo de filtros y formatos queda
**abierto a extensión**: `ReporteOperativoServiceProvider` es el
único punto donde se declara qué filtros y qué exportadores existen,
mediante `tag()`/`tagged()`.

Archivos:

- Contratos: [`02-diseno-despues/Contracts/`](02-diseno-despues/Contracts)
- Filtros concretos: [`02-diseno-despues/Filters/`](02-diseno-despues/Filters)
- Exportadores concretos: [`02-diseno-despues/Exporters/`](02-diseno-despues/Exporters)
- Orquestador: [`02-diseno-despues/Services/ReporteOperativoService.php`](02-diseno-despues/Services/ReporteOperativoService.php)
- Registro de extensión: [`02-diseno-despues/Providers/ReporteOperativoServiceProvider.php`](02-diseno-despues/Providers/ReporteOperativoServiceProvider.php)
- Controlador: [`02-diseno-despues/Http/Controllers/ReporteOperativoController.php`](02-diseno-despues/Http/Controllers/ReporteOperativoController.php)
- Diagrama: [`05-diagramas-clases/despues.puml`](05-diagramas-clases/despues.puml)

### Evidencia de extensión sin modificación

Para demostrar que el diseño realmente quedó abierto a extensión, se
agregaron **después** de terminado el orquestador dos elementos
nuevos, sin editar `ReporteOperativoService.php`:

- `FiltroPorTipoSolicitud` (nuevo filtro administrativo).
- `ExportadorExcel` (nuevo formato de exportación).

Ambos se incorporaron creando la clase correspondiente y agregando
una línea en `ReporteOperativoServiceProvider`. La evidencia
verificable de esto es el propio historial Git: el commit que agrega
cada clase nueva no toca `Services/ReporteOperativoService.php` (ver
`git log -p` indicado en [`03-evidencia/README.md`](03-evidencia/README.md)).

## 4. Responsabilidades y dependencias (justificación)

| Elemento | Responsabilidad única | Depende de |
|---|---|---|
| `FiltroReporte` (interfaz) | Definir el contrato para aplicar una condición de filtrado sobre un query. | Nada (abstracción) |
| `ExportadorReporte` (interfaz) | Definir el contrato para transformar resultados en un archivo exportado. | Nada (abstracción) |
| `FiltroPorRangoFecha` / `FiltroPorDepartamento` / `FiltroPorEstado` / `FiltroPorTipoSolicitud` | Aplicar una única condición administrativa concreta. | `FiltroReporte` |
| `ExportadorCsv` / `ExportadorPdf` / `ExportadorExcel` | Generar el archivo en un único formato concreto. | `ExportadorReporte` |
| `ReporteOperativoService` | Orquestar: aplicar los filtros que correspondan y delegar la exportación en el exportador correcto. | `FiltroReporte`, `ExportadorReporte` (abstracciones, no implementaciones) |
| `ReporteOperativoServiceProvider` | Declarar qué implementaciones concretas existen y ensamblarlas para el orquestador. | Todas las implementaciones concretas |
| `ReporteOperativoController` | Traducir la solicitud HTTP en criterios y formato, y devolver el archivo. | `ReporteOperativoService` |

La dependencia de alto nivel (`ReporteOperativoService`) apunta hacia
las abstracciones (`FiltroReporte`, `ExportadorReporte`) y no hacia
las clases concretas de bajo nivel; son las clases concretas las que
dependen de la abstracción al implementarla. Esto es lo que permite
que el catálogo crezca sin reabrir el orquestador, y es la base
técnica sobre la que se sostiene el cumplimiento de OCP en este
diseño.

## 5. RF/RNF y criterios de aceptación

Ver detalle completo en
[`04-rf-rnf-criterios/requisitos-y-criterios.md`](04-rf-rnf-criterios/requisitos-y-criterios.md).

## 6. Evidencia de ejecución y validación

Ver [`03-evidencia/README.md`](03-evidencia/README.md) para los
comandos de ejecución (`php artisan test`) y la trazabilidad Git
requerida por la consigna (`git log --oneline`, `git log -p`, árbol
de archivos, enlace al commit evaluado).

## 7. Conclusión

Con esta actividad se logró identificar una violación concreta de
OCP en el flujo de filtrado y exportación del módulo (una clase que
debía modificarse cada vez que se agregaba un filtro o un formato) y
transformarla en un diseño donde el orquestador quedó cerrado a
modificación mientras el catálogo de filtros y exportadores quedó
abierto a extensión mediante interfaces y un punto único de registro
en el `ServiceProvider`. La decisión más relevante fue hacer que
`ReporteOperativoService` dependiera únicamente de las abstracciones
`FiltroReporte` y `ExportadorReporte` en lugar de nombres concretos
de formato, ya que es esa dependencia invertida la que hace posible
agregar `FiltroPorTipoSolicitud` y `ExportadorExcel` sin abrir el
orquestador. Como limitación, el diseño no cubre todavía la
composición de filtros con lógica condicional compleja (por ejemplo,
reglas que combinen varios criterios con `OR`), y la evidencia de
ejecución real (`php artisan test`) debe completarse en el entorno
local con Laravel 12 instalado, ya que este entregable documenta y
valida sintácticamente el diseño, pero no fue ejecutado dentro de un
proyecto Laravel en línea. La evidencia disponible —las pruebas
unitarias que ejercitan filtros y exportadores mediante dobles de
prueba, y el historial Git que muestra que los commits de extensión
no modifican el orquestador— respalda directamente el cumplimiento
de los criterios de aceptación AC-03 y AC-04, que son el núcleo de lo
que exige el principio de abierto/cerrado para este flujo.

## 8. Bibliografía

MVP Cluster. "Diseño de software 2". https://mvpcluster.com/diseno-de-software-2/ (consulta: 31 de julio de 2026).

Documentación oficial de PHP. "Supported Versions" y manual de PDO. https://www.php.net/docs.php (referencia general del entorno de ejecución PHP/Laravel; no se citan pasajes textuales).

---

## 9. Archivos del entregable

```text
docs/semana 2-solid/
├── README.md
├── DECLARACION_IA.md
├── guia-defensa-oral.md
├── 01-diseno-antes/
│   └── ReporteOperativoService.php
├── 02-diseno-despues/
│   ├── Contracts/
│   ├── Filters/
│   ├── Exporters/
│   ├── Services/
│   ├── Providers/
│   └── Http/Controllers/
├── 03-evidencia/
│   ├── README.md
│   └── tests/ReporteOperativoOcpTest.php
├── 04-rf-rnf-criterios/
│   └── requisitos-y-criterios.md
└── 05-diagramas-clases/
    ├── antes.puml
    └── despues.puml
```
