# Remediaciones de PageSpeed — 3 de diciembre de 2026

Estado: implementadas en el tema local. Este documento no acredita publicación en therapyflex.pe ni una puntuación posterior.

Informe base: https://pagespeed.web.dev/analysis/https-therapyflex-pe/69tjws1rtqhouwhx088wkt?form_factor=mobile

Medición del 3 de diciembre, 19:35 America/Lima: móvil 68, FCP 1,7 s, LCP 8,6 s, TBT 300 ms, CLS 0,007, Speed Index 1,7 s. Escritorio 97, FCP 0,5 s, LCP 1,3 s, TBT 40 ms, CLS 0,014, Speed Index 0,8 s. No hay datos de usuarios reales en el informe.

## Cambios implementados

1. Fondo principal y fondo del CTA convertidos a WebP. La precarga del hero apunta a las mismas imágenes que el CSS y conserva la separación móvil/escritorio.
2. Imágenes de tarjetas de servicios, en portada y listado, con variantes WebP de hasta 480 y 960 px. Se conserva la proporción original, el recorte visual existente, dimensiones explícitas y tamaños adaptables. Se solicita carga diferida y prioridad baja para estas tarjetas, situadas después del hero.
3. Variantes persistentes en `wp-content/uploads/therapyflex-cards/`, identificadas por ID, huella del contenido original y versión. Se generan una sola vez con el editor de WordPress, se guardan primero en un archivo temporal y se publican al completarse. Un cambio de fotografía produce nuevas URLs. Los originales no se modifican.
4. Si el editor WebP o la escritura no están disponibles, se utiliza la imagen de WordPress. Las variantes existentes se pueden servir aunque el editor no esté disponible.
5. Menú móvil sin dependencia de jQuery. Apertura, cierre, Escape, submenús y estados ARIA conservados. Eliminada la carga global de jQuery antiguo, Migrate, jQuery UI, Popper, Bootstrap JS, Owl, Stellar, Countdown, Magnific Popup, AnimateNumber y Waypoints. Los widgets opcionales cargan sus bibliotecas al existir su marcado. La galería propia continúa usando `main-header.js`.
6. Eliminadas precargas globales de CSS de widgets ausentes. Bootstrap CSS sigue presente porque lo utiliza la estructura de las páginas.
7. Fuente de iconos usada por el tema reducida a 19 puntos Unicode: 2.664 bytes. Se conserva la fuente completa para iconos fuera del subconjunto. CSS de iconos y JavaScript principal con versión de archivo para invalidar cachés.
8. Encabezado de contacto de portada corregido de H5 a H2, conservando su estilo visual.

## Tamaños medidos en archivos

| Fondo | JPEG original | WebP |
| --- | ---: | ---: |
| Hero móvil | 38.237 bytes | 24.242 bytes |
| Hero escritorio | 154.678 bytes | 116.060 bytes |
| CTA | 149.023 bytes | 114.282 bytes |

Prueba con los originales locales y el editor GD real de WordPress, calidad WebP 78:

| Imagen | WebP 480 px | WebP 960 px |
| --- | ---: | ---: |
| Rehabilitación | 10.744 bytes | 23.984 bytes |
| Deportiva | 11.532 bytes | 26.734 bytes |
| Geriátrica | 17.106 bytes | 37.500 bytes |
| Pediátrica | 13.574 bytes | 32.416 bytes |
| Descarga muscular | 17.422 bytes | 41.528 bytes |

Estas reducciones de archivos no equivalen a una mejora de puntuación ya medida. El navegador elige la variante según ancho y densidad de pantalla.

## Validación realizada

- Sintaxis PHP de los seis archivos PHP de ejecución afectados y sintaxis JavaScript correctas; `git diff --check` sin errores de espacios.
- Integración del generador con el editor GD real de WordPress: formatos y dimensiones de diez variantes, reutilización de caché y caso sin imagen adjunta.
- Navegador local: portada, listado de servicios, apertura/cierre del menú a 390 px, apertura y avance de galería. Sin errores de JavaScript detectados en las páginas revisadas.
- El PHP del servidor web local no dispone de editor WebP; en ese entorno se verificó la alternativa de imágenes originales. La generación se probó con GD habilitado para el proceso CLI, sin modificar php.ini. En producción se habían comprobado GD e Imagick habilitados, pero la generación deberá verificarse tras desplegar.
- No se enviaron formularios ni se midieron conversiones de prueba.

## Despliegue

Paquete: `despliegues/therapyflex-rendimiento-2026-12-03.zip`, relativo a la raíz del proyecto. Contiene solo los 13 archivos de ejecución siguientes, con rutas desde `wp-content/themes/therapyflex/`:

```text
functions.php
header.php
footer.php
front-page.php
page-servicios.php
inc/performance.php
assets/css/style.css
assets/js/main.js
assets/fonts/icomoon/style.css
assets/fonts/icomoon/fonts/icomoon-theme.woff
assets/images/hero_bg_3-mobile.webp
assets/images/hero_bg_3.webp
assets/images/hero_bg_2.webp
```

No es un ZIP de tema completo para instalar en Apariencia. Su estructura está preparada para extraer sobre la raíz WordPress mediante el administrador de archivos, o copiar los archivos conservando sus rutas. Antes de reemplazar, guardar los archivos equivalentes de producción. Mantener el resto del tema, incluida la dependencia existente `inc/service-editorial.php`. No subir el núcleo local ni `wp-config.php`, herramientas, documentos o `.git`.

Después de copiar: vaciar LiteSpeed, visitar portada y servicios para generar y calentar variantes, verificar respuestas WebP y la carpeta `uploads/therapyflex-cards`, volver a vaciar la caché de página si la primera respuesta utilizó imágenes de respaldo y comprobar la portada como visitante. La primera visita puede tardar más mientras se generan las variantes.

Revisar menú, galería, iconos, reseñas, formularios y servicios en móvil y escritorio. Repetir tres mediciones móviles en la misma URL y condiciones y comparar su mediana con la base. Objetivo LCP ≤2,5 s y TBT <200 ms, conservando CLS ≤0,1. No se garantiza una puntuación determinada.

Para revertir, restaurar los 8 archivos existentes modificados desde el respaldo previo. Los nuevos WebP, fuente y helper pueden quedar sin uso; los archivos derivados no reemplazan los originales.

## Pendientes del plan

- Auditar GTM y Site Kit para confirmar redundancias y preservar visitas y conversiones. No se retiraron etiquetas Google, Meta Pixel ni Google Sign-In basándose solo en la apariencia de sus URLs.
- CSS crítico, fuentes Rubik y posible carga diferida del widget Trustindex requieren una intervención y validación específicas. No se activó retraso global de JavaScript ni eliminación automática de CSS.
- La caché pública HTML de 12 horas permanece configurada en producción. No se cambió el TTL de recursos estáticos de terceros ni el de archivos propios mediante este paquete.
- El desglose LCP visible del informe no suma los 8,6 s de la métrica principal. Contrastar en una medición posterior antes de atribuir todo el retraso a una sola causa.
