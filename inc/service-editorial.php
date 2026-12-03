<?php
/** Textos de orientación y presentación para los servicios prioritarios. */
defined('ABSPATH') || exit;

function therapyflex_get_service_editorial($post_id = 0) {
    $post_id = $post_id ?: get_queried_object_id();
    if ('page' !== get_post_type($post_id)) {
        return array();
    }

    $services = array(
        'terapia-fisica-y-rehabilitacion' => array(
            'heading' => 'Terapia física y rehabilitación en Comas',
            'intro_heading' => 'Atención para tus necesidades de movimiento',
            'lead' => 'Consulta por tu atención en Therapy Flex, Urb. El Álamo. Cuéntanos qué actividad te cuesta realizar y coordina una evaluación de terapia física.',
            'description' => 'Terapia física y rehabilitación en Comas, Urb. El Álamo. Conoce la atención de Therapy Flex y solicita una evaluación por WhatsApp.',
            'summary' => 'Evaluación de terapia física para orientar tu rehabilitación y las actividades que necesitas recuperar. Atención en Urb. El Álamo, Comas.',
            'message' => 'Hola, deseo solicitar una evaluación de terapia física y rehabilitación en Therapy Flex Comas. ¿Qué disponibilidad tienen y cuál es la tarifa?',
        ),
        'fisioterapia-deportiva' => array(
            'heading' => 'Fisioterapia deportiva en Comas',
            'intro_heading' => 'Orientación para quienes practican deporte',
            'lead' => 'Si entrenas o practicas deporte y buscas atención de fisioterapia, consulta en Therapy Flex. Estamos en Urb. El Álamo, Comas; coordina una evaluación antes de tu visita.',
            'description' => 'Fisioterapia deportiva en Comas para personas que entrenan o practican deporte. Conoce Therapy Flex en El Álamo y solicita una evaluación.',
            'summary' => 'Atención de fisioterapia para deportistas y personas que entrenan. Consulta tu evaluación y disponibilidad en nuestra sede de Comas.',
            'message' => 'Hola, practico deporte y deseo consultar por fisioterapia deportiva en Therapy Flex Comas. ¿Cómo coordino una evaluación y cuál es la tarifa?',
        ),
        'descarga-muscular' => array(
            'heading' => 'Descarga muscular en Comas',
            'intro_heading' => 'Conoce el servicio de descarga muscular',
            'lead' => 'Consulta la atención de descarga muscular en Therapy Flex, Urb. El Álamo. Antes de coordinar, confirma con el equipo el precio, la duración y qué incluye la sesión.',
            'description' => 'Descarga muscular en Comas, Urb. El Álamo. Consulta precio, duración y qué incluye la sesión en Therapy Flex. Coordina tu atención por WhatsApp.',
            'summary' => 'Consulta por descarga muscular en Comas. Confirma la tarifa, la duración y lo que incluye tu sesión antes de coordinar la visita.',
            'message' => 'Hola, deseo consultar el precio, la duración y qué incluye la sesión de descarga muscular en Therapy Flex Comas.',
        ),
    );

    $slug = get_post_field('post_name', $post_id);
    return $services[$slug] ?? array();
}

function therapyflex_get_service_enquiry_url($copy) {
    return 'https://wa.me/51920830776?' . http_build_query(array('text' => $copy['message']), '', '&', PHP_QUERY_RFC3986);
}
