# Semana 10 — Escenarios móviles (ASII-27)

Dos escenarios móviles con decisiones de contenido y de error para el flujo
«filtrado y exportación reproducible de un reporte operativo».

## Escenario 1 — Conexión limitada al exportar CSV (Coordinador administrativo)

Contexto: coordinador filtra enero y exporta CSV con señal débil (2 barras).

| Paso | Decisión | Fundamento |
|---|---|---|
| 1. Abre filtros y selecciona desde/hasta/tipo | `disclosure` expandido mantiene el foco en «Desde» | Reduce carga cognitiva; orden de foco claro (reglas de la semana 10) |
| 2. Resultados en tarjetas (12 admisiones) | Las tarjetas muestran solo datos esenciales; se aplica orden `admitted_at`, id (RF-10) | Prioridad al contenido; reproducible |
| 3. Pulsa «Exportar CSV» | Bottom sheet M-03 con confirmación «se exporta lo que se ve» (H-04) | No hay descarga sin confirmar |
| 4. `offline` detectado antes de descargar | La intención **se encola** (formato, filtros, usuario, hora) y se muestra estado percibible (H-01/H-02) | Evita descarga corrupta; conserva los filtros (RNF-03) |
| 5. Se reconecta en 2 min | Bandeja ejecuta la exportación real con los mismos filtros | Trazabilidad guardada: quién/cuándo/formato (RNF-12) |
| 6. Éxito | Toast «CSV descargado tras reconexión» (role=alert) | Feedback honesto del estado de tránsito |

**Error crítico manejado:** si la red nunca vuelve, la intención queda «pendiente» y el botón
muestra «Pendiente de sincronizar»; el usuario no cree que se descargó (evita falsa sensación).
Si el servidor responde 500 durante la sincronización → reintento (3, backoff) y mensaje
explícito sin perder filtros ni la cola.

## Escenario 2 — Rol Médico fuerza exportación PDF en móvil (403 prevenido)

Contexto: médico (solo lectura) prueba a exportar PDF desde el reporte.

| Paso | Decisión | Fundamento |
|---|---|---|
| 1. Médico ve la tabla en tarjetas | **Sin botón de exportación** (solo «Desplazarse arriba») | Prevención de errores (H-05): la acción no es visible |
| 2. Fuerza la ruta de exportación PDF por URL/gesto | Backend responde **403** con texto + ícono + borde (`role="alert"`) | No solo color (H-01); error explícito y recuperable (RNF-08) |
| 3. El mensaje ofrece «¿Por qué puedo? → ayuda» | Enlace a explicación de permisos por rol | Ayuda contextual (Nielsen 10) |
| 4. Toca «Volver al reporte» | Retorna a las tarjetas que conserva; no hay datos perdidos | Control y libertad (Nielsen 3) |
| 5. Auditoría del intento | El 403 queda registrado con usuario/ruta/hora | Trazabilidad (RNF-12); útil para soporte |

**Manejo de contenidos:** en móvil el detalle (CU-08) mantiene lectura (M-02) y no hay edición
(RF-11); ninguna ruta de exportación muta los datos fuente.

## Cobertura de los dos escenarios

| Escenario | Pantallas | RF | RNF | Hallazgos semana 9 corregidos |
|---|---|---|---|---|
| E1 (export CSV offline) | M-01, M-03, M-05 | RF-02, RF-03, RF-06, RF-10 | RNF-03, RNF-07, RNF-08, RNF-12 | H-01, H-02, H-04 |
| E2 (403 PDF forzado) | M-01, M-04 | RF-05, RF-11 | RNF-01, RNF-08, RNF-12 | H-01, H-05 |