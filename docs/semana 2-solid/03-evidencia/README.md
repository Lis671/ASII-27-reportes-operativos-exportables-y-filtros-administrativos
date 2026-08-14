# Evidencia de ejecución — Semana 2 (OCP)

## 1. Ubicación real dentro del proyecto Laravel 12

Estos archivos son las fuentes de diseño entregadas para la actividad.
Para ejecutarlos dentro del proyecto Laravel real del módulo, cada
archivo se copia a su ruta estándar dentro de `app/`:

| Archivo en este entregable | Ruta destino en el proyecto Laravel |
|---|---|
| `02-diseno-despues/Contracts/*.php` | `app/Contracts/` |
| `02-diseno-despues/Filters/*.php` | `app/Filters/` |
| `02-diseno-despues/Exporters/*.php` | `app/Exporters/` |
| `02-diseno-despues/Services/ReporteOperativoService.php` | `app/Services/` |
| `02-diseno-despues/Providers/ReporteOperativoServiceProvider.php` | `app/Providers/` |
| `02-diseno-despues/Http/Controllers/ReporteOperativoController.php` | `app/Http/Controllers/` |
| `03-evidencia/tests/ReporteOperativoOcpTest.php` | `tests/Unit/` |

Registrar el provider en `bootstrap/providers.php` (Laravel 12):

```php
return [
    App\Providers\AppServiceProvider::class,
    App\Providers\ReporteOperativoServiceProvider::class,
];
```

## 2. Comandos para generar evidencia de ejecución

```bash
# Dependencias del proyecto Laravel 12
composer install

# Ejecutar únicamente las pruebas de esta actividad
php artisan test --filter=ReporteOperativoOcpTest

# Ejecutar toda la suite (opcional, evidencia adicional)
php artisan test
```

Resultado esperado (4 pruebas, 0 fallos):

```
PASS  Tests\Unit\ReporteOperativoOcpTest
✓ aplica solo el filtro cuya clave coincide
✓ resuelve el exportador registrado para el formato solicitado
✓ lanza excepcion controlada si el formato no esta registrado
✓ los mismos criterios sobre los mismos datos producen el mismo resultado exportado

Tests:  4 passed
```

Adjuntar en el repositorio una captura de esta salida real (carpeta
`03-evidencia/capturas/`) al ejecutar los comandos en el entorno
local con Laravel 12 instalado.

## 3. Evidencia Git requerida

```bash
git log --oneline
git log -p -- "docs/semana 2-solid"
git show --stat <hash-del-commit-evaluado>
```

Registrar en la portada del documento final la URL del repositorio,
la rama (`main`) y el hash o etiqueta del commit evaluado, tal como
se hizo en la Semana 1.

## 4. Nota sobre el entorno de preparación de este entregable

Este conjunto de archivos fue preparado y validado sintácticamente
por el estudiante fuera de un entorno con PHP/Composer disponible
en línea; por eso la ejecución real de `php artisan test` y la
captura de sus resultados debe realizarse en el entorno local de
desarrollo del proyecto Laravel 12 antes de la entrega final, y su
captura debe incorporarse a este repositorio como evidencia.
