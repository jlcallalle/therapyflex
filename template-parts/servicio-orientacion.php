<?php
/** Orientación adicional; el contenido del editor se conserva en la plantilla. */
defined('ABSPATH') || exit;
$service_copy = therapyflex_get_service_editorial();
if (!$service_copy) {
    return;
}
$is_sport = is_page('fisioterapia-deportiva');
?>
<section class="tf-editorial" aria-labelledby="servicio-orientacion-titulo">
  <header class="tf-editorial__heading">
    <span class="tf-editorial__eyebrow">TU ATENCIÓN EN THERAPY FLEX</span>
    <h2 id="servicio-orientacion-titulo"><?php echo $is_sport ? 'De tu entrenamiento a una evaluación de fisioterapia' : 'Cómo empezar tu rehabilitación física'; ?></h2>
    <?php if ($is_sport) : ?>
      <p>No necesitas ser deportista profesional para consultar. Si practicas actividad física, puedes explicar qué deporte realizas, cómo entrenas y qué dificultad quieres evaluar.</p>
    <?php else : ?>
      <p>Si buscas atención por dolor o dificultad para moverte, el primer paso es conocer tu situación. La fisioterapia puede ayudar a trabajar el movimiento mediante ejercicios y otras técnicas, según la evaluación.</p>
    <?php endif; ?>
  </header>
  <ol class="tf-editorial__steps">
    <li><span class="tf-editorial__number" aria-hidden="true">01</span><h3>Coordina tu visita</h3><p>Solicita la disponibilidad en Comas y confirma la tarifa y los detalles de la evaluación antes de acudir.</p></li>
    <li><span class="tf-editorial__number" aria-hidden="true">02</span><h3><?php echo $is_sport ? 'Explica tu actividad' : 'Comparte tus objetivos'; ?></h3><p><?php echo $is_sport ? 'En la evaluación, explica qué deporte practicas y qué movimientos te preocupan. Lleva los informes de atención previa que tengas.' : 'En la evaluación, explica qué actividades te cuestan y qué necesitas recuperar. Lleva tus informes de atención previa, si cuentas con ellos.'; ?></p></li>
    <li><span class="tf-editorial__number" aria-hidden="true">03</span><h3>Conoce los siguientes pasos</h3><p>La profesional te orientará sobre las opciones de atención y el seguimiento según la evaluación y tus necesidades.</p></li>
  </ol>
  <div class="tf-editorial__columns">
    <div class="tf-editorial__faq">
      <h3>Antes de solicitar tu cita</h3>
      <details>
        <summary><?php echo $is_sport ? '¿Fisioterapia deportiva y descarga muscular son el mismo servicio?' : '¿Cuántas sesiones de rehabilitación necesito?'; ?></summary>
        <?php if ($is_sport) : ?>
          <p>Son servicios distintos en Therapy Flex. Si no sabes cuál solicitar, pide una evaluación antes de elegir. Puedes revisar la <a href="<?php echo esc_url(home_url('/servicios/descarga-muscular/')); ?>">información de descarga muscular</a> y consultar sus condiciones.</p>
        <?php else : ?>
          <p>El número de sesiones se orienta a partir de la evaluación y se revisa según la evolución. Antes de contratar un paquete, solicita que te expliquen el plan y sus condiciones.</p>
        <?php endif; ?>
      </details>
      <details>
        <summary>¿Qué debo llevar a la primera visita?</summary>
        <p>Lleva los informes médicos o indicaciones de atención previa que tengas y usa ropa que permita revisar la zona de consulta. Confirma con el equipo si necesitas alguna preparación adicional.</p>
      </details>
      <details>
        <summary>¿Dónde atienden y cómo solicito una cita?</summary>
        <p>Estamos en Urb. El Álamo, Mz. E2 Lt. 26, Calle 24, segundo piso, Comas. Puedes escribir al 920 830 776 o enviar el formulario de esta página. La disponibilidad se confirma al atender tu solicitud.</p>
      </details>
      <?php if ($is_sport) : ?>
        <p class="tf-editorial__related">Si tu consulta no está relacionada con deporte, conoce también la <a href="<?php echo esc_url(home_url('/servicios/terapia-fisica-y-rehabilitacion/')); ?>">atención de terapia física y rehabilitación</a>.</p>
      <?php else : ?>
        <p class="tf-editorial__related">¿Tu consulta está relacionada con el entrenamiento? Conoce nuestro servicio de <a href="<?php echo esc_url(home_url('/servicios/fisioterapia-deportiva/')); ?>">fisioterapia deportiva en Comas</a>.</p>
      <?php endif; ?>
    </div>
    <aside class="tf-editorial__contact" aria-labelledby="servicio-contacto-titulo">
      <span class="tf-editorial__eyebrow">EL ÁLAMO · COMAS</span>
      <h3 id="servicio-contacto-titulo">Solicita tu evaluación</h3>
      <p>Consulta disponibilidad, tarifa y duración antes de coordinar tu visita.</p>
      <a class="tf-editorial__cta" href="<?php echo esc_url(therapyflex_get_service_enquiry_url($service_copy)); ?>">Consultar por WhatsApp <span aria-hidden="true">→</span></a>
      <a class="tf-editorial__contact-link" href="#formulario-cita">Prefiero enviar el formulario</a>
      <p>Conoce a <a href="<?php echo esc_url(home_url('/nosotros/')); ?>">la profesional de Therapy Flex</a> y <a href="<?php echo esc_url(home_url('/contacto/')); ?>">cómo llegar al centro</a>.</p>
    </aside>
  </div>
  <p class="tf-editorial__source">Información general sobre fisioterapia: <a href="https://www.nhs.uk/tests-and-treatments/physiotherapy/" target="_blank" rel="noopener noreferrer">NHS</a>. Las opciones de atención se definen en la evaluación individual.</p>
</section>
