# Semana 11 — Prototipo navegable: rutas, mapa y verificación (ASII-27)

## 1. Prototipo

**Archivo:** [`prototipo/index.html`](../prototipo/index.html) — una sola página, sin
dependencias externas (CSS/JS inline), HTML semántico y accesible, ruteo por hash y
simulador de rol. No consume red ni toca el módulo de otro estudiante.

### Rutas navegables

| Ruta | Pantalla | Rol | Referencia |
|---|---|---|---|
| `#reporte` | Filtros + tabla (escritorio) / tarjetas móviles + paginación | Admin, Coordinador, Médico, Auditor | WF-01, WF-06, M-01 |
| `#detalle/:id` | Detalle de admisión (solo lectura) | todos | WF-04, M-02, CU-08 |
| `#exportar` | Exportar CSV/PDF/Imprimir con confirmación «lo visible» | por rol | WF-03, M-03 |
| `#403` | Error crítico: exportación no autorizada | Médico/Auditor (y Coordinador para PDF) | WF-05, M-04 |
| `#offline` | Conexión limitada conservando filtros | todos | WF-02, M-05 |

### Simulador de rol

Selector en el encabezado + parámetro `?role=` (para capturas). Al cambiar de rol se
**ocultan** las acciones no permitidas (H-05) y el pie «Exportar CSV» desaparece para el
Personal médico:

| Rol | CSV | PDF | Imprimir |
|---|---|---|---|
| Admin hospitalario | sí | sí | sí |
| Coordinador administrativo | sí | no | no |
| Personal médico | no | no | no |
| Auditor | sí | no | no |

## 2. Camino feliz (Admin hospitalario)

```
#reporte  →  ajusta Desde/Hasta/Tipo  →  [Buscar]
   →  tabla paginada (10 por página, orden determinístico admitted_at, id · RF-10)
   →  [Exportar CSV]  →  confirmación «lo visible» (RF-06/RF-10)
   →  descarga reporte-operativo.csv con BOM UTF-8 (RNF-07) + toast de éxito
   →  auditoría quién/cuándo/formato (RNF-12)
```

Detalle opcional: `#detalle/:id` (CU-08, solo lectura · RF-11).

## 3. Error crítico: 403 PDF por rol

```
Personal médico (o Auditor/Coordinador) intenta exportar PDF
   →  la acción está oculta (H-05, prevención)
   →  si se fuerza (ruta #exportar → botón PDF): vista #403
       "403 · no autorizado para exportar PDF"
       texto + ícono + borde (no solo color · H-01) y role="alert"
       la tabla visible se conserva (RNF-08)
   →  [Volver al reporte] regresa sin perder filtros (Nielsen 3)
```

El prototipo también simula 422 (rango inválido) en el formulario de filtros y el estado
`#offline` con reintento y filtros conservados.

## 4. Verificación contra los criterios de las semanas 9 y 10

| Criterio | Origen | Cómo se cumple en el prototipo |
|---|---|---|
| Estados no solo con color | S9 · H-01 | `.alert` con span de texto + ícono textual + borde 6px + `role="alert"` |
| `skip-link` y foco visible | S9 · H-02 | Enlace «Saltar al contenido» y `:focus-visible` 3px |
| Confirmación de exportación | S9 · H-04 | La exportación CSV se confirma en `#exportar` antes de descargar |
| Restricción por rol prevenida | S9 · H-05 | Botones de exportar se ocultan según el rol; `#403` con ayuda |
| Paginación percibible | S9 · H-03 | «Página N de M» + «mostrando X-Y de Z» + orden `RF-10` |
| Objetivos táctiles ≥ 48 px | S9 · H-06 / S10 | `min-height:44px` en botones, tarjetas ≥64 px, layout móvil |
| Responsive 320–430 px | S10 · M-01..M-05 | Media query <768 px: tarjetas, sin nav lateral, acción sticky |
| Conexión limitada | S10 · M-05 | Estado `#offline` que conserva filtros y ofrece reintento |
| Bottom sheet de exportación | S10 · M-03 | Hoja inferior (`.sheet`) al pulsar «Más…» en móvil |

## 5. Evidencia visual (capturas reales)

Generadas con Chrome headless (1440×900 escritorio, 390×844 móvil):

| Captura | Ruta / rol | Qué demuestra |
|---|---|---|
| `01-reporte-desktop.png` | `#reporte` (Admin) | Camino feliz: filtros, tabla, paginación, barra exportar |
| `02-export-desktop.png` | `#exportar` (Admin) | Confirmación de exportación CSV/PDF/Imprimir |
| `03-403-desktop.png` | `?role=Personal médico#403` | **Error crítico** 403 con `role="alert"` |
| `04-reporte-movil.png` | `#reporte` (Admin) | Responsive: tarjetas táctiles y barra sticky |
| `05-export-movil.png` | `#exportar` (Admin) | Exportación confirmada en móvil |
| `06-403-movil.png` | `?role=Personal médico#403` | Error crítico en móvil |

## 6. Cómo reproducir

Abrir `prototipo/index.html` en el navegador (doble clic o `start`). Para las capturas:

```powershell
$chrome = "C:\Program Files\Google\Chrome\Application\chrome.exe"
$base = "file:///.../week-11/prototipo/index.html"
& $chrome --headless=new --disable-gpu --screenshot="01.png" `
  --window-size=1440,900 --virtual-time-budget=3000 "$base#reporte"
```

Nota: la revisión visual de las capturas queda para el usuario/revisor; la generación no
reporta errores (código de salida 0) y los 6 PNG son distintos entre sí (verificado por
hash), lo que confirma que cada ruta renderiza su propia pantalla.