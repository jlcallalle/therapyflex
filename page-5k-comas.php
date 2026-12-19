<?php
/** Automatically used by the existing /5k-comas/ page. */
defined('ABSPATH') || exit;
// Campaign forms and status messages must not be served from a stale page cache.
if (!defined('DONOTCACHEPAGE')) define('DONOTCACHEPAGE', true);
nocache_headers();
$status = isset($_GET['registro']) && is_string($_GET['registro']) ? sanitize_key(wp_unslash($_GET['registro'])) : '';
$messages = array(
    'invalid' => 'Revisa tus datos: ingresa tu nombre, un celular peruano de 9 dígitos y acepta la autorización para gestionar el beneficio.',
    'expired' => 'La sesión del formulario venció. Recarga esta página antes de enviar tus datos.',
    'recent' => 'Ya recibimos un registro con este celular hace unos instantes. Si necesitas ayuda, escríbenos por WhatsApp.',
    'error' => 'No pudimos guardar tu registro. Inténtalo otra vez o escríbenos por WhatsApp.',
);
$reviews = get_option('trustindex-google-page-details', array());
$rating = is_array($reviews) && !empty($reviews['rating_score']) ? (float) $reviews['rating_score'] : 0;
$count = is_array($reviews) && !empty($reviews['rating_number']) ? (int) $reviews['rating_number'] : 0;
$benefit_whatsapp_message = <<<'MESSAGE'
¡Hola, TherapyFlex! 👋

Me registré en la campaña por el 65.º aniversario de Comas y deseo acceder a mi beneficio:

✅ Evaluación de terapia física gratuita.
✅ 20% de descuento en mi primera sesión.

Quisiera agendar mi cita. ¿Qué horarios tienen disponibles?
MESSAGE;
$contact_whatsapp_message = therapyflex_5k_campaign_closed()
    ? '¡Hola, TherapyFlex! Quisiera consultar sobre la atención y la campaña 5K Comas.'
    : 'Hola, quiero consultar por el beneficio de la campaña 5K Comas.';
