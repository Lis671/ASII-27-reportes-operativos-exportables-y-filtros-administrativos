# Semana 1 — Diagramas UML

## ASII-27 — Reportes operativos exportables y filtros administrativos

**Estudiante:** Lis Ivette Rosales Colindrez  
**GitHub:** Lis671  
**Módulo:** ASII-27 — Reportes operativos exportables y filtros administrativos  
**Proceso modelado:** Filtrado y exportación reproducible de un reporte operativo

---

## 1. Objetivo

Modelar mediante UML el proceso de filtrado y exportación reproducible de un reporte operativo, representando sus actores, flujo de actividades, participantes, mensajes, validaciones y excepciones.

Los diagramas mantienen trazabilidad entre sí para representar el mismo proceso desde diferentes perspectivas.

---

## 2. Alcance

El proceso contempla:

- Consulta de un reporte operativo.
- Aplicación de filtros administrativos.
- Validación de los filtros.
- Consulta de información.
- Visualización de resultados.
- Solicitud de exportación.
- Generación del archivo.
- Entrega del archivo exportado.
- Manejo de filtros inválidos.
- Manejo de consultas sin resultados.
- Manejo de errores durante la exportación.
- Validación de autenticación y autorización como condición de acceso.

---

## 3. Fuera de alcance

Quedan fuera del proceso:

- Analytics e indicadores.
- Dashboard y UI/UX transversal.
- Auditoría.
- Gestión de usuarios.
- Administración de roles y permisos.
- Creación o modificación de información clínica.

---

## 4. Actores y participantes

### Actor principal

**Usuario administrativo**

Interactúa con el módulo para consultar, filtrar, visualizar y exportar reportes operativos.

### Actor secundario

**Servicio de Autenticación y Autorización**

Permite validar las condiciones de acceso al módulo.

### Participantes técnicos

**Interfaz de Reportes**

Representa la interfaz mediante la cual el usuario interactúa con el proceso.

**Módulo de Reportes**

Procesa las solicitudes, valida los filtros y coordina la consulta y exportación.

**Base de Datos**

Proporciona la información necesaria para generar los resultados del reporte.

---

## 5. Diagramas

### 5.1 Casos de uso

Archivo fuente:

`01-Casos-de-Uso/casos-de-uso.puml`

Representa los objetivos principales del usuario dentro del módulo:

- CU-01 — Consultar reporte operativo.
- CU-02 — Aplicar filtros administrativos.
- CU-03 — Visualizar resultados.
- CU-04 — Exportar reporte.

---

### 5.2 Diagrama de actividad

Archivo fuente:

`02-Actividad/actividad.puml`

Representa el flujo del proceso, incluyendo:

- Validación de filtros.
- Corrección de filtros inválidos.
- Consulta de información.
- Ausencia de resultados.
- Visualización.
- Solicitud de exportación.
- Generación del archivo.
- Error de exportación.
- Resultado exitoso.

---

### 5.3 Diagrama de secuencia

Archivo fuente:

`03-Secuencia/secuencia.puml`

Representa la interacción entre:

- Usuario administrativo.
- Interfaz de Reportes.
- Módulo de Reportes.
- Servicio de Autenticación y Autorización.
- Base de Datos.

También representa las validaciones y escenarios alternativos mediante `alt` y `loop`.

---

## 6. Trazabilidad

La matriz de trazabilidad se encuentra en:

`04-Trazabilidad/matriz-trazabilidad.md`

La matriz relaciona los requisitos con los casos de uso, actividades y mensajes del diagrama de secuencia.

---

## 7. Archivos del entregable

```text
Semana 1 - Diagramas UML/
│
├── 01-Casos-de-Uso/
│   ├── casos-de-uso.puml
│   └── casos-de-uso.png
│
├── 02-Actividad/
│   ├── actividad.puml
│   └── actividad.png
│
├── 03-Secuencia/
│   ├── secuencia.puml
│   └── secuencia.png
│
├── 04-Trazabilidad/
│   └── matriz-trazabilidad.md
│
└── README.md