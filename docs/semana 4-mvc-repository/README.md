# Módulo 28 — Reportes operativos exportables y filtros administrativos

**Estudiante:** Lis Ivette Rosales Colindrez (Lis671)
**Actividad:** Actividad integradora de arquitectura federada y persistencia (Semana 4)
**Repositorio base del equipo:** https://github.com/compilations-teams/sistema-hospitalario-integrado-SistenasII-2026

---

## Estado de este entregable

Esta ronda de trabajo cubrió **únicamente documentación** (fase de
especificación y diseño), tal como se solicitó, preparada en este
repositorio personal antes de abrir la rama y el Pull Request en el
repositorio base del equipo. **Todavía no incluye código, migraciones
ni pruebas** — eso corresponde a la siguiente fase del flujo SDD que
exige la consigna (paso 3 en adelante del apartado 5: implementar en
incrementos pequeños Domain → Application → Infrastructure →
Presentation).

## Archivos de esta carpeta

```text
docs/modulos/mod28/
├── README.md                              (este archivo)
├── ESPECIFICACION.md                      (problema, actores, historia,
│                                            alcance, reglas, criterios
│                                            de aceptación, contratos)
├── ADR-001-arquitectura.md                (Repository, propietario
│                                            CENTRAL/HOSPITAL, PostgreSQL,
│                                            transacción, UUID lógicos,
│                                            comportamiento offline)
└── diagramas/
    ├── 01-casos-de-uso.puml
    ├── 02-clases-diseno.puml
    ├── 03a-secuencia-camino-principal.puml
    ├── 03b-secuencia-excepcion-rango-fecha.puml
    ├── 04-componentes-capas-shi.puml
    └── 05-vista-datos-er.puml
```

Los cinco artefactos UML exigidos por el apartado 7 de la consigna
están cubiertos: casos de uso, clases de diseño, dos secuencias
(camino principal y una excepción relevante), componentes/capas
ubicando el módulo dentro del SHI, y la vista de datos (fragmento
ER). Todos son fuentes editables `.puml`; falta renderizarlos a
imagen antes de adjuntarlos al Pull Request (ver "Próximos pasos").

## Próximos pasos (no incluidos en esta ronda)

1. **Renderizar** los seis archivos `.puml` a imagen (PlantUML/VS
   Code, igual que en semanas anteriores) y adjuntar la versión
   renderizada junto a la fuente.
2. **Sincronizar** la rama principal del repositorio base del equipo
   y crear el worktree/rama `feat/mod28-reportes-operativos-filtros`
   (apartado 5, pasos 1–2).
3. **Copiar** esta carpeta (`docs/modulos/mod28/`) al repositorio
   base del equipo, respetando la misma ruta.
4. **Implementar** la entrega vertical mínima en Laravel + PostgreSQL
   siguiendo Domain → Application → Infrastructure → Presentation,
   de acuerdo con los nombres de clase ya fijados en
   `diagramas/02-clases-diseno.puml` y `ADR-001-arquitectura.md`.
5. **Escribir pruebas**: mínimo 3 de dominio/regla (rango de fecha,
   formato no soportado, escape anti-inyección CSV), 2 de
   aplicación/feature (filtros combinados, cero resultados) y 1 de
   integración PostgreSQL (equivalencia pantalla/archivo).
6. **Completar `EVIDENCIA.md` y `DECLARACION_IA.md` finales** del
   módulo (este `DECLARACION_IA.md` de esta carpeta cubre solo la
   fase de documentación; se ampliará cuando exista código y
   evidencia de ejecución real).
7. **Abrir el Pull Request en modo borrador** en el repositorio base
   del equipo, sin fusionar (apartados 5.7–5.8 y 15).

## Alcance de esta actividad respecto a semanas anteriores

Este módulo retoma el mismo dominio de negocio trabajado en las
Semanas 1–3 (filtrado y exportación de solicitudes administrativas),
pero se redefine para integrarse al **repositorio y stack reales del
equipo** (Laravel + PostgreSQL, arquitectura federada CENTRAL/
HOSPITAL), en vez del Micro-HIS vanilla construido solo con fines
educativos en la Semana 3. Las decisiones de capas (Presentation /
Application / Domain / Persistence-Infrastructure) y de puertos con
interfaz + adaptador real + doble de prueba se mantienen
conceptualmente, ajustadas a los nombres y convenciones que exige
esta actividad (`Repository`, `Infrastructure`, UUID lógicos, RN-03).
