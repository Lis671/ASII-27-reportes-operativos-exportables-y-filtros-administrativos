# Semana 10 — Reglas de breakpoint y navegación móvil (ASII-27)

## Breakpoints de la propuesta

| Breakpoint | Rango | Layout | Decisión de diseño |
|---|---|---|---|
| `xs` | 320–430 px | 1 columna; filtros colapsados; tabla en tarjetas; bottom sheet para exportar | Dispositivos del flujo de campo (coordinador/admin en sala) |
| `sm` | 431–767 px | 1 columna ampliada; tarjetas con más columnas visibles; chips de acción inline | Tablets en posición vertical |
| `md` | 768–1023 px | WF desktop con sidebar colapsable; filtros visibles; tabla compacta | Web/tablet horizontal |
| `lg` | ≥1024 px | Layout desktop completo (semana 8: WF-01..WF-06 y WF-05 rol) | Escritorio |

Regla base: **mobile-first**; se dimensionan primero las tarjetas y la acción de exportación
(CSV/PDF/Imprimir), después los filtros y la tabla de escritorio.

## Reglas de navegación y disposición móvil

- **Barra de acción fija al pie:** «Exportar CSV» y «Más…» (AccionesExportar) quedan al alcance
  del pulgar; el foco nunca queda oculto tras el teclado virtual (el botón primario es `sticky`).
- **Filtros en `disclosure`** colapsado con `aria-expanded`; al expandir, el foco cae en «Desde».
- **Objetivos táctiles:** ≥ 48×48 px (WCAG 2.5.5); separación ≥ 8 px entre acciones de riesgo
  (Confirmar/Cancelar, Exportar/Imprimir). Corrige **H-06** (semana 9).
- **Orden de foco móvil:** header → filtros (si abiertos) → tarjetas → paginación → barra de
  acción; `Skip to content` (corrige **H-02**).
- **Estado siempre perceptible:** toast de error/éxito con `role="alert"`, sin color como único
  canal (corrige **H-01**): texto + ícono + borde.
- **Formularios móviles:** `<select>` nativo para Tipo de reporte; fechas con `type="date"` y
  patrón YYYY-MM-DD; autocompletar desactivado en campos no personales; etiquetas siempre
  visibles (WCAG 3.3.2).
- **Bottom sheets** (M-03/M-04) en lugar de modales: legibles y alcanzables con una mano;
  fondo semitransparente con cierre por Escape o tap fuera.

## Comportamiento de red limitada

- Detectar `navigator.onLine` + eventos `online`/`offline`.
- Reintento: 3 intentos con backoff exponencial; al fallar, pantalla M-05 con **filtros
  conservados** y «Reintentar».
- Exportación encolada: en `offline` se registra la intención (formato + filtros + usuario) y
  se ejecuta al reconectarse; no se pierde el trabajo y queda trazable (RNF-12).

## Trazabilidad de reglas

| Regla | Criterio de la semana 9 | RF/RNF |
|---|---|---|
| Skip link y foco | H-02 | RNF-08 |
| No solo color en estados | H-01 | RNF-08 |
| Confirmación de exportación | H-04 | RF-10 |
| Ocultar acciones no permitidas | H-05 | RF-11, RNF-01 |
| Objetivos táctiles ≥ 48 px | H-06 | RNF-08 |
| Orden reproducible y paginación visible | H-03 | RF-03, RF-10 |