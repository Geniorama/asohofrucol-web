<?php
// ============================================================================
// A·AS-8 · G14 · Cambio de las URLs actuales a la plantilla de proyectos.
// Mientras el cliente valida, las URLs viejas siguen con su página de siempre.
// - Vista previa sin activar nada: añadir ?vista=plantilla a la URL vieja
//   (ej. /proyecto?vista=plantilla).
// - Activar el cambio: poner true en la página correspondiente.
// ============================================================================
if (!isset($AS_PP_REEMPLAZOS)) {
	$AS_PP_REEMPLAZOS = array(
		'proyectos'                  => false, // /proyecto
		'pnfh'                       => false, // /pnfh
		'somos-agricultura-tropical' => false, // /somos-agricultura-tropical
	);
}

function as_pp_reemplazo($slug) {
	global $AS_PP_REEMPLAZOS;
	if (isset($_GET['vista']) && $_GET['vista'] === 'plantilla') return true;
	return !empty($AS_PP_REEMPLAZOS[$slug]);
}
