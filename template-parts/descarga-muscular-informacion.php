<?php
/** Información de atención para la página de descarga muscular. */
defined('ABSPATH') || exit;

$consulta_descarga_url = 'https://wa.me/51920830776?' . http_build_query(array(
    'text' => 'Hola, vengo de la página de descarga muscular de Therapy Flex. Deseo consultar el precio, la duración, qué incluye la sesión y la disponibilidad en Comas.',
));
?>
<section class="descarga-info" aria-labelledby="descarga-atencion-titulo">
  <header class="descarga-info__heading">
      <span class="descarga-info__eyebrow">PLANIFICA TU VISITA</span>
      <h2 id="descarga-atencion-titulo">Coordina tu descarga muscular en El Álamo</h2>
      <p>Antes de reservar, confirma qué incluye la atención y las condiciones de tu sesión. Si no sabes qué servicio solicitar, pide orientación para coordinar una evaluación.</p>
  </header>
  <div class="descarga-info__grid">
    <aside class="descarga-consulta" aria-labelledby="descarga-precio-titulo">
      <span class="descarga-consulta__icon icon-whatsapp" aria-hidden="true"></span>
      <span class="descarga-info__eyebrow">HABLEMOS DE TU ATENCIÓN</span>
      <h3 id="descarga-precio-titulo">Precio de la descarga muscular</h3>
      <p>Consulta la tarifa vigente y los detalles de tu sesión directamente con nuestro equipo.</p>
      <ul class="descarga-consulta__list">
        <li><span class="icon-check" aria-hidden="true"></span> Qué incluye la sesión</li>
        <li><span class="icon-check" aria-hidden="true"></span> Duración y opciones de pago</li>
        <li><span class="icon-check" aria-hidden="true"></span> Disponibilidad para tu visita</li>
      </ul>
      <a class="descarga-consulta__cta" href="<?php echo esc_url($consulta_descarga_url); ?>">Consultar por WhatsApp <span class="icon-arrow-right" aria-hidden="true"></span></a>
      <p class="descarga-consulta__note">Confirma el precio y lo que incluye antes de reservar.</p>
      <div class="descarga-consulta__location">
        <span class="icon-map-marker" aria-hidden="true"></span>
        <div><strong>El Álamo, Comas</strong><span>Mz. E2 Lt. 26 · Calle 24 · Segundo piso</span><a href="<?php echo esc_url(home_url('/contacto/')); ?>">Ver cómo llegar</a></div>
      </div>
    </aside>
    <div class="descarga-faq" aria-labelledby="descarga-faq-titulo">
      <span class="descarga-info__eyebrow">RESUELVE TUS DUDAS</span>
      <h3 id="descarga-faq-titulo">Preguntas antes de tu visita</h3>
      <p class="descarga-faq__intro">La información que necesitas para coordinar tu atención.</p>
      <details open>
        <summary>¿Cómo consulto el precio y la duración?</summary>
        <p>El botón de WhatsApp abre una consulta al 920 830 776 para solicitar la tarifa vigente, la duración y lo que incluye la sesión. Confirma también si la evaluación se cobra por separado antes de reservar.</p>
      </details>
      <details>
        <summary>¿Cómo elijo entre descarga muscular y fisioterapia deportiva?</summary>
        <p>Son servicios distintos en Therapy Flex. Si no sabes cuál corresponde a tu consulta, solicita una evaluación. Puedes conocer primero la <a href="<?php echo esc_url(home_url('/servicios/fisioterapia-deportiva/')); ?>">atención de fisioterapia deportiva</a> y plantear tu duda al equipo.</p>
      </details>
      <details>
        <summary>¿Dónde atiende Therapy Flex?</summary>
        <p>Estamos en Urb. El Álamo, Mz. E2 Lt. 26, Calle 24, segundo piso, Comas. Si vienes de otra zona de Lima Norte, <a href="<?php echo esc_url(home_url('/contacto/')); ?>">consulta la ubicación y cómo llegar</a> antes de tu visita.</p>
      </details>
      <details>
        <summary>¿El envío del formulario confirma mi cita?</summary>
        <p>El formulario envía una solicitud de atención. El equipo se comunicará contigo para confirmar la disponibilidad y los detalles de tu cita.</p>
      </details>
    </div>
  </div>
  <nav class="descarga-info__related" aria-label="Más información sobre Therapy Flex">
    <span>Conoce más sobre tu atención</span>
    <a href="<?php echo esc_url(home_url('/nosotros/')); ?>">Nuestra profesional <span class="icon-arrow-right" aria-hidden="true"></span></a>
    <a href="<?php echo esc_url(home_url('/servicios/fisioterapia-deportiva/')); ?>">Fisioterapia deportiva <span class="icon-arrow-right" aria-hidden="true"></span></a>
  </nav>
</section>