$contact_whatsapp_url = 'https://wa.me/51920830776?text=' . rawurlencode($contact_whatsapp_message);
get_header();
?>
  <main id="contenido-principal" class="tf5k-page tf5k-shell">
    <?php if (therapyflex_5k_campaign_closed()) : ?>
    <section class="tf5k-hero" aria-labelledby="tf5k-title">
      <span class="tf5k-eyebrow">5K COMAS · CAMPAÑA FINALIZADA</span>
      <h1 id="tf5k-title">¡Gracias por acompañarnos <span>en la 5K Comas!</span></h1>
      <p class="tf5k-lead">Gracias a los vecinos, familias y participantes que nos acompañaron. Seguimos cerca de ti en nuestro centro de terapia física en El Álamo, Comas.</p>
      <figure class="tf5k-photo">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/fortalecimiento.jpg'); ?>" width="1600" height="904" alt="Paciente realizando ejercicios supervisados por una fisioterapeuta en TherapyFlex, Comas" fetchpriority="high">
        <figcaption><span>THERAPYFLEX · EL ÁLAMO, COMAS</span>Atención profesional para tu bienestar físico</figcaption>
      </figure>
    </section>
    <section class="tf5k-form-card tf5k-success" id="registro" aria-labelledby="tf5k-closed-title">
      <div<?php if ($status === 'closed') : ?> id="tf5k-feedback" role="status" tabindex="-1"<?php endif; ?>>
        <svg class="tf5k-success-icon" width="36" height="36" viewBox="0 0 36 36" fill="none" aria-hidden="true"><circle cx="18" cy="18" r="14" stroke="currentColor" stroke-width="2.5"/><path d="m12 18 4 4 8-9" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <h2 id="tf5k-closed-title">La campaña de registro ha finalizado</h2>
        <p class="tf5k-success-description">Si ya registraste tu beneficio, escríbenos para consultar los detalles y coordinar tu atención.</p>
        <a class="tf5k-success-cta" href="<?php echo esc_url($contact_whatsapp_url); ?>">Consultar por WhatsApp</a>
        <p class="tf5k-success-location">Tu centro de terapia física en El Álamo, Comas</p>
      </div>
    </section>
    <?php else : ?>
    <section class="tf5k-hero" aria-labelledby="tf5k-title">
      <span class="tf5k-eyebrow">CELEBRAMOS LOS 65 AÑOS DE COMAS</span>
      <h1 id="tf5k-title">¡Tu centro de terapia física <span>en El Álamo, Comas!</span></h1>
      <p class="tf5k-lead">Atención profesional para tu bienestar físico, cerca de casa.</p>
      <p class="tf5k-lead">En TherapyFlex Comas celebramos nuestro distrito con una evaluación de terapia física gratuita y 20% de descuento en tu primera sesión. Un beneficio para vecinos, familias y participantes de la carrera 5K.</p>
      <figure class="tf5k-photo">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/fortalecimiento.jpg'); ?>" width="1600" height="904" alt="Paciente realizando ejercicios supervisados por una fisioterapeuta en TherapyFlex, Comas" fetchpriority="high">
        <figcaption><span>5K COMAS</span> Contigo antes y después de la meta</figcaption>
      </figure>
    </section>
    <section class="tf5k-benefits" aria-labelledby="tf5k-benefits-title">
      <h2 id="tf5k-benefits-title">Beneficio especial por aniversario</h2>
      <div class="tf5k-benefit-grid">
        <div class="tf5k-benefit tf5k-benefit--green"><span class="tf5k-benefit-icon" aria-hidden="true">✓</span><p>Evaluación de terapia física</p><strong>GRATUITA</strong></div>
        <div class="tf5k-benefit tf5k-benefit--peach"><span class="tf5k-benefit-icon" aria-hidden="true">%</span><strong>20% DSCTO.</strong><p>En tu primera sesión</p></div>
      </div>
    </section>
    <?php while (have_posts()) : the_post(); ?>
      <?php if (trim(get_the_content()) !== '') : ?><div class="tf5k-editorial"><?php the_content(); ?></div><?php endif; ?>
    <?php endwhile; ?>
    <section class="tf5k-form-card<?php echo $status === 'ok' ? ' tf5k-form-card--success' : ''; ?>" id="registro" aria-labelledby="tf5k-form-title">
      <?php if ($status === 'ok') : ?>
        <div class="tf5k-success" id="tf5k-feedback" role="status" tabindex="-1">
          <svg class="tf5k-success-icon" width="36" height="36" viewBox="0 0 36 36" fill="none" aria-hidden="true"><circle cx="18" cy="18" r="14" stroke="currentColor" stroke-width="2.5"/><path d="m12 18 4 4 8-9" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          <h2 id="tf5k-form-title">¡Felicidades!</h2>
          <p class="tf5k-success-subtitle">Tu beneficio ha sido registrado</p>
          <p class="tf5k-success-description">Ya puedes coordinar tu evaluación de terapia física gratuita y acceder al 20% de descuento en tu primera sesión.</p>
          <div class="tf5k-success-price">
            <span>Precio regular</span>
            <del>S/ 50.00</del>
            <span>Precio con beneficio</span>
            <strong>S/ 40.00</strong>
          </div>
          <a class="tf5k-success-cta" href="<?php echo esc_url('https://wa.me/51920830776'); ?>?text=<?php echo esc_attr(rawurlencode($benefit_whatsapp_message)); ?>">Agendar mi cita por WhatsApp</a>
          <p class="tf5k-success-location">Urb. El Álamo, Comas</p>
        </div>
      <?php else : ?>
      <h2 id="tf5k-form-title">¡Registra tu beneficio!</h2>
      <p class="tf5k-form-intro">Completa tus datos y nuestro equipo se comunicará contigo para coordinar tu cita.</p>
      <?php if (isset($messages[$status])) : ?>
        <div class="tf5k-notice tf5k-notice--error" role="alert" tabindex="-1" id="tf5k-feedback"><?php echo esc_html($messages[$status]); ?></div>
      <?php endif; ?>
      <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" class="tf5k-form">
        <input type="hidden" name="action" value="therapyflex_5k">
        <?php wp_nonce_field('tf5k_register', 'tf5k_nonce'); ?>
        <div class="tf5k-trap" aria-hidden="true"><label for="tf5k-website">Deja este campo vacío</label><input type="text" id="tf5k-website" name="website" tabindex="-1" autocomplete="off"></div>
        <fieldset class="tf5k-participants">
          <legend>¿Cómo conociste esta campaña?</legend>
          <?php foreach (therapyflex_5k_participants() as $value => $label) : ?>
            <label class="tf5k-choice"><input type="radio" name="participante" value="<?php echo esc_attr($value); ?>" <?php checked($value, 'vecino'); ?> required><span><?php echo esc_html($label); ?></span></label>
          <?php endforeach; ?>
        </fieldset>
        <p class="tf5k-benefit-note" id="tf5k-selected-benefit" aria-live="polite">Registra tu evaluación gratuita y el 20% de descuento en tu primera sesión.</p>
        <div class="tf5k-field"><label for="tf5k-name">Nombres y apellidos <span aria-hidden="true">*</span></label><input type="text" id="tf5k-name" name="nombre" placeholder="Ingresa tus nombres y apellidos" autocomplete="name" minlength="3" maxlength="180" required></div>
        <div class="tf5k-field"><label for="tf5k-phone">Celular / WhatsApp <span aria-hidden="true">*</span></label><input type="tel" id="tf5k-phone" name="celular" placeholder="Ej. 999 999 999" autocomplete="tel" inputmode="tel" maxlength="20" pattern="(?:\+?51[ .\-]?)?9(?:[ .\-]?[0-9]){8}" aria-describedby="tf5k-phone-help" required><small id="tf5k-phone-help">Celular peruano de 9 dígitos. También puedes incluir +51.</small></div>
        <div class="tf5k-field"><label for="tf5k-zone">¿En qué zona vives? <small>(Opcional)</small></label><select id="tf5k-zone" name="zona"><option value="">Selecciona tu zona</option><?php foreach (therapyflex_5k_zones() as $zone) : ?><option value="<?php echo esc_attr($zone); ?>"><?php echo esc_html($zone); ?></option><?php endforeach; ?></select></div>
        <label class="tf5k-choice tf5k-consent"><input type="checkbox" name="privacidad" value="1" required><span>He leído la <a href="<?php echo esc_url(home_url('/privacidad/')); ?>" target="_blank" rel="noopener noreferrer">política de privacidad</a> y autorizo el tratamiento de mis datos para gestionar este beneficio.</span></label>
        <label class="tf5k-choice tf5k-consent"><input type="checkbox" name="promociones" value="1"><span>Deseo recibir futuras promociones y beneficios de TherapyFlex por WhatsApp. <small>(Opcional)</small></span></label>
        <button type="submit" class="tf5k-submit">OBTENER MI BENEFICIO</button>
        <p class="tf5k-confidential">Tus datos serán tratados de forma confidencial.</p>
      </form>
      <?php endif; ?>
    </section>
    <?php endif; ?>
    <section class="tf5k-contact" aria-labelledby="tf5k-contact-title">
      <a class="tf5k-reviews" href="https://share.google/hK2d01ZjnUt1B4orj" target="_blank" rel="noopener noreferrer"><?php if ($rating > 0 && $count > 0) : ?><strong><?php echo esc_html(number_format_i18n($rating, 1)); ?> <span aria-hidden="true">★★★★★</span></strong><span><?php echo esc_html(number_format_i18n($count)); ?> opiniones en Google</span><?php else : ?>Lee nuestras reseñas en Google<?php endif; ?></a>
      <h2 id="tf5k-contact-title">Estamos muy cerca de ti</h2>
      <address>Av. Trapiche, Urb. El Álamo, Mz. E2 Lt. 26<br>Calle 24, Comas · Segundo piso</address>
      <p>A espaldas de la pollería Gios, a media cuadra de la Universidad San Martín de Porres.</p>
      <a class="tf5k-phone" href="tel:+51920830776">920 830 776</a>
      <a class="tf5k-whatsapp" href="<?php echo esc_url($contact_whatsapp_url); ?>">Consultar por WhatsApp <span aria-hidden="true">↗</span></a>
    </section>
  </main>
<?php get_footer(); ?>
