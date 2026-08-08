# Matriz de Trazabilidad
## ASII-27 — Reportes operativos exportables y filtros administrativos

**Estudiante:** Lis Ivette Rosales Colindrez  
**GitHub:** Lis671  
**Módulo:** ASII-27 — Reportes operativos exportables y filtros administrativos  
**Proceso:** Filtrado y exportación reproducible de un reporte operativo

---

## 1. Requisitos funcionales

| ID | Requisito | Casos de uso | Diagrama de actividad | Diagrama de secuencia |
|---|---|---|---|---|
| RF-01 | Consultar un reporte operativo | CU-01 Consultar reporte operativo | Consultar reporte operativo / Ejecutar consulta | Usuario → Interfaz → Módulo |
| RF-02 | Aplicar filtros administrativos | CU-02 Aplicar filtros administrativos | Ingresar filtros / Validar filtros | Usuario → Interfaz → Módulo |
| RF-03 | Validar los filtros antes de ejecutar la consulta | CU-02 Aplicar filtros administrativos | ¿Filtros válidos? | Validar filtros / `alt Filtros inválidos` |
| RF-04 | Visualizar los resultados del reporte | CU-03 Visualizar resultados | Generar resultados filtrados / Mostrar resultados | Módulo → Interfaz → Usuario |
| RF-05 | Gestionar una consulta sin resultados | CU-01 Consultar reporte operativo | ¿Existen resultados? / Mostrar "Sin resultados" | `alt Sin resultados` |
| RF-06 | Solicitar la exportación del reporte | CU-04 Exportar reporte | Solicitar exportación | Usuario → Interfaz → Módulo |
| RF-07 | Generar el archivo del reporte | CU-04 Exportar reporte | Generar archivo de reporte | Módulo → Módulo: Generar archivo |
| RF-08 | Informar errores durante la exportación | CU-04 Exportar reporte | ¿Exportación exitosa? / Mostrar mensaje de error | `alt Error durante la exportación` |
| RF-09 | Entregar el archivo exportado al usuario | CU-04 Exportar reporte | Preparar archivo para descarga / Recibir archivo exportado | Módulo → Interfaz → Usuario |

---

## 2. Requisitos de acceso y seguridad

| ID | Requisito | Casos de uso | Diagrama de actividad | Diagrama de secuencia |
|---|---|---|---|---|
| RNF-01 | Verificar autenticación y autorización antes de acceder al reporte | CU-01, CU-02, CU-04 | Condición de acceso al proceso | Módulo → Servicio de Autenticación y Autorización |
| RNF-02 | Respetar el aislamiento por tenant | Condición de acceso | Condición de acceso al proceso | Validación de contexto de acceso |

> **Nota:** RNF-02 se mantiene como condición arquitectónica del proceso. La consigna y documentación disponible establecen el uso de aislamiento por tenant, pero no especifican en detalle una interacción independiente dentro del flujo de exportación.

---

## 3. Trazabilidad de excepciones

| ID | Excepción | Actividad | Secuencia | Resultado esperado |
|---|---|---|---|---|
| EX-01 | Filtros inválidos | ¿Filtros válidos? → Mostrar error → Corregir filtros | `alt Filtros inválidos` + `loop` | El usuario corrige los filtros y vuelve a validarlos |
| EX-02 | Consulta sin resultados | ¿Existen resultados? → Mostrar "Sin resultados" | `alt Sin resultados` | Se informa al usuario y finaliza el proceso |
| EX-03 | Error durante la exportación | ¿Exportación exitosa? → Mostrar error | `alt Error durante la exportación` | Se informa al usuario y finaliza el proceso |

---

## 4. Correspondencia entre diagramas

Los tres diagramas representan el mismo proceso de negocio:

**Filtrado y exportación reproducible de un reporte operativo.**

La correspondencia principal es:

| Proceso | Casos de uso | Actividad | Secuencia |
|---|---|---|---|
| Consulta | CU-01 | Consultar reporte / Ejecutar consulta | Solicitar reporte |
| Filtrado | CU-02 | Ingresar y validar filtros | Enviar y validar filtros |
| Visualización | CU-03 | Mostrar resultados | Resultados → Interfaz → Usuario |
| Exportación | CU-04 | Solicitar y generar exportación | Solicitar exportación → Generar archivo |
| Excepciones | Asociadas a los CU | Decisiones y flujos alternativos | `alt` / `loop` |

---

## 5. Criterio de trazabilidad

Cada requisito funcional del proceso tiene representación en los tres diagramas:

- Los **casos de uso** definen qué objetivos puede realizar el usuario.
- El **diagrama de actividad** representa el flujo, decisiones, excepciones y resultado.
- El **diagrama de secuencia** representa los participantes y mensajes necesarios para ejecutar el proceso.

La trazabilidad permite verificar que los tres diagramas mantienen el mismo alcance y que las excepciones principales del proceso están representadas de forma consistente.