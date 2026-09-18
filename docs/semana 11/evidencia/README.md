# Evidencia — Semana 11 (ASII-27)

Prototipo navegable desktop/móvil + capturas reales.

## Artefactos

- `prototipo/index.html` — prototipo de una sola página (CSS/JS inline), ruteo por hash,
  simulador de roles e interacciones (filtrar, exportar CSV real con BOM, 403 PDF por rol,
  422 rango inválido, estado offline).
- `prototipo/capturas/*.png` — 6 capturas reales (3 escritorio 1440×900, 3 móvil 390×844).

## Verificaciones realizadas

1. **Ruteo correcto:** `chrome --dump-dom` confirma que `#exportar` deja `view-exportar`
   con la clase `active` y `view-reporte` inactiva.
2. **Capturas distintas:** las 6 imágenes tienen hash MD5 diferente, lo que demuestra que
   cada ruta/rol renderiza una pantalla propia (los móviles `#reporte` y `#exportar` dejan
   de ser idénticos tras corregir el ruteo).
3. **Sin errores de captura:** Chrome headless devuelve código de salida 0 en las 6.

## Comando de captura (reproducible)

```powershell
$chrome = "C:\Program Files\Google\Chrome\Application\chrome.exe"
$base = "file:///C:/.../shi-asii-27-semana-11/docs/asii-27/week-11/prototipo/index.html"
$med  = "Personal%20m%C3%A9dico"
$shots = @(
  @{ n="01-reporte-desktop.png"; w=1440; h=900; u="$base#reporte" },
  @{ n="02-export-desktop.png";  w=1440; h=900; u="$base#exportar" },
  @{ n="03-403-desktop.png";     w=1440; h=900; u="$base`?role=$med#403" },
  @{ n="04-reporte-movil.png";   w=390;  h=844; u="$base#reporte" },
  @{ n="05-export-movil.png";    w=390;  h=844; u="$base#exportar" },
  @{ n="06-403-movil.png";       w=390;  h=844; u="$base`?role=$med#403" }
)
foreach ($s in $shots) {
  & $chrome --headless=new --disable-gpu --screenshot="...\$($s.n)" `
    --window-size="$($s.w),$($s.h)" --virtual-time-budget=3000 $s.u
}
```

> Nota: el modelo no puede inspeccionar imágenes; la validación fue por hash distinto y
> código de salida 0. La revisión visual de las capturas queda para el usuario/revisor.