<?php get_header(); ?>

<main id="contenido-principal">

    <div class="site-blocks-cover overlay home-hero">

      <div class="container">
        <div class="row align-items-center">

          <div class="col-md-12">
            
            <div class="row mb-4">
              <div class="col-md-9">

                <div class="wp-block-uagb-info-box">
                    <div class="wrapper-slider">
                        <div
                            class="title-banner mb-4">
                            <h1>Centro de Fisioterapia y Rehabilitación en Comas</h1>
                        </div>
                        <p class="texto-banner mt-3">
                        En TherapyFlex, nuestros fisioterapeutas licenciados te evalúan y diseñan un plan de terapia física según tus necesidades. Si tienes dolor o una lesión muscular, articular o deportiva, te ayudamos a recuperar la movilidad y retomar tus actividades diarias.
                        </p>
                        <div class="box-btn-slider mt-4">
                            <a class="btn btn-primary btn-pill"
                              href="https://wa.me/51920830776?text=Hola%20👋%20Vengo%20de%20la%20web%20de%20Therapy%20Flex%20y%20deseo%20agendar%20una%20cita%20de%20terapia%20física"
                              onclick="fbq('trackCustom', 'WhatsAppClick', {ubicacion: 'banner_principal'});"
                              role="button">
                                <span><span class="icon-whatsapp"></span> AGENDA TU EVALUACIÓN GRATUITA</span>
                            </a>
                        </div>
                        <ul class="home-hero__trust" aria-label="Nuestra atenci&oacute;n">
                          <li>
                            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"></circle><path d="m8 12 2.5 2.5L16 9" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                            <span>Atenci&oacute;n personalizada</span>
                          </li>
                          <li>
                            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"></circle><path d="m8 12 2.5 2.5L16 9" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                            <span>Evaluaci&oacute;n gratuita</span>
                          </li>
                          <li>
                            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"></circle><path d="m8 12 2.5 2.5L16 9" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                            <span>Atenci&oacute;n previa cita</span>
                          </li>
                        </ul>
                    </div>
                </div>

              </div>
            </div>

          </div>
        </div>
      </div>
    </div>  


    <div class="block-quick-info-2">
      <div class="container">
        <div class="block-quick-info-2-inner">
          <div class="row">
            <div class="col-sm-6 col-md-6 col-lg-3 mb-3 mb-lg-0">
              <div class="d-flex quick-info-2">
                <span class="icon icon-home mr-3"></span>
                <div class="text">
                  <strong class="d-block heading">Sede Comas</strong>
                  <span class="excerpt"><a href="https://share.google/iNYeVxrLVBnaMBqv1"> Urb el Alamo, Mz E2 Lt 26, Calle 24</a></span>
                  <span>- Piso 02</span>
                  <!-- <span class="font-weight-bold">- Piso 02</span> -->
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-md-6 col-lg-3 mb-3 mb-lg-0">
              <div class="d-flex quick-info-2">
                <span class="icon icon-phone mr-3"></span>
                <div class="text">
                  <strong class="d-block heading">Contáctanos</strong>
                  <span class="excerpt">
                    <a href="https://wa.me/51920830776?text=Hola%20👋%20Vengo%20de%20la%20web%20de%20Therapy%20Flex%20y%20deseo%20agendar%20una%20cita%20de%20terapia%20física"
                      onclick="fbq('trackCustom', 'WhatsAppClick', {ubicacion: 'bloque_contacto'});">
                      920 830 776
                    </a>
                  </span>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-md-6 col-lg-3 mb-3 mb-lg-0">
              <div class="d-flex quick-info-2">
                <span class="icon icon-envelope mr-3"></span>
                <div class="text">
                  <strong class="d-block heading">Escríbenos</strong>
                  <span class="excerpt"><a href="mailto:contacto@therapyflex.pe">contacto@therapyflex.pe</a></span>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-md-6 col-lg-3 mb-3 mb-lg-0">
              <div class="d-flex quick-info-2">
                <span class="icon icon-clock-o mr-3"></span>
                <div class="text">
                  <strong class="d-block heading">Horario</strong>
                  <span class="excerpt">Lun-Sab 9:AM - 7PM</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!--Servicios  -->
    <?php
      $parent = get_page_by_path('servicios');
      $parent_id = $parent ? $parent->ID : 0;

      $child_pages = get_pages([
        'child_of' => $parent_id,
        'sort_column' => 'menu_order',
      ]);

      if (!empty($child_pages)) :
      ?>
      <div id="servicios" class="block-services-1 py-5">
        <div class="container">
          <div class="row mb-4">
            <div class="col-lg-8">
              <span class="section-kicker">Servicios</span>
              <h2 class="section-title">Tratamientos de fisioterapia en Comas</h2>
              <p class="section-description">Conoce nuestras opciones de terapia física, fisioterapia deportiva, pediátrica, geriátrica y descarga muscular. Consúltanos qué servicio corresponde a tu solicitud.</p>
            </div>
          </div>
          <div class="row services-grid">
            <?php foreach ($child_pages as $page) : ?>
              <div class="mb-4 col-sm-6 col-md-6 col-lg-4">
                <div class="block-service-1-card">
                  <a class="thumbnail-link d-block" href="<?php echo esc_url(get_permalink($page->ID)); ?>" aria-label="<?php echo esc_attr('Ver ' . $page->post_title); ?>">
                    <?php
                    if (has_post_thumbnail($page->ID)) {
                      echo therapyflex_service_card_image($page->ID, '(min-width: 1200px) 350px, (min-width: 992px) 290px, (min-width: 768px) 330px, (min-width: 576px) 240px, calc(100vw - 30px)');
                    } else {
                      echo '<img src="' . esc_url(get_template_directory_uri() . '/assets/img/default.png') . '" class="img-fluid" width="550" height="450" alt="' . esc_attr($page->post_title) . '">';
                    }
                    ?>
                  </a>
                  <div class="item-content-service">
                    <h3 class="block-service-1-heading mb-3">
                      <a href="<?php echo esc_url(get_permalink($page->ID)); ?>"><?php echo esc_html($page->post_title); ?></a>
                    </h3>
                    <div class="block-service-1-excerpt">
                      <?php $service_editorial_card = therapyflex_get_service_editorial($page->ID); ?>
                      <p><?php echo esc_html($service_editorial_card ? $service_editorial_card['summary'] : wp_trim_words(wp_strip_all_tags(strip_shortcodes($page->post_excerpt ?: $page->post_content)), 20)); ?></p>
                    </div>
                    <!-- <p>
                      <a href="<?php // echo get_permalink($page->ID); ?>" class="btn btn-outline-primary btn-sm btn-pill">Ir al servicio</a>
                    </p> -->
                    <p><a href="<?php echo esc_url(get_permalink($page->ID)); ?>" class="d-inline-flex align-items-center block-service-1-more"><span>Ver más</span> <span class="icon-keyboard_arrow_right icon"></span></a></p>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    <?php endif; ?>

    <section class="site-section home-centro" aria-labelledby="centro-comas-titulo">
      <div class="container">
        <div class="home-centro__layout">
          <div class="home-centro__content">
            <span class="home-centro__eyebrow">CÓMO AGENDAR</span>
            <h2 id="centro-comas-titulo">Así empieza <span>tu atención</span></h2>
            <p class="home-centro__intro">Tres pasos para tu primera visita a Therapy Flex en Comas.</p>
            <ol class="home-centro__steps">
              <li>
                <div class="home-centro__step-top"><span class="home-centro__step-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5H4l-2 2V11.5a9.5 9.5 0 0 1 19 0Z"></path><path d="M7 11h.01M12 11h.01M17 11h.01"></path></svg></span><span class="home-centro__step-number" aria-hidden="true">01</span></div>
                <div><h3>Cuéntanos qué necesitas</h3><p>Escríbenos por WhatsApp y consulta los horarios disponibles para coordinar tu cita.</p></div>
              </li>
              <li>
                <div class="home-centro__step-top"><span class="home-centro__step-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3v5a4 4 0 0 0 8 0V3M4 3h4m4 0h4m-6 9v4a5 5 0 0 0 10 0v-1"></path><circle cx="20" cy="12" r="3"></circle></svg></span><span class="home-centro__step-number" aria-hidden="true">02</span></div>
                <div><h3>Evaluamos tu caso</h3><p>En tu visita, el equipo revisa tu motivo de consulta y tus necesidades antes de orientar la atención.</p></div>
              </li>
              <li>
                <div class="home-centro__step-top"><span class="home-centro__step-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="4" width="14" height="17" rx="2"></rect><rect x="9" y="2" width="6" height="4" rx="1"></rect><path d="M9 11h6m-6 4h6"></path></svg></span><span class="home-centro__step-number" aria-hidden="true">03</span></div>
                <div><h3>Te explicamos los siguientes pasos</h3><p>Según la evaluación, te presentamos las opciones de atención y resolvemos tus dudas sobre el plan.</p></div>
              </li>
            </ol>
            <a class="home-centro__team" href="<?php echo esc_url(home_url('/nosotros/#nosotros-equipo-titulo')); ?>">Conoce a nuestro equipo <span class="icon-arrow-right" aria-hidden="true"></span></a>
          </div>
          <aside class="home-centro__location" aria-labelledby="centro-comas-ubicacion">
            <div class="home-centro__location-top">
              <span class="home-centro__pin icon-map-marker" aria-hidden="true"></span>
              <span class="home-centro__location-label">TE ESPERAMOS EN</span>
              <h3 id="centro-comas-ubicacion">El Álamo, Comas</h3>
              <p>Encuentra nuestra sede y coordina tu visita.</p>
            </div>
            <div class="home-centro__location-body">
              <span class="home-centro__address-label">DIRECCIÓN</span>
              <address>Av. Trapiche, Urb. El Álamo, Mz. E2 Lt. 26<br>Calle 24, Comas <span class="home-centro__floor">Segundo piso</span></address>
              <p class="home-centro__travel">¿Vienes de otra zona de Lima Norte? Revisa la ubicación en Google Maps.</p>
              <div class="home-centro__actions">
                <a class="home-centro__cta" href="https://wa.me/51920830776?text=Hola%2C%20deseo%20solicitar%20una%20cita%20en%20Therapy%20Flex%2C%20sede%20Comas.%20%C2%BFQu%C3%A9%20horarios%20tienen%20disponibles%3F">Solicitar cita <span class="icon-arrow-right" aria-hidden="true"></span></a>
                <a class="home-centro__cta home-centro__cta--map" href="https://share.google/iNYeVxrLVBnaMBqv1" target="_blank" rel="noopener noreferrer">Cómo llegar <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M7 17 17 7M7 7h10v10"></path></svg></a>
              </div>
              <p class="home-centro__note">Confirmamos tu horario por WhatsApp.</p>
            </div>
          </aside>
          </div>
      </div>
    </section>

    <div id="opiniones" class="site-section section-clientes pb-7">
      <div class="container">
        <div class="row mb-5">
          <div class="col-md-12 text-center">
            <!-- <h2 class="site-section-heading text-center font-secondary">Clientes satisfechos</h2> -->
              <section class="ghead">
                <div class="ghead__stars" aria-hidden="true">
                  <svg viewBox="0 0 24 24" class="ghead__star"><path d="M12 .9l3.1 6.3 7 1-5 4.9 1.2 7-6.3-3.3-6.3 3.3 1.2-7-5-4.9 7-1z"/></svg>
                  <svg viewBox="0 0 24 24" class="ghead__star"><path d="M12 .9l3.1 6.3 7 1-5 4.9 1.2 7-6.3-3.3-6.3 3.3 1.2-7-5-4.9 7-1z"/></svg>
                  <svg viewBox="0 0 24 24" class="ghead__star"><path d="M12 .9l3.1 6.3 7 1-5 4.9 1.2 7-6.3-3.3-6.3 3.3 1.2-7-5-4.9 7-1z"/></svg>
                  <svg viewBox="0 0 24 24" class="ghead__star"><path d="M12 .9l3.1 6.3 7 1-5 4.9 1.2 7-6.3-3.3-6.3 3.3 1.2-7-5-4.9 7-1z"/></svg>
                  <svg viewBox="0 0 24 24" class="ghead__star"><path d="M12 .9l3.1 6.3 7 1-5 4.9 1.2 7-6.3-3.3-6.3 3.3 1.2-7-5-4.9 7-1z"/></svg>
                </div>

                <h2 class="ghead__title" >Consulta nuestras Reseñas de Google</h2>
              </section>

              <a
                href="https://share.google/hK2d01ZjnUt1B4orj"
                target="_blank"
                rel="noopener noreferrer"
                class="google-reviews-btn mt-3"
              >
                <span class="finger-icon" aria-hidden="true">G</span>
                <span>Ver más reseñas en Google</span>
              </a>

          </div>
        </div>

        <!-- <div class="row">
          <div class="col-12">
            <div class="owl-carousel-2 owl-carousel">
             
              <div class="g-review-card">
                <div class="g-review-header">
                  <div class="g-avatar g-avatar-initial">A</div>
                  <div class="g-meta">
                    <div class="g-name">Anderson Pinedo Rodriguez</div>
                    <div class="g-date">06-03-2026</div>
                  </div>
                  <div class="g-google"></div>
                </div>
                <div class="g-stars" aria-label="5 estrellas">
                  <?php for($i=0;$i<5;$i++): ?>
                  <svg viewBox="0 0 20 20"><path d="M10 1.5l2.47 5.01 5.53.8-4 3.9.94 5.49L10 14.91 5.06 16.7 6 11.2l-4-3.9 5.53-.8L10 1.5z"/></svg>
                  <?php endfor; ?>
                </div>
                <p class="g-text">Excelente servicio.</p>
              </div>
              <div class="g-review-card">
                <div class="g-review-header">
                  <div class="g-avatar g-avatar-initial">M</div>
                  <div class="g-meta">
                    <div class="g-name">Martha Torres</div>
                    <div class="g-date">13-02-2026</div>
                  </div>
                  <div class="g-google"></div>
                </div>
                <div class="g-stars" aria-label="5 estrellas">
                  <?php for($i=0;$i<5;$i++): ?>
                  <svg viewBox="0 0 20 20"><path d="M10 1.5l2.47 5.01 5.53.8-4 3.9.94 5.49L10 14.91 5.06 16.7 6 11.2l-4-3.9 5.53-.8L10 1.5z"/></svg>
                  <?php endfor; ?>
                </div>
                <p class="g-text">Excelente servicio de la Licenciada Liz, me hizo sentir segura durante toda la terapia física. Recomendado.</p>
              </div>
              <div class="g-review-card">
                <div class="g-review-header">
                  <div class="g-avatar g-avatar-initial">C</div>
                  <div class="g-meta">
                    <div class="g-name">Cristobal Guizado Villcas</div>
                    <div class="g-date">13-02-2026</div>
                  </div>
                  <div class="g-google"></div>
                </div>
                <div class="g-stars" aria-label="5 estrellas">
                  <?php for($i=0;$i<5;$i++): ?>
                  <svg viewBox="0 0 20 20"><path d="M10 1.5l2.47 5.01 5.53.8-4 3.9.94 5.49L10 14.91 5.06 16.7 6 11.2l-4-3.9 5.53-.8L10 1.5z"/></svg>
                  <?php endfor; ?>
                </div>
                <p class="g-text">Recomendado, gracias a la licenciada Liz puede volver a tener movilidad en pierna derecha.</p>
              </div>
              <div class="g-review-card">
                <div class="g-review-header">
                  <div class="g-avatar g-avatar-initial">N</div>
                  <div class="g-meta">
                    <div class="g-name">Naydu Mera</div>
                    <div class="g-date">13-02-2026</div>
                  </div>
                  <div class="g-google"></div>
                </div>
                <div class="g-stars" aria-label="5 estrellas">
                  <?php for($i=0;$i<5;$i++): ?>
                  <svg viewBox="0 0 20 20"><path d="M10 1.5l2.47 5.01 5.53.8-4 3.9.94 5.49L10 14.91 5.06 16.7 6 11.2l-4-3.9 5.53-.8L10 1.5z"/></svg>
                  <?php endfor; ?>
                </div>
                <p class="g-text">La señorita es muy amable y ayudó a mi niña en su proceso para su mejoría en sus piernas. Tiene mucha paciencia pero sobre todo mucho profesionalismo. ¡La recomiendo!!!!</p>
              </div>
              <div class="g-review-card">
                <div class="g-review-header">
                  <div class="g-avatar g-avatar-initial">Y</div>
                  <div class="g-meta">
                    <div class="g-name">Yonela Calcurian</div>
                    <div class="g-date">13-02-2026</div>
                  </div>
                  <div class="g-google"></div>
                </div>
                <div class="g-stars" aria-label="5 estrellas">
                  <?php for($i=0;$i<5;$i++): ?>
                  <svg viewBox="0 0 20 20"><path d="M10 1.5l2.47 5.01 5.53.8-4 3.9.94 5.49L10 14.91 5.06 16.7 6 11.2l-4-3.9 5.53-.8L10 1.5z"/></svg>
                  <?php endfor; ?>
                </div>
                <p class="g-text">Excelente profesional 💕 muy agradecida con mi pronta recuperación 🙌🙌</p>
              </div>
              <div class="g-review-card">
                <div class="g-review-header">
                  <div class="g-avatar g-avatar-initial">V</div>
                  <div class="g-meta">
                    <div class="g-name">Vilma Guevara</div>
                    <div class="g-date">13-02-2026</div>
                  </div>
                  <div class="g-google"></div>
                </div>
                <div class="g-stars" aria-label="5 estrellas">
                  <?php for($i=0;$i<5;$i++): ?>
                  <svg viewBox="0 0 20 20"><path d="M10 1.5l2.47 5.01 5.53.8-4 3.9.94 5.49L10 14.91 5.06 16.7 6 11.2l-4-3.9 5.53-.8L10 1.5z"/></svg>
                  <?php endfor; ?>
                </div>
                <p class="g-text">Muy buena atención y ya estoy recuperándome del problema de columna que tenía ✨</p>
              </div>
              <div class="g-review-card">
                <div class="g-review-header">
                  <div class="g-avatar g-avatar-initial">F</div>
                  <div class="g-meta">
                    <div class="g-name">Fiorella Antayhua del carpio</div>
                    <div class="g-date">13-01-2026</div>
                  </div>
                  <div class="g-google"></div>
                </div>
                <div class="g-stars" aria-label="5 estrellas">
                  <?php for($i=0;$i<5;$i++): ?>
                  <svg viewBox="0 0 20 20"><path d="M10 1.5l2.47 5.01 5.53.8-4 3.9.94 5.49L10 14.91 5.06 16.7 6 11.2l-4-3.9 5.53-.8L10 1.5z"/></svg>
                  <?php endfor; ?>
                </div>
                <p class="g-text">Llegué a Therapy Flex con hernia lumbar y gracias a la terapia física tuve una gran mejoría. Atención profesional y personalizada. Recomiendo totalmente Therapy Flex – Comas.</p>
              </div>

              <div class="g-review-card">
                <div class="g-review-header">
                  <div class="g-avatar g-avatar-initial">J</div>
                  <div class="g-meta">
                    <div class="g-name">Jose Contreras</div>
                    <div class="g-date">13-01-2026</div>
                  </div>
                  <div class="g-google"></div>
                </div>
                <div class="g-stars" aria-label="5 estrellas">
                  <?php for($i=0;$i<5;$i++): ?>
                  <svg viewBox="0 0 20 20"><path d="M10 1.5l2.47 5.01 5.53.8-4 3.9.94 5.49L10 14.91 5.06 16.7 6 11.2l-4-3.9 5.53-.8L10 1.5z"/></svg>
                  <?php endfor; ?>
                </div>
                <p class="g-text">Muy buen servicio, recomendable.</p>
              </div>

              <div class="g-review-card">
                <div class="g-review-header">
                  <div class="g-avatar">
                    <div class="g-avatar g-avatar-initial">C</div>
                  </div>
                  <div class="g-meta">
                    <div class="g-name">Carmen Tejada Ruelas </div>
                    <div class="g-date">04-11-2025</div>
                  </div>
                </div>

                <div class="g-stars" aria-label="5 estrellas">
                  <?php for($i=0;$i<5;$i++): ?>
                    <svg viewBox="0 0 20 20"><path d="M10 1.5l2.47 5.01 5.53.8-4 3.9.94 5.49L10 14.91 5.06 16.7 6 11.2l-4-3.9 5.53-.8L10 1.5z"/></svg>
                  <?php endfor; ?>
                </div>

                <p class="g-text">Excelente servicio!. Mucha paciencia de la Lic. Liz para explicar cada ejercicio, se nota lo comprometida que esta con cada paciente y su recuperación. 100% recomendado.</p>
              </div>
              <div class="g-review-card">
                <div class="g-review-header">
                  <div class="g-avatar">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/person1.png'); ?>" width="36" height="36" alt="Ariadna Carpio" />
                  </div>
                  <div class="g-meta">
                    <div class="g-name">Ariadna Carpio</div>
                    <div class="g-date">24-09-2025</div>
                  </div>
                </div>

                <div class="g-stars" aria-label="5 estrellas">
                  <?php for($i=0;$i<5;$i++): ?>
                    <svg viewBox="0 0 20 20"><path d="M10 1.5l2.47 5.01 5.53.8-4 3.9.94 5.49L10 14.91 5.06 16.7 6 11.2l-4-3.9 5.53-.8L10 1.5z"/></svg>
                  <?php endfor; ?>
                </div>

                <p class="g-text">Muy buena atención y mucha paciencia, recomendado 😊🙌🏻</p>
              </div>
              <div class="g-review-card">
                <div class="g-review-header">
                  <div class="g-avatar">
                    <div class="g-avatar g-avatar-initial">L</div>
                  </div>
                  <div class="g-meta">
                    <div class="g-name">Libia Torres</div>
                    <div class="g-date">26-09-2025</div>
                  </div>
                </div>

                <div class="g-stars" aria-label="5 estrellas">
                  <?php for($i=0;$i<5;$i++): ?>
                    <svg viewBox="0 0 20 20"><path d="M10 1.5l2.47 5.01 5.53.8-4 3.9.94 5.49L10 14.91 5.06 16.7 6 11.2l-4-3.9 5.53-.8L10 1.5z"/></svg>
                  <?php endfor; ?>
                </div>

                <p class="g-text">💯 Recomendado desde la primera sesión sentí un gran alivio.</p>
              </div>
              <div class="g-review-card">
                <div class="g-review-header">
                  <div class="g-avatar g-avatar-initial">M</div>
                  <div class="g-meta">
                    <div class="g-name">Milagros Nunura</div>
                    <div class="g-date">27-08-2025</div>
                  </div>
                  <div class="g-google"></div>
                </div>

                <div class="g-stars" aria-label="5 estrellas">
                  <?php for($i=0;$i<5;$i++): ?>
                    <svg viewBox="0 0 20 20"><path d="M10 1.5l2.47 5.01 5.53.8-4 3.9.94 5.49L10 14.91 5.06 16.7 6 11.2l-4-3.9 5.53-.8L10 1.5z"/></svg>
                  <?php endfor; ?>
                </div>

                <p class="g-text">
                  Una excelente atención y un profesionalismo A1 de la Lic Liz. Gracias a ella estoy mejorando cada vez mas con mi problema en la columna.
                </p>
              </div>
              <div class="g-review-card">
                <div class="g-review-header">
                  <div class="g-avatar g-avatar-initial">C</div>
                  <div class="g-meta">
                    <div class="g-name">Carolina Ortega</div>
                    <div class="g-date">28-07-2025</div>
                  </div>
                  <div class="g-google"></div>
                </div>

                <div class="g-stars" aria-label="5 estrellas">
                  <?php for($i=0;$i<5;$i++): ?>
                    <svg viewBox="0 0 20 20"><path d="M10 1.5l2.47 5.01 5.53.8-4 3.9.94 5.49L10 14.91 5.06 16.7 6 11.2l-4-3.9 5.53-.8L10 1.5z"/></svg>
                  <?php endfor; ?>
                </div>

                <p class="g-text">
                  Mi tratamiento de mi hombro derecho mejoro bastante gracias a la ayuda de las terapias recibidas por el buen trato al paciente
                </p>
              </div>
              <div class="g-review-card">
                <div class="g-review-header">
                  <div class="g-avatar g-avatar-initial">Y</div>
                  <div class="g-meta">
                    <div class="g-name">Yesenia Chuquino</div>
                    <div class="g-date">15-07-2025</div>
                  </div>
                  <div class="g-google"><?php /* mismo SVG de arriba */ ?></div>
                </div>

                <div class="g-stars" aria-label="5 estrellas">
                  <?php for($i=0;$i<5;$i++): ?>
                    <svg viewBox="0 0 20 20"><path d="M10 1.5l2.47 5.01 5.53.8-4 3.9.94 5.49L10 14.91 5.06 16.7 6 11.2l-4-3.9 5.53-.8L10 1.5z"/></svg>
                  <?php endfor; ?>
                </div>

                <p class="g-text">
                  Me siento bien con el tratamiento que me realizaron para la cervical , el trabajo que realizó la terapista me recupero y puede aliviar del dolor y mareos.. 💯 por ciento recomendado.
                </p>
              </div>
              <div class="g-review-card">
                <div class="g-review-header">
                  <div class="g-avatar g-avatar-initial">C</div>
                  <div class="g-meta">
                    <div class="g-name">Camila Guevara</div>
                    <div class="g-date">04-07-2025</div>
                  </div>
                  <div class="g-google"><?php /* mismo SVG de arriba */ ?></div>
                </div>

                <div class="g-stars" aria-label="5 estrellas">
                  <?php for($i=0;$i<5;$i++): ?>
                    <svg viewBox="0 0 20 20"><path d="M10 1.5l2.47 5.01 5.53.8-4 3.9.94 5.49L10 14.91 5.06 16.7 6 11.2l-4-3.9 5.53-.8L10 1.5z"/></svg>
                  <?php endfor; ?>
                </div>

                <p class="g-text">
                  He recibido sesiones para tratar mi escoliosis y el dolor de espalda ha disminuido notablemente. Los ejercicios están ayudando a corregir mi columna y mejorar mi postura. ¡Totalmente recomendado!
                </p>
              </div>
            </div>
          </div>
        </div> -->
        
        <div class="row">
          <div class="col-12">
            <div class="trustindex-google-reviews mt-4">
              <?php echo do_shortcode('[trustindex no-registration=google]'); ?> 
            </div>
          </div>
        </div>

        
      </div>
    </div>


    <section class="site-section home-faq" id="preguntas-frecuentes" aria-labelledby="home-faq-titulo">
      <div class="container">
        <div class="home-faq__layout">
          <header class="home-faq__heading">
            <span class="home-faq__eyebrow">ANTES DE TU VISITA</span>
            <h2 id="home-faq-titulo">Preguntas <span>frecuentes</span></h2>
            <p>Resolvemos tus dudas sobre la atención en TherapyFlex, nuestro centro de fisioterapia y rehabilitación en Comas.</p>
            <a class="home-faq__contact" href="https://wa.me/51920830776?text=Hola%2C%20tengo%20una%20consulta%20sobre%20la%20atenci%C3%B3n%20en%20TherapyFlex.">¿Tienes otra consulta? Escríbenos <span aria-hidden="true">→</span></a>
          </header>
          <div class="home-faq__list">
            <details>
              <summary>¿Qué servicios ofrecen en TherapyFlex?</summary>
              <p>Ofrecemos terapia física y rehabilitación, fisioterapia deportiva y descarga muscular. Si no sabes qué servicio elegir, escríbenos para coordinar una evaluación y conocer las opciones según tus necesidades. Puedes consultar <a href="<?php echo esc_url(home_url('/servicios/')); ?>">nuestros servicios</a>.</p>
            </details>
            <details>
              <summary>¿Cómo es la primera visita y qué debo llevar?</summary>
              <p>En la primera visita, nuestros fisioterapeutas revisan tu motivo de consulta y tus necesidades para orientarte sobre el plan de atención. Lleva los informes médicos o indicaciones previas que tengas y usa ropa cómoda que permita revisar la zona de consulta.</p>
            </details>
            <details>
              <summary>¿Cuántas sesiones voy a necesitar?</summary>
              <p>El número de sesiones se define a partir de la evaluación y se revisa según tu evolución. Durante tu visita te explicaremos el plan propuesto y resolveremos tus dudas antes de empezar.</p>
            </details>
            <details>
              <summary>¿Cuál es el costo de las sesiones?</summary>
              <p>Escríbenos al <a href="https://wa.me/51920830776">920 830 776</a> para consultar las tarifas vigentes del servicio que necesitas. Antes de coordinar tu visita, confirma el costo, la duración y qué incluye la atención.</p>
            </details>
            <details>
              <summary>¿Dónde está ubicado el centro?</summary>
              <p>Estamos en Urb. El Álamo, Mz. E2 Lt. 26, Calle 24, segundo piso, Comas. Como referencia, estamos a espaldas de la pollería Gios, a media cuadra de la Universidad San Martín de Porres. Revisa <a href="https://share.google/iNYeVxrLVBnaMBqv1" target="_blank" rel="noopener noreferrer">cómo llegar en Google Maps</a> para planificar tu visita.</p>
            </details>
            <details>
              <summary>¿Hacen fisioterapia a domicilio?</summary>
              <p>Sí, en Comas, cuando hay movilidad reducida, recuperación post-operatoria o dificultades para trasladarse. La cobertura y el plan se confirman tras la evaluación.</p>
            </details>
            <details>
              <summary>¿Cómo puedo agendar una cita?</summary>
              <p>Puedes <a href="https://wa.me/51920830776">escribirnos por WhatsApp</a> o enviarnos una solicitud desde la <a href="<?php echo esc_url(home_url('/contacto/')); ?>">página de contacto</a>. Cuéntanos qué necesitas y consulta los horarios disponibles. Tu cita queda coordinada cuando el equipo confirma el horario.</p>
            </details>
          </div>
        </div>
      </div>
    </section>

    <div class="site-section">
      <div class="container">
        <div class="row">
          <section class="tf-gallery" id="galeria" aria-labelledby="galeria-titulo">
            <div class="tf-gallery-header">
              <h2 id="galeria-titulo">Conoce nuestra atención</h2>
              <p>
              Momentos de nuestras sesiones y de la atención a nuestros pacientes en 
              terapia física y rehabilitación en Urb. El Álamo, Retablo – Comas.
              
            </p>
            </div>

            <div class="tf-gallery-grid" id="galeria-fotos">
              <figure class="tf-gallery-item">
              
                <button class="tf-gallery-open" type="button" aria-label="Ampliar fotografía"><img
                  src="<?php echo get_template_directory_uri(); ?>/assets/images/thumbs/servicio-thumb.jpg"
                  data-full="<?php echo get_template_directory_uri(); ?>/assets/images/servicio.webp"
                  alt="Terapia física para dolor lumbar en Therapy Flex, Urb. El Álamo, Comas"
                  loading="lazy"
                  width="420"
                  height="420"
                /></button>
                <figcaption class="tf-gallery-caption">
                  Terapia física en zona lumbar
                </figcaption>
              </figure>
              <figure class="tf-gallery-item">
                <button class="tf-gallery-open" type="button" aria-label="Ampliar fotografía"><img
                  src="<?php echo get_template_directory_uri(); ?>/assets/images/thumbs/ari-thumb.jpg"
                  data-full="<?php echo get_template_directory_uri(); ?>/assets/images/ari.jpg"
                  alt="Paciente de alta luego de rehabilitación física en Therapy Flex, Comas"
                  loading="lazy"
                  width="420"
                  height="745"
                /></button>
                <figcaption class="tf-gallery-caption">
                  Paciente de alta después de su rehabilitación
                </figcaption>
              </figure>
              <figure class="tf-gallery-item">
                <button class="tf-gallery-open" type="button" aria-label="Ampliar fotografía"><img
                  src="<?php echo get_template_directory_uri(); ?>/assets/images/thumbs/puncion-seca-thumb.jpg"
                  data-full="<?php echo get_template_directory_uri(); ?>/assets/images/puncion-seca.jpg"
                  alt="Aplicación de punción en Therapy Flex Retablo, Comas"
                  loading="lazy"
                  width="420"
                  height="560"
                /></button>
                <figcaption class="tf-gallery-caption">
                  Aplicación de punción seca
                </figcaption>
              </figure>
              <figure class="tf-gallery-item">
                <button class="tf-gallery-open" type="button" aria-label="Ampliar fotografía"><img
                  src="<?php echo get_template_directory_uri(); ?>/assets/images/thumbs/estiramiento-thumb.jpg"
                  data-full="<?php echo get_template_directory_uri(); ?>/assets/images/estiramiento.jpg"
                  alt="Ejercicios de fortalecimiento de gemelos en terapia física en Comas"
                  loading="lazy"
                  width="420"
                  height="560"
                /></button>
                <figcaption class="tf-gallery-caption">Ejercicios de fortalecimiento de gemelos</figcaption>
              </figure>
              <figure class="tf-gallery-item">
                <button class="tf-gallery-open" type="button" aria-label="Ampliar fotografía"><img
                  src="<?php echo get_template_directory_uri(); ?>/assets/images/thumbs/magento-thumb.jpg"
                  data-full="<?php echo get_template_directory_uri(); ?>/assets/images/magento.jpg"
                  alt="Sesión de magnetoterapia en centro de terapia física Therapy Flex, Comas"
                  loading="lazy"
                  width="420"
                  height="560"
                /></button>
                <figcaption class="tf-gallery-caption">
                  Magnetoterapia en sesión de rehabilitación
                </figcaption>
              </figure>
              <figure class="tf-gallery-item">
                <button class="tf-gallery-open" type="button" aria-label="Ampliar fotografía"><img
                  src="<?php echo get_template_directory_uri(); ?>/assets/images/thumbs/cliente-thumb.jpg"
                  data-full="<?php echo get_template_directory_uri(); ?>/assets/images/cliente.jpg"
                  alt="Paciente de alta luego de tratamiento de rehabilitación en Therapy Flex"
                  loading="lazy"
                  width="420"
                  height="745"
                /></button>
                <figcaption class="tf-gallery-caption">
                  Paciente de alta satisfecha con su tratamiento
                </figcaption>
              </figure>

              <figure class="tf-gallery-item">
                <button class="tf-gallery-open" type="button" aria-label="Ampliar fotografía"><img
                  src="<?php echo get_template_directory_uri(); ?>/assets/images/thumbs/abuela-thumb.jpg"
                  data-full="<?php echo get_template_directory_uri(); ?>/assets/images/abuela.jpg"
                  alt="Fisioterapia en adulto mayor en Urb. El Álamo, Comas"
                  loading="lazy"
                  width="420"
                  height="745"
                /></button>
                <figcaption class="tf-gallery-caption">
                  Fisioterapia en adulto mayor
                </figcaption>
              </figure>

              <figure class="tf-gallery-item">
                <button class="tf-gallery-open" type="button" aria-label="Ampliar fotografía"><img
                  src="<?php echo get_template_directory_uri(); ?>/assets/images/thumbs/ejercicio-pie-thumb.jpg"
                  data-full="<?php echo get_template_directory_uri(); ?>/assets/images/ejercicio-pie.jpg"
                  alt="Terapia de tobillo y pie para lesión en Therapy Flex Comas"
                  loading="lazy"
                  width="420"
                  height="745"
                /></button>
                <figcaption class="tf-gallery-caption">
                  Terapia en tobillo y pie
                </figcaption>
              </figure>


              <figure class="tf-gallery-item">
                <button class="tf-gallery-open" type="button" aria-label="Ampliar fotografía"><img
                  src="<?php echo get_template_directory_uri(); ?>/assets/images/thumbs/fractura-thumb.jpg"
                  data-full="<?php echo get_template_directory_uri(); ?>/assets/images/fractura.jpg"
                  alt="Fractura de tibia y peroné con rehabilitación exitosa"
                  loading="lazy"
                  width="420"
                  height="560"
                /></button>
                <figcaption class="tf-gallery-caption">
                  Fractura de tibia y peroné con rehabilitación exitosa
                </figcaption>
              </figure>

              <figure class="tf-gallery-item">
                <button class="tf-gallery-open" type="button" aria-label="Ampliar fotografía"><img
                  src="<?php echo get_template_directory_uri(); ?>/assets/images/thumbs/domicilio-thumb.jpg"
                  data-full="<?php echo get_template_directory_uri(); ?>/assets/images/domicilio.jpg"
                  alt="Terapia física a domicilio en Comas, Therapy Flex"
                  loading="lazy"
                  width="420"
                  height="744"
                /></button>
                <figcaption class="tf-gallery-caption">
                  Terapia física a domicilio para pacientes adulto mayor con movilidad reducida
                </figcaption>
              </figure>

              <figure class="tf-gallery-item">
                <button class="tf-gallery-open" type="button" aria-label="Ampliar fotografía"><img
                  src="<?php echo get_template_directory_uri(); ?>/assets/images/thumbs/descarga-thumb.jpg"
                  data-full="<?php echo get_template_directory_uri(); ?>/assets/images/descarga.jpg"
                  alt="Descarga muscular con pistola de masaje en Therapy Flex Comas"
                  loading="lazy"
                  width="420"
                  height="560"
                /></button>
                <figcaption class="tf-gallery-caption">
                  Descarga muscular con pistola de masaje
                </figcaption>
              </figure>

              <figure class="tf-gallery-item">
                <button class="tf-gallery-open" type="button" aria-label="Ampliar fotografía"><img
                  src="<?php echo get_template_directory_uri(); ?>/assets/images/thumbs/ubicacion-thumb.jpg"
                  data-full="<?php echo get_template_directory_uri(); ?>/assets/images/ubicacion.jpg"
                  alt="Ubicación de Therapy Flex en Urb. El Álamo, Retablo, Comas"
                  loading="lazy"
                  width="420"
                  height="745"
                /></button>
                <figcaption class="tf-gallery-caption">
                  Ubícanos en Urb. El Álamo, Retablo, Comas
                </figcaption>
              </figure>

              <!-- nuevo -->

              

              <figure class="tf-gallery-item">
                <button class="tf-gallery-open" type="button" aria-label="Ampliar fotografía"><img
                  src="<?php echo get_template_directory_uri(); ?>/assets/images/thumbs/descarga_run-thumb.jpg"
                  data-full="<?php echo get_template_directory_uri(); ?>/assets/images/descarga_run.jpg"
                  alt="Descarga muscular y fortalecimiento para corredor en Therapy Flex Comas"
                  loading="lazy"
                  width="420"
                  height="744"
                /></button>
                <figcaption class="tf-gallery-caption">
                  Sesión de descarga muscular y fortalecimiento para corredor
                </figcaption>
              </figure>

              <figure class="tf-gallery-item">
                <button class="tf-gallery-open" type="button" aria-label="Ampliar fotografía"><img
                  src="<?php echo get_template_directory_uri(); ?>/assets/images/thumbs/fractura_maleolo-thumb.jpg"
                  data-full="<?php echo get_template_directory_uri(); ?>/assets/images/fractura_maleolo.jpg"
                  alt="Rehabilitación de fractura de maléolo en Therapy Flex Comas"
                  loading="lazy"
                  width="420"
                  height="744"
                /></button>
                <figcaption class="tf-gallery-caption">
                  Fractura de maléolo con rehabilitación exitosa en Therapy Flex Comas
                </figcaption>
              </figure>

              <figure class="tf-gallery-item">
                <button class="tf-gallery-open" type="button" aria-label="Ampliar fotografía"><img
                  src="<?php echo get_template_directory_uri(); ?>/assets/images/thumbs/masaje-thumb.jpg"
                  data-full="<?php echo get_template_directory_uri(); ?>/assets/images/masaje.jpg"
                  alt="Masaje terapéutico para tensión cervical en Therapy Flex Comas"
                  loading="lazy"
                  width="420"
                  height="560"
                /></button>
                <figcaption class="tf-gallery-caption">
                  Masaje terapéutico para aliviar tensión muscular en zona cervical
                </figcaption>
              </figure>

              <figure class="tf-gallery-item">
                <button class="tf-gallery-open" type="button" aria-label="Ampliar fotografía"><img
                  src="<?php echo get_template_directory_uri(); ?>/assets/images/thumbs/fortalecimiento-thumb.jpg"
                  data-full="<?php echo get_template_directory_uri(); ?>/assets/images/fortalecimiento.jpg"
                  alt="Fortalecimiento de cuádriceps para rehabilitación de rodilla en Therapy Flex Comas"
                  loading="lazy"
                  width="420"
                  height="237"
                /></button>
                <figcaption class="tf-gallery-caption">
                  Fortalecimiento de cuádriceps para rehabilitación de rodilla.
                </figcaption>
              </figure>

             

            </div>
            <div class="tf-gallery-actions"><button class="tf-gallery-toggle" type="button" aria-expanded="false" aria-controls="galeria-fotos" hidden>Ver más fotos</button></div>
          </section>

          <!-- Lightbox -->
          <dialog class="tf-lightbox" id="tfLightbox" aria-label="Galería de TherapyFlex">
            <button class="tf-lightbox-close" id="tfLightboxClose" aria-label="Cerrar imagen ampliada">&times;</button>
            <button class="tf-lightbox-prev" id="tfPrev" aria-label="Ver imagen anterior">&#10094;</button>
            <figure class="tf-lightbox-content">
              <p id="tfLightboxCounter" aria-live="polite" aria-atomic="true"></p>
              <img alt="" id="tfLightboxImage" />
              <figcaption id="tfLightboxCaption"></figcaption>
            </figure>
            <button class="tf-lightbox-next" id="tfNext" aria-label="Ver imagen siguiente">&#10095;</button>
          </dialog>

        </div>
      </div>
    </div>

    <div  id="contacto"  class="site-section section-mapa pb-7">
      <div class="container">
        <div class="row mb-4">
          <div class="col-md-12 text-center">
            <h2 class="site-section-heading text-center font-secondary">Visitanos en Comas</h2>
            <p class="text-center mb-5">Nos ubicamos en la espalda de la pollería Gios, a media cuadra de la Universidad San Martín.</p>
          </div>
        </div>
        <div class="row">

          <div class="col-12 col-md-8 ">
            <iframe title="Mapa de Therapy Flex en Comas" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3903.7156287004145!2d-77.06509762313993!3d-11.92486773964676!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9105d186e03e91c3%3A0xf7003b3439dd14a4!2sTherapy%20Flex!5e0!3m2!1ses-419!2spe!4v1753071847486!5m2!1ses-419!2spe" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
          <div class="col-12 col-md-4 mt-4">
            <h2 class="h5 font-weight-bold">Contáctanos...</h2>
            <p><span class="icon icon-phone"></span> 920 830 776</p>
            <p><span class="icon icon-envelope"></span> contacto@therapyflex.pe</p>
            <p><span class="icon icon-map"></span> Av Trapiche, Mz E2 Lt 26, calle 24. Urb El Alamo</p>
            <p><span class="icon icon-map"></span> Atención en 2do Piso</p>
            <p><span class="icon icon-clock-o"></span> Lunes – Viernes: 9:00 a.m. – 7:00 p.m.</p>
            <p><span class="icon icon-clock-o"></span> Sábado: 8:00 a.m. – 4:00 p.m.</p>
            <a class="btn btn-primary btn-pill mt-4"
              href="https://wa.me/51920830776?text=Hola%20👋%20Vengo%20de%20la%20web%20de%20Therapy%20Flex%20y%20deseo%20agendar%20una%20cita%20de%20terapia%20física"
              onclick="fbq('trackCustom', 'WhatsAppClick', {ubicacion: 'seccion_contacto'});"
              role="button">
                <span><span class="icon-whatsapp"></span> AGENDA TU CITA</span>
            </a>
          </div>
        </div>
      </div>
    </div>

    <div class="block-cta-1 primary-overlay" style="background-image: url(<?php echo get_template_directory_uri(); ?>/assets/images/hero_bg_2.webp);">
      <div class="container">
        <div class="row align-items-center justify-content-between">
          <div class="col-lg-7 mb-4 mb-lg-0">
            <h2 class="mb-3 mt-0 text-white">Da el primer paso: solicita tu evaluación</h2>
            <p class="mb-0 text-white lead">Cuéntanos qué atención buscas y coordina tu visita en Comas.</p>
            <p class="mb-0 text-white lead">Consulta la tarifa y la disponibilidad con nuestro equipo.</p>
          </div>
          <div class="col-lg-4">
            <p class="mb-0">
              <a href="<?php echo esc_url(home_url('/contacto')); ?>" class="btn btn-outline-white text-white btn-md btn-pill px-5 font-weight-bold btn-block">Contáctanos</a>
            </p>
          </div>
        </div>
      </div>
    </div>
               
</main>

<?php get_footer(); ?>
