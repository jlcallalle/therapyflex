# Landing 5K Comas

La página existente con slug `5k-comas` usa automáticamente `page-5k-comas.php` cuando tiene la plantilla predeterminada de WordPress. Conserva el contenido que se haya escrito en el editor, entre los beneficios y el formulario. No crea ni publica una nueva página.

Utiliza el header y footer compartidos mediante `get_header()` y `get_footer()`, con el menú, redes y suscripción del sitio. Los estilos de la campaña se limitan al elemento principal para no alterar estas secciones. La descripción SEO se integra en el generador de metadatos del tema.

El diseño sigue la referencia entregada: aniversario de 65 años, evaluación gratuita y 20% en la primera sesión. El formulario permite registrarse como vecino o asistente al evento, o como participante de la carrera 5K. No se inventan fechas de vigencia ni se confirma una cita al registrar la solicitud. La foto pertenece a los materiales existentes del centro.

## Registros

En el administrador aparece **Registros 5K Comas**. Cada envío se guarda como registro privado, accesible a administradores, con nombre, celular normalizado, tipo de participante, zona opcional, fecha y evidencia de consentimiento. El permiso de promociones es independiente y está desmarcado inicialmente. No se envían correos ni mensajes automáticamente.

El formulario comprueba los datos en el servidor, valida el nonce, utiliza un campo trampa y limita los reenvíos del mismo celular durante un minuto. Los mensajes de resultado no incluyen datos personales en la URL. El endpoint recibe POST mediante `admin-post.php`. No se recogen datos médicos.

Después del registro exitoso, una tarjeta reemplaza el formulario y muestra «¡Felicidades!», la evaluación gratuita, el precio regular de S/ 50.00 y el precio con beneficio de S/ 40.00, según la referencia proporcionada. El botón abre WhatsApp con un mensaje para coordinar la cita. Los errores conservan el formulario visible.

## Verificación

Desde la raíz de WordPress:

```powershell
D:/xampp/php/php.exe wp-content/themes/therapyflex/tools/test-event-5k.php
$preview = Join-Path $env:TEMP 'therapyflex-5k-preview.html'
D:/xampp/php/php.exe wp-content/themes/therapyflex/tools/test-event-5k.php --preview $preview
node wp-content/themes/therapyflex/tools/test-event-5k-browser.cjs $preview wp-content/themes/therapyflex/docs/previews
```

Las pruebas usan sanitización real de WordPress y persistencia simulada en memoria; no envían formularios a un servidor. Chrome comprueba el diseño en 1100 y 390 píxeles, las imágenes, la validación nativa, los consentimientos y las dos opciones de participante. Las capturas quedan en `docs/previews/`.

En esta sesión, WordPress local devolvió **Error establishing a database connection**. Queda pendiente verificar el flujo completo con la base de datos real disponible y confirmar que la página usa la plantilla predeterminada. Excluir `/5k-comas/` de cualquier caché externa/CDN para evitar nonces caducados; la plantilla también envía cabeceras sin caché y define `DONOTCACHEPAGE`.
