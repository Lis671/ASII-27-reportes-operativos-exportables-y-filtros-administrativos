# Semana 9 — Hallazgos y backlog priorizado (ASII-27)

Evidencia de al menos 6 hallazgos sobre el diseño UX de la semana 8, con corrección propuesta
y criterio verificable. Severidad: **P1** = bloqueante de accesibilidad/seguridad,
**P2** = mejora importante, **P3** = mejora menor.

## H-01 — El permiso negado (403) se comunica principalmente con color (WCAG 1.4.1) — P1

- **Evidencia:** WF-05 muestra el estado «403 · No autorizado» con fondo/ícono de color y no
  define `role="alert"` ni un título de texto inequívoco. Un evaluador con deuteranopía no
  distingue el 403 del vacío (WF-02) si solo cambia el color.
- **Elemento aplicable:** estado de error del módulo (`RNF-08`), rutas de `VistaReporteOperativo`.
- **Riesgo:** usuario por teclado/sin visión de color no percibe que su rol no puede exportar
  PDF/imprimir → fricción y consultas de soporte.
- **Corrección:** todo error crítico con mensaje de texto + ícono fijo + borde 3px y
  `role="alert"`; nunca solo color.
- **Criterio verificable:** auditoría con axe → criterio 1.4.1 sin violaciones en WF-02/WF-05;
  prueba manual con extensión de deuteranopía: los estados se distinguen por texto.

## H-02 — Sin `skip-link` ni orden de foco explícito (WCAG 2.1.1/2.4.7) — P2

- **Evidencia:** WF-01/WF-03 no definen «Saltar al contenido»; la tabulación sugiere el orden
  lineal del DOM y el foco no es visible 2:1 en botones Exportar/Imprimir.
- **Elemento aplicable:** layout del módulo y diálogo de exportación (WF-03).
- **Corrección:** enlace `Skip to content`; foco inicial del diálogo en «Cancelar» y primer
  error con `autofocus`; indicador de foco visible 2:1.
- **Criterio verificable:** recorrido 100 % por teclado (Tab/Enter/Escape) desde el login hasta
  exportar CSV sin usar el ratón; inspección visual del foco con ratio 2:1.

## H-03 — Paginación sin total percibible en la tabla (Nielsen 7 / RF-03) — P3

- **Evidencia:** WF-06 muestra «mostrando 1-10 de 12» pero sin página actual destacada ni
  salto rápido; el contrato de la semana 5 ya devuelve los totales, la UI no los jerarquiza.
- **Corrección:** paginador con «Página N de M», total por página y vínculos de salto; mantener
  orden determinístico (`RF-10`).
- **Criterio verificable:** con 35 filas → paginador «1-4» visible, «2» destacado y salto a la
  última con un clic/tecla.

## H-04 — La exportación CSV no confirma el formato antes de descargar (Nielsen 5/6) — P2

- **Evidencia:** WF-03 descarga CSV al instante al pulsar el botón; si el usuario cambió de idea
  no hay vuelta atrás sencilla y no se recuerda el último formato elegido.
- **Corrección:** diálogo de confirmación «Se exportará CSV con lo visible (RF-10)» con
  [Exportar][Cancelar]; memoria del último formato por rol (contexto autenticado).
- **Criterio verificable:** en el 100 % de casos el archivo descargado coincide con la tabla
  visible; sin confirmación, no hay descarga.

## H-05 — Restricción por rol descubierta tarde (403) en vez de prevenida (Nielsen 5) — P2

- **Evidencia:** WF-05 oculta PDF/Imprimir para Coordinador/Médico/Auditor, pero si se fuerza la
  URL el usuario recibe el 403 después del intento (error tardío).
- **Corrección:** además de ocultar, deshabilitar con `title` explicativo y `aria-disabled`
  cuando aplique, y ofrecer «¿Por qué no puedo exportar PDF?» en el mensaje 403 (`RNF-08`).
- **Criterio verificable:** con rol Médico, el diálogo de exportación no muestra PDF (oculto) y
  un intento por URL responde 403 con texto de ayuda; test de caja negra de permisos.

## H-06 — Objetivos de acción secundaria sin tamaño mínimo táctil (WCAG 2.5.5) — P3

- **Evidencia:** acciones secundarias de la tabla (salto de página, FilaDetalle) no garantizan
  ≥ 24×24 px (diseño desktop); en el objetivo móvil de la semana 10 se exige 48 px pero el
  diseño de semana 8 no lo fija.
- **Corrección:** definir objetivos mínimos 24 px en escritorio y 48 px en móvil, con separación
  ≥ 8 px entre acciones de riesgo (Exportar/Imprimir).
- **Criterio verificable:** inspección con DevTools: área pulsable ≥ 24×24 px (desktop) y
  48×48 px (móvil) en todas las filas y botones.

## Backlog priorizado

| # | Hallazgo | Prioridad | Corrección propuesta | Criterio verificable |
|---|---|---|---|---|
| 1 | H-01 (color como único canal) | **P1** | Texto + ícono + borde + `role="alert"` en vacío/error/403 | axe 1.4.1 sin violaciones; distinción sin color |
| 2 | H-02 (foco/skip-link) | **P2** | `Skip to content`, foco inicial en Cancelar, foco visible 2:1 | Recorrido 100 % teclado; ratio 2:1 |
| 3 | H-04 (exportación sin confirmar) | **P2** | Confirmación del formato + memoria del último | Archivo = tabla visible; no hay descarga sin confirmar |
| 4 | H-05 (403 tardío) | **P2** | Ocultar + `aria-disabled` + ayuda en el mensaje | Rol Médico sin PDF; 403 con texto de ayuda |
| 5 | H-03 (paginación percibible) | **P3** | Paginador «N de M» + salto último | 35 filas → paginador 1-4 con salto |
| 6 | H-06 (objetivos táctiles) | **P3** | Mínimos 24 px (desk) / 48 px (móvil) | DevTools: área pulsable verificada |

**Plan de seguimiento:** P1 y P2 se aplican en el prototipo de la semana 11 (H-01, H-02, H-04,
H-05); P3 (H-03, H-06) quedan como mejoras del backlog para la integración real
(semanas 13-15). Cada corrección se cierra verificando su criterio y se documenta en la
semana 11.