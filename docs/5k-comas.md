# Landing 5K Comas

La campaña está cerrada. La página existente con slug `5k-comas` usa automáticamente `page-5k-comas.php` cuando tiene la plantilla predeterminada de WordPress. Muestra un agradecimiento, el aviso de campaña finalizada, contacto por WhatsApp y ubicación. No elimina la página ni modifica el contenido guardado en el editor.

Utiliza el header y footer compartidos mediante `get_header()` y `get_footer()`, con el menú, redes y suscripción del sitio. Los estilos de la campaña se limitan al elemento principal para no alterar estas secciones. La descripción SEO se integra en el generador de metadatos del tema.

`therapyflex_5k_campaign_closed()` controla el cierre tanto en la plantilla como en el procesamiento de registros. Devuelve `true`: no se muestran el formulario, los beneficios, los precios ni la confirmación promocional, incluso al visitar un enlace antiguo con `?registro=ok`. La foto pertenece a los materiales existentes del centro. Los textos históricos de campaña permanecen en la rama inactiva de la plantilla.

## Registros

En el administrador se conserva **Registros 5K Comas**, con los registros privados y sus datos y autorizaciones originales. El cierre no elimina ni modifica estos datos. No se envían correos ni mensajes automáticamente.

El endpoint de registro rechaza nuevos envíos con estado `closed` antes de leer o guardar los datos, incluidos los enviados desde formularios antiguos abiertos en otra pestaña. Redirige a la página de campaña finalizada. Los datos personales no se incluyen en la URL.

El botón **Descargar Excel** aparece en la barra superior del listado para administradores. Exporta todos los registros activos (privados o publicados, de todas las páginas del listado), sin incluir la papelera. Incluye participante, celular, zona, campaña, permiso de promociones, autorización de datos y fechas de registro y autorización. No limita la descarga a los filtros o la búsqueda visibles. El `.xlsx` tiene filtros y la primera fila inmovilizada. Los celulares y los valores introducidos por usuarios se escriben como texto. Se valida un nonce y los temporales se eliminan después de la descarga. Requiere XMLWriter y ZipArchive o Phar, disponibles habitualmente en PHP; no usa servicios externos.

Los botones de WhatsApp ahora abren una consulta sobre la atención y la campaña 5K Comas, sin prometer descuentos ni evaluaciones gratuitas.

## Verificación

Desde la raíz de WordPress:

```powershell
D:/xampp/php/php.exe wp-content/themes/therapyflex/tools/test-event-5k.php
D:/xampp/php/php.exe wp-content/themes/therapyflex/tools/test-event-5k-export.php
$preview = Join-Path $env:TEMP 'therapyflex-5k-preview.html'
D:/xampp/php/php.exe wp-content/themes/therapyflex/tools/test-event-5k.php --preview $preview
node wp-content/themes/therapyflex/tools/test-event-5k-browser.cjs $preview wp-content/themes/therapyflex/docs/previews
```

Las pruebas usan persistencia simulada en memoria; no envían formularios a un servidor. Comprueban el rechazo de nuevos registros, la conservación del archivo administrativo y la descarga Excel. Chrome verifica el agradecimiento, la ausencia de formularios y promociones, los enlaces de WhatsApp y el menú compartido en 1100 y 390 píxeles. La opción adicional `success` en ambos comandos de vista previa prueba un enlace antiguo con `?registro=ok`. Las capturas de cierre quedan en `docs/previews/5k-comas-closed-*.png`.

En esta sesión, WordPress local devolvió **Error establishing a database connection**. Queda pendiente verificar el flujo completo con la base de datos real disponible y confirmar que la página usa la plantilla predeterminada. Excluir `/5k-comas/` de cualquier caché externa/CDN para evitar nonces caducados; la plantilla también envía cabeceras sin caché y define `DONOTCACHEPAGE`.
