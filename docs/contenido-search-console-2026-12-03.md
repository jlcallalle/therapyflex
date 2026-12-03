# Contenido local basado en Search Console — 3 de diciembre de 2026

## Alcance y evidencia

Fuente: exportación Excel de Search Console suministrada por el usuario, del 2 de septiembre al 1 de diciembre de 2026. Son 159 clics y 7.046 impresiones del sitio. La tabla de consultas solo identifica 22 clics; no permite atribuir el resto ni inferir conversiones.

Prioridades editoriales:

- Portada: 138 clics. Consultas de intención local: fisioterapia comas (165 impresiones/3 clics), centro de rehabilitación comas (69/0), fisioterapia en comas (39/0).
- Terapia física y rehabilitación: 321 impresiones/4 clics.
- Fisioterapia deportiva: 184 impresiones/0 clics.
- Descarga muscular: 150 impresiones/2 clics.

Las cifras por página y por sitio tienen distinta agregación: no sumar sus impresiones ni calcular cuotas como si fueran usuarios únicos. No se atribuye el rendimiento a los cambios de contenido.

## Cambios aplicados en el tema

- Portada: presentación más concreta, descripción SEO enfocada en fisioterapia local, enlace destacado a deportiva y resúmenes específicos para las tres páginas prioritarias. El cierre invita a solicitar evaluación sin asegurar gratuidad o una vida sin dolor.
- Servicios: H1 local, explicación para elegir atención, resúmenes por servicio y cierre de consulta sin una promoción de aniversario cuya vigencia no se comprobó.
- Rehabilitación y deportiva: H1 local, encabezado introductorio distinto del H1, párrafo de orientación, tres pasos, preguntas útiles, enlaces relacionados y consulta de evaluación.
- Descarga muscular: cambia la pregunta sin respuesta de duración por una explicación de cómo obtener precio y condiciones. Se explica la elección entre servicios sin afirmar cuál necesita un paciente.
- Formulario: textos de solicitud y confirmación de disponibilidad coherentes con su funcionamiento real.

## Dónde editar

- `front-page.php`: texto visible de portada.
- `inc/service-editorial.php`: párrafos de presentación, H1, descripciones y resúmenes de los tres servicios. Los resúmenes sustituyen los extractos solo en las tarjetas de portada y Servicios para estos tres slugs.
- `template-parts/servicio-orientacion.php`: contenido adicional de deportiva y rehabilitación.
- `template-parts/descarga-muscular-informacion.php`: información práctica de descarga muscular.
- `functions.php`: descripción de portada y selección de descripciones por servicio. Si hay un plugin SEO que controla metadatos, comprobar sus campos en WordPress antes de publicar.
- `assets/css/style.css`: estilos acotados de los nuevos bloques.

El cuerpo original de cada página sigue saliendo mediante `the_content()`: no se oculta ni sobrescribe el contenido del editor. Las mejoras adicionales se administran desde el tema; no se han escrito en la base de datos.

## Verificación y publicación

La instancia local no respondía y no se encontró un proceso MySQL activo. No se inició el servidor, no se modificó la base de datos ni se publicó en producción. Los textos adicionales deben comprobarse con el contenido actual del editor al activar el entorno, para evitar repeticiones.

Pendiente de información del centro: precio, duración, contenido concreto de la sesión y si la evaluación se cobra aparte. Hasta confirmarlo se mantiene una consulta de tarifa, sin publicar cifras ni prometer gratuidad. Se conserva el resto de información existente del sitio sin certificar credenciales ni horarios.

Referencia general para las menciones de fisioterapia y evaluación: https://www.nhs.uk/tests-and-treatments/physiotherapy/ (consultada el 3 de diciembre de 2026). No se incorporaron plazos de recuperación, garantías clínicas ni autoría/revisión médica no confirmada.

Después de publicar: registrar la fecha real y comparar períodos de 28 días por página, consulta y dispositivo. Medir contactos de WhatsApp y formularios en una herramienta de analítica antes de hablar de pacientes captados. Este cambio no configura eventos ni acredita conversiones.
