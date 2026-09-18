# Semana 10 — Propuesta responsive: 5 pantallas móviles (ASII-27)

Pantallas para viewport 320–430 px del módulo «Reportes operativos exportables y filtros
administrativos». ASCII aquí; PNG en `docs/diagrams/` (PlantUML salt). Mobile-first.

## M-01 — Reporte con filtros colapsados y tabla en tarjetas

PNG: `docs/diagrams/m-01-reporte.puml`.

```
┌──────────────────────────────┐
│ ← Reportes operativos   [👤] │
│ ┌──────────────────────────┐ │
│ │ ▾ FILTROS                │ │
│ │   Desde [2026-01-01]     │ │
│ │   Hasta [2026-01-31]     │ │
│ │   Tipo  [Admisiones ⌄]   │ │
│ │   [Buscar]               │ │
│ └──────────────────────────┘ │
│ RESULTADOS - 12 admisiones   │
│ ┌──────────────────────────┐ │
│ │ M. Ríos · Urgencias      │ │
│ │ Ing 02/01 · Egr 04/01    │ │
│ │ Estado: Alta  [Ver]      │ │
│ └──────────────────────────┘ │
│ ┌──────────────────────────┐ │
│ │ J. Lema · Cirugía        │ │
│ │ Ing 03/01 · Egr 08/01    │ │
│ │ Estado: Alta  [Ver]      │ │
│ └──────────────────────────┘ │
│               « 1 2 3 »      │
├──────────────────────────────┤
│ [Exportar CSV] · [Más…]      │
└──────────────────────────────┘
```

**Decisiones:**
- Filtros en un `disclosure` colapsado por defecto: prioridad a los **datos** de admisión
  (reduce carga cognitiva; la acción primaria «Buscar» queda junto al botón cuando se expande).
- La tabla se convierte en **tarjetas táctiles ≥ 48 px** (WCAG 2.5.5; H-06 de la semana 9):
  fila = tarjeta con columnas esenciales ingreso/egreso/estado y acción [Ver] (CU-08).
- Botón **sticky** «Exportar CSV» al pie (vía del rol Admin/Coordinador) + menú secundario «Más…».
- Tenant jamás en pantalla/URL: se muestra en el encabezado desde el contexto autenticado (RNF-01).

## M-02 — Detalle de admisión (CU-08)

PNG: `docs/diagrams/m-02-detalle.puml`.

```
┌──────────────────────────────┐
│ ← Detalle · M. Ríos          │
│ ┌──────────────────────────┐ │
│ │ Paciente    Maria Rios G │ │
│ │ ID         000-1234-5678 │ │
│ │ Servicio   Urgencias     │ │
│ │ Ingreso    2026-01-02    │ │
│ │ Egreso     2026-01-04    │ │
│ │ Estado     Alta          │ │
│ │ Notas      Gastroent.    │ │
│ └──────────────────────────┘ │
│ [Volver al reporte]          │
└──────────────────────────────┘
```

**Decisiones:** una sola columna; sin edición (solo lectura, RF-11); botón volver arriba.
`[Ver]` con objetivo táctil amplio.

## M-03 — Hojas de exportación (CSV / PDF / Imprimir)

PNG: `docs/diagrams/m-03-exportacion.puml`.

```
┌──────────────────────────────┐
│ EXPORTAR (Admin)             │
│ Se exporta lo que se ve      │
│ (RF-10).                     │
│ (o) CSV    reporte-operativo │
│ ( ) PDF    con filtros       │
│ [Confirmar] [Cancelar]       │
└──────────────────────────────┘

┌──────────────────────────────┐
│ IMPRIMIR (Admin)             │
│ Vista previa imprimible      │
│ de la tabla visible          │
│ [Imprimir] [Cancelar]        │
└──────────────────────────────┘
```

**Decisiones:**
- En móvil los menús se abren como **bottom sheets** (al alcance del pulgar), no como modales.
- Confirmación previa (corrige **H-04** de la semana 9): no hay descarga sin confirmar formato.
- Por rol: Coordinador solo ve CSV; Médico no ve exportar; Auditor ve CSV (trazabilidad);
  PDF/Imprimir ocultos cuando no corresponde (H-05 prevenido, no solo 403).
- CSV con BOM UTF-8 (RNF-07); PDF (planeado) muestra los filtros aplicados (RF-05).

## M-04 — Restricción por rol (ocultando acciones)

PNG: `docs/diagrams/m-04-rol.puml`.

```
┌──────────────────────────────┐
│ ← Reportes operativos   [👤] │
│ (rol: Médico - solo lectura) │
│ ┌──────────────────────────┐ │
│ │ ▾ FILTROS  [Buscar]      │ │
│ └──────────────────────────┘ │
│ RESULTADOS                   │
│ [card 1] [card 2] [card 3]   │
│ (sin botón de exportación)   │
├──────────────────────────────┤
│ [↥ Desplazarse arriba]       │
└──────────────────────────────┘

Si se fuerza la ruta de exportación:
┌──────────────────────────────┐
│ [!] 403 · No autorizado      │
│ Su rol no permite descargar  │
│ PDF. ¿Por qué? → ayuda       │
│ [Volver al reporte]          │
└──────────────────────────────┘
```

**Decisiones:** nada de exportación para Médico (RNF-01); el 403 (si se fuerza) con texto,
ícono y borde (corrige **H-01** de la semana 9: no solo color) y enlace de ayuda (H-05).
El toast usa `role="alert"` para lectores de pantalla.

## M-05 — Recuperación ante conexión limitada

PNG: `docs/diagrams/m-05-recuperacion.puml`.

```
┌──────────────────────────────┐
│ ← Reportes operativos        │
│ [!] No pudimos cargar        │
│ el reporte (red débil).      │
│ [Reintentar] [Ajustar        │
│  filtros]                    │
│  ── los filtros se           │
│  ── conservan ──             │
│ (carga previa en caché)      │
└──────────────────────────────┘
```

**Decisiones:**
- Detección de `navigator.onLine` + fallback de red con reintento automático (máx. 3 con
  backoff) y **sin perder los filtros** (RNF-03, RNF-08).
- La última tabla cargada se mantiene en caché para que el usuario nunca vea una pantalla en
  blanco durante la recuperación (H-02: el estado es percibible).
- La exportación offline se **encola**: al reconectarse se descarga con los mismos filtros
  (RNF-12 queda registrada quién/cuándo).