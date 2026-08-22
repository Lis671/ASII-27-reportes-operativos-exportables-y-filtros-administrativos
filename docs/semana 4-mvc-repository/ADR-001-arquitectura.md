# ADR-001 — Arquitectura del módulo 28 (Reportes operativos exportables y filtros administrativos)

**Estado:** Propuesto (borrador previo al Pull Request en el repositorio del equipo)
**Fecha:** agosto de 2026
**Autora:** Lis Ivette Rosales Colindrez (Lis671)

---

## Contexto

El módulo debe integrarse a la arquitectura híbrida federada del
Sistema Hospitalario Integrado (SHI): una base **CENTRAL** de
control y una base **HOSPITAL** independiente por sucursal, sin
claves foráneas remotas entre bases, usando Laravel + PostgreSQL
como stack objetivo (heredado del repositorio base del equipo, no el
Micro-HIS vanilla construido en la Semana 3 para fines educativos).

## Decisión

### 1. Propietario del dato: HOSPITAL

Las solicitudes administrativas, sus filtros y las exportaciones
generadas son datos **operativos locales** de cada hospital. Se
almacenan y se calculan exclusivamente en la base `HOSPITAL` de la
sucursal correspondiente. **CENTRAL no participa** en el camino
principal de este módulo: no se replica el detalle de las
solicitudes ni las exportaciones a CENTRAL. Esto es consistente con
la fila de este módulo en la tabla de asignaciones: *"HOSPITAL:
filtros y exportaciones se ejecutan en la fuente autorizada"*.

### 2. Patrón Repository

Se define un puerto en la capa de dominio/aplicación, no una
interfaz CRUD genérica, sino orientada al lenguaje del caso de uso:

```php
interface SolicitudAdministrativaRepository
{
    /**
     * @return SolicitudAdministrativa[]
     */
    public function buscarPorCriterios(CriteriosFiltro $criterios): array;
}

interface ReporteExportadoRepository
{
    public function registrarExportacion(ReporteExportado $reporte): void;
}
```

Dos adaptadores implementarán cada interfaz:

- **Eloquent/PostgreSQL** (`EloquentSolicitudAdministrativaRepository`,
  `EloquentReporteExportadoRepository`): implementación real sobre
  las tablas del hospital, usando Eloquent o Query Builder con
  *bindings* preparados (nunca SQL concatenado).
- **Fake/InMemory** (`InMemorySolicitudAdministrativaRepository`,
  `InMemoryReporteExportadoRepository`): usado en las pruebas de
  Application, para no depender de PostgreSQL en pruebas rápidas de
  regla de negocio y orquestación.

Ambos adaptadores deben cumplir el mismo contrato observable: dado
el mismo conjunto de criterios sobre los mismos datos, devuelven el
mismo resultado — esto es lo que sostiene el criterio de
reproducibilidad (CA-03) sin importar cuál implementación esté
detrás.

### 3. PostgreSQL como motor objetivo

Se usan migraciones Laravel reversibles. La tabla
`solicitudes_administrativas` (ya usada como dominio ficticio en las
semanas 2 y 3) se extiende con una tabla nueva,
`reportes_exportados`, para el registro de auditoría de cada
exportación (RN-05 / CA-06). No se habilita `pgvector`: este módulo
no requiere búsqueda semántica ni embeddings; solo aplica cuando el
módulo lo requiere (variante 04, ajena a este módulo).

### 4. Transacción local

Un evento de exportación implica dos efectos relacionados: generar
el archivo (o su contenido) y registrar la auditoría de esa
exportación. Ambos deben ocurrir de forma consistente: si el
registro de auditoría falla, la exportación no debe darse por válida
sin dejar rastro. Se envuelve la escritura del registro de auditoría
en una transacción de base de datos local (`DB::transaction`); la
generación del archivo en sí (efecto de E/S) se controla de forma
que un fallo posterior a la transacción no dependa del estado del
archivo para ser reproducible: el archivo siempre puede regenerarse
a partir del registro de auditoría (mismos filtros, mismo orden,
mismo corte temporal), por lo que la reproducibilidad no depende de
conservar el binario exportado.

### 5. Referencias lógicas, no FK remotas

El campo `usuario_solicitante_id` en `reportes_exportados` almacena
el **UUID lógico** del `central_user` autenticado (resuelto por el
módulo de identidad antes de invocar este caso de uso). No existe
una clave foránea de PostgreSQL hacia una tabla de CENTRAL — CENTRAL
y HOSPITAL son bases independientes. La integridad referencial de
ese UUID es responsabilidad del módulo de identidad/autorización, no
de este módulo.

### 6. Comportamiento ante desconexión

Como se detalla en `ESPECIFICACION.md` (sección 9), este módulo no
depende de ninguna llamada en vivo a CENTRAL dentro de su camino
principal. Continúa operando con normalidad si CENTRAL o la red
fallan, siempre que el actor ya cuente con una autorización vigente
resuelta previamente por los módulos 01/02.

### 7. Regla central obligatoria y su ubicación arquitectónica

La regla "la exportación refleja exactamente filtros, orden y corte
temporal, registra fecha de generación y escapa fórmulas CSV" es una
**regla de Dominio**, no de Presentation ni de Infrastructure: vive
en el objeto de dominio `ReporteExportado` (o en un *domain
service* `GeneradorReporteExportable`), de forma que se cumpla sin
importar si la exportación se solicitó por HTTP o por otro canal, y
sin importar si el adaptador de persistencia es Eloquent o el doble
de prueba en memoria.

## Alternativas consideradas

- **Registrar la auditoría de exportación en CENTRAL en vez de
  HOSPITAL:** descartada. Contradice la propiedad del dato definida
  para este módulo ("HOSPITAL: filtros y exportaciones se ejecutan
  en la fuente autorizada") y añadiría una dependencia de red al
  camino principal, rompiendo la continuidad ante desconexión.
- **Interfaz Repository genérica tipo CRUD (`find`, `save`,
  `delete`):** descartada a favor de una interfaz orientada al caso
  de uso (`buscarPorCriterios`, `registrarExportacion`), siguiendo la
  guía explícita de la actividad de evitar interfaces CRUD genéricas
  si no representan el lenguaje del dominio.

## Consecuencias

- Este módulo puede desarrollarse y probarse de forma aislada dentro
  del monorepo del equipo, sin depender de que CENTRAL esté
  implementado o disponible, siempre que exista un UUID de actor de
  prueba.
- La reproducibilidad del reporte no depende de conservar archivos
  binarios: puede reconstruirse desde el registro de auditoría, lo
  que simplifica las pruebas de integración PostgreSQL.
- Cualquier necesidad futura de correlacionar esta auditoría local
  con `cross_access_audit` de CENTRAL requiere un ADR adicional y no
  está cubierta por esta decisión.
