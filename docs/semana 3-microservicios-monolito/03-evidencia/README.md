# Evidencia de ejecución — Semana 3 (Micro-monolito en capas)

Este proyecto es PHP 8.2+ vanilla puro: no requiere Composer ni
ninguna extensión más allá de `pdo_sqlite` (incluida por defecto en
la mayoría de instalaciones de PHP). No requiere conexión a
internet para ejecutarse.

## 1. Requisitos previos

```bash
php -v          # debe reportar PHP 8.2 o superior
php -m | grep pdo_sqlite   # debe listar pdo_sqlite
```

## 2. Preparar el entorno

Desde `docs/semana 3-microservicios-monolito/micro-his/`:

```bash
cp .env.example .env
php scripts/inicializar_bd.php
```

Salida esperada:

```
Base de datos inicializada con 6 solicitudes ficticias.
DSN: sqlite:storage/bd/microhis.sqlite
```

## 3. Ejecutar las pruebas automatizadas

```bash
php tests/ejecutar_pruebas.php
```

Salida esperada (7 pruebas, 0 fallidas):

```
  [OK] MicroHIS\Tests\Application\FiltrarYExportarReporteOperativoTest::prueba_camino_feliz_filtra_y_exporta
  [OK] MicroHIS\Tests\Application\FiltrarYExportarReporteOperativoTest::prueba_los_mismos_criterios_producen_el_mismo_resultado
  [OK] MicroHIS\Tests\Application\FiltrarYExportarReporteOperativoTest::prueba_error_de_persistencia_se_propaga_sin_detalle_de_driver
  [OK] MicroHIS\Tests\Domain\CriteriosFiltroTest::prueba_acepta_rango_de_fecha_coherente
  [OK] MicroHIS\Tests\Domain\CriteriosFiltroTest::prueba_rechaza_rango_de_fecha_invertido
  [OK] MicroHIS\Tests\Domain\CriteriosFiltroTest::prueba_acepta_formato_soportado
  [OK] MicroHIS\Tests\Domain\CriteriosFiltroTest::prueba_rechaza_formato_no_soportado

Resumen: 7/7 pruebas pasaron.
```

> Nota: el conteo real depende de los métodos `prueba_*` presentes en
> el momento de ejecutar; verificar que el resumen final indique
> "0 fallidas" y adjuntar la captura real de esta salida como
> evidencia en `03-evidencia/capturas/`.

## 4. Ejecutar el caso de uso por CLI (Presentation)

```bash
php bin/exportar_reporte.php --formato=csv --departamento=Compras
php bin/exportar_reporte.php --formato=txt --fecha_inicio=2026-01-01 --fecha_fin=2026-01-31
php bin/exportar_reporte.php --formato=xml   # debe fallar con error de dominio controlado
```

El tercer comando debe terminar con código de salida distinto de 0 y
el mensaje `Error: Formato de exportación no soportado: 'xml'. ...`,
sin interrumpir el proceso de forma no controlada.

## 5. Ejecutar el caso de uso por HTTP (Presentation)

```bash
php -S localhost:8080 -t public
# en otra terminal:
curl "http://localhost:8080/index.php?formato=csv&estado=aprobado"
```

## 6. Verificar el archivo exportado

```bash
ls -la storage/reportes/
cat storage/reportes/reporte_*.csv
```

## 7. Evidencia Git requerida

```bash
git log --oneline
git log -p -- "docs/semana 3-microservicios-monolito"
git show --stat <hash-del-commit-evaluado>
```

Registrar en la portada del documento final la URL del repositorio,
la rama (`main`) y el hash o etiqueta del commit evaluado.

## 8. Nota sobre el entorno de preparación de este entregable

Este proyecto fue preparado y revisado sintácticamente por la
estudiante fuera de un entorno con PHP disponible en línea (sin
acceso a internet en el entorno de preparación). La ejecución real
de `php scripts/inicializar_bd.php`, `php tests/ejecutar_pruebas.php`
y los comandos de `bin/exportar_reporte.php` debe realizarse en el
entorno local con PHP 8.2+ instalado, y las capturas de esas
ejecuciones deben incorporarse a este repositorio como evidencia
antes de la entrega final.
