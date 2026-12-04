<?php /* Template Name: Nosotros */ ?>
<?php get_header(); ?>

<main id="contenido-principal" class="page-interna page-nosotros">

  <div class="site-blocks-cover overlay" style="background-image: url(<?php echo esc_url(get_template_directory_uri() . '/assets/images/servicio.webp'); ?>);">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-10">
          <div class="wp-block-uagb-info-box">
            <div class="wrapper-slider">
              <div class="title-banner mb-4">
                <h1>Nosotros</h1>
                <p class="intro-text">Conoce Therapy Flex y el enfoque de atenci&oacute;n de la Lic. Liz Tananta Panduro.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <section class="site-section nosotros-intro">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 mb-5 mb-lg-0">
          <span class="section-kicker">Therapy Flex Comas</span>
          <h2 class="site-section-heading">Terapia fisica con trato cercano y seguimiento personalizado</h2>
          <p>
            Therapy Flex es un centro de terapia fisica y rehabilitacion ubicado en Comas. Nuestro trabajo se enfoca en ayudar a cada paciente a aliviar el dolor, recuperar movilidad y retomar sus actividades con mayor seguridad.
          </p>
          <p>
            Atendemos casos de rehabilitacion fisica, fisioterapia deportiva, terapia pediatrica, terapia geriatrica, descarga muscular y acompa&ntilde;amiento terapeutico segun la evaluacion inicial de cada persona.
          </p>
          <div class="nosotros-actions">
            <a class="btn btn-primary btn-pill px-4" href="<?php echo esc_url(home_url('/contacto')); ?>">Agendar una cita</a>
            <a class="nosotros-link" href="<?php echo esc_url(home_url('/servicios')); ?>">Ver servicios</a>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="nosotros-media">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/liz_tananta.webp'); ?>" alt="Licenciada Liz Tananta de Therapy Flex Comas" width="720" height="540" loading="eager">
          </div>
        </div>
      </div>
    </div>
  </section>

 

  <section class="site-section nosotros-bio">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 mb-4 mb-lg-0">
          <div class="nosotros-bio-card">
            <span class="section-kicker">Direccion profesional</span>
            <h2>Lic. Liz Mary Tananta Panduro</h2>
            <p class="nosotros-role">Terapia F&iacute;sica y Rehabilitaci&oacute;n</p>
            <p>C&oacute;digo Colegiatura en Tecnolog&iacute;a M&eacute;dica: <strong>CTMP 25304</strong></p>
            <p>
              Licenciada egresada de la <strong>Universidad Norbert Wiener</strong>. Especialista en Terapia Musculoesquel&eacute;tica y Terapia Traumatol&oacute;gica, con Diplomado en Terapia Manual y Ortopedia por el Centro de Innovaci&oacute;n.
            </p>
            <p>
              Especializada en el abordaje integral para la recuperaci&oacute;n de la movilidad, alivio del dolor y la mejora continua de la calidad de vida de cada paciente, seg&uacute;n sus necesidades espec&iacute;ficas.
            </p>
            <p>
              En <strong>Therapyflex</strong>, nos destacamos por un enfoque marcadamente humano, combinando la empat&iacute;a en el trato con un riguroso an&aacute;lisis cl&iacute;nico. Dise&ntilde;amos y brindamos planes de tratamiento personalizados estrictamente alineados a la <strong>evidencia cient&iacute;fica</strong> m&aacute;s actualizada.
            </p>
            <div class="nosotros-university">
              <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/unw-logo.svg'); ?>" alt="Universidad Norbert Wiener" width="220" height="64" loading="lazy">
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="nosotros-values">
            <div class="nosotros-value">
              <span class="icon-check" aria-hidden="true"></span>
              <div>
                <h3>Evaluacion antes del tratamiento</h3>
                <p>Cada plan inicia con una revision del dolor, movilidad, antecedentes y actividades que el paciente necesita recuperar.</p>
              </div>
            </div>
            <div class="nosotros-value">
              <span class="icon-check" aria-hidden="true"></span>
              <div>
                <h3>Tratamiento personalizado</h3>
                <p>Las sesiones se adaptan al diagnostico funcional, tolerancia y progreso de cada persona.</p>
              </div>
            </div>
            <div class="nosotros-value">
              <span class="icon-check" aria-hidden="true"></span>
              <div>
                <h3>Acompa&ntilde;amiento cercano</h3>
                <p>El objetivo es que el paciente entienda su proceso, se mueva con confianza y mantenga habitos que apoyen su bienestar.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="site-section nosotros-equipo" aria-labelledby="nosotros-equipo-titulo">
    <div class="container">
      <div class="nosotros-equipo__heading">
        <span class="section-kicker">Personas que te acompa&ntilde;an</span>
        <h2 id="nosotros-equipo-titulo">Nuestro equipo</h2>
        <p>Conoce a quienes forman parte de Therapy Flex en nuestra sede de Comas.</p>
      </div>
      <div class="nosotros-equipo__grid">
        <figure class="nosotros-equipo__card">
          <div class="nosotros-equipo__photo">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/equipo/equipo-01-hq-960.webp'); ?>"
              srcset="<?php echo esc_url(get_template_directory_uri() . '/assets/images/equipo/equipo-01-hq-480.webp'); ?> 480w, <?php echo esc_url(get_template_directory_uri() . '/assets/images/equipo/equipo-01-hq-960.webp'); ?> 960w, <?php echo esc_url(get_template_directory_uri() . '/assets/images/equipo/equipo-01-hq-1440.webp'); ?> 1440w"
              sizes="(min-width: 992px) 430px, (min-width: 768px) 330px, calc(100vw - 30px)"
              alt="Lic. Lizeth Colan, integrante del equipo de Therapy Flex" width="960" height="1200" loading="lazy" decoding="async">
          </div>
          <figcaption class="nosotros-equipo__caption">
            <h3>Lic. Lizeth Colan</h3>
            <p>Licenciada tecn&oacute;loga m&eacute;dica en la especialidad de Terapia F&iacute;sica y Rehabilitaci&oacute;n.</p>
            <p><strong>Universidad Privada del Norte (UPN)</strong></p>
            <ul class="nosotros-equipo__specialties">
              <li>Especialista en Terapia Musculoesquel&eacute;tica.</li>
              <li>Diplomado en Terapia Deportiva.</li>
              <li>Curso Dynamic Tape.</li>
              <li>Curso Vendaje Compresivo Flossing.</li>
            </ul>
          </figcaption>
        </figure>
        <figure class="nosotros-equipo__card">
          <div class="nosotros-equipo__photo">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/equipo/equipo-02-hq-960.webp'); ?>"
              srcset="<?php echo esc_url(get_template_directory_uri() . '/assets/images/equipo/equipo-02-hq-480.webp'); ?> 480w, <?php echo esc_url(get_template_directory_uri() . '/assets/images/equipo/equipo-02-hq-960.webp'); ?> 960w, <?php echo esc_url(get_template_directory_uri() . '/assets/images/equipo/equipo-02-hq-1440.webp'); ?> 1440w"
              sizes="(min-width: 992px) 430px, (min-width: 768px) 330px, calc(100vw - 30px)"
              alt="Lic. Liz Tananta, integrante del equipo de Therapy Flex, con una mancuerna" width="960" height="1200" loading="lazy" decoding="async">
          </div>
          <figcaption class="nosotros-equipo__caption">
            <h3>Lic. Liz Tananta</h3>
            <p>Licenciada tecn&oacute;loga m&eacute;dica en la especialidad de Terapia F&iacute;sica y Rehabilitaci&oacute;n.</p>
            <p><strong>Universidad Norbert Wiener</strong></p>
            <span class="nosotros-equipo__credential">CTMP 25304</span>
            <ul class="nosotros-equipo__specialties">
              <li>Especialista en Terapia Musculoesquel&eacute;tica.</li>
              <li>Especialista en Terapia Traumatol&oacute;gica.</li>
              <li>Diplomado en Terapia Manual y Ortopedia por el Centro de Innovaci&oacute;n.</li>
            </ul>
          </figcaption>
        </figure>
      </div>
    </div>
  </section>

   <section class="site-section nosotros-tecnologia">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 mb-5 mb-lg-0">
          <h2>Tecnologia moderna y protocolos avanzados</h2>
          <p>
            En Therapy Flex utilizamos equipos actualizados y tecnicas fisioterapeuticas orientadas a acelerar la recuperacion, aliviar el dolor y mejorar los resultados del tratamiento.
          </p>

          <div class="nosotros-tech-list">
            <h3>Terapias con tecnologia avanzada</h3>
            <ul>
              <li>Magnetoterapia</li>
              <li>Terapia combinada: ultrasonido y corrientes analgesicas</li>
              <li>Electroacupuntura y neuromodulacion</li>
              <li>Puncion seca</li>
              <li>Ejercicios terapeuticos personalizados</li>
            </ul>
          </div>

          <div class="nosotros-tech-note">
            <h3>Espacios modernos y seguros</h3>
            <p>
              Contamos con un ambiente comodo, seguro y equipado para trabajar tu rehabilitacion fisica con confianza.
            </p>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="nosotros-tech-media">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/terapia-combinada.jpg'); ?>" alt="Terapia combinada con equipo de electroterapia en Therapy Flex Comas" width="720" height="540" loading="lazy">
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="site-section nosotros-cta">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-8">
          <h2>Recibe una evaluacion gratuita en Therapy Flex</h2>
          <p>Agenda una cita en nuestra sede de Comas y cuentanos que molestia o lesion deseas tratar.</p>
        </div>
        <div class="col-lg-4 text-lg-right">
          <a class="btn btn-primary btn-pill px-5" href="<?php echo esc_url(home_url('/contacto')); ?>">Contactanos</a>
        </div>
      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>
