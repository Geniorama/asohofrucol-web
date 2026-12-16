<?php
// ============================================================================
// Estructura de URL aprobada por Ekon 7 (14 dic 2026, hoja "Estructura general URLs").
// Se usa desde config.php (antes de definir CURRENT_PAGE) y no necesita BD.
//
//   /fnfh                     -> inicio en contexto FNFH (home.php)
//   /fnfh/quienes-somos       -> Quiénes somos del Fondo (fnfh.php)
//   /fnfh/<página>            -> <página>.php en contexto FNFH
//   /administrador-fondo      -> Administrador del Fondo (quienes-somos.php)
//   /<página>                 -> <página>.php (contexto ASOHOFRUCOL o el que traiga la cookie)
//
// Las redirecciones de URL viejas y el contexto activo se resuelven en inc/as-navegacion.php.
// ============================================================================

if (!function_exists('as_rutas_analizar')) {

	// URL pública (sin prefijo) -> archivo, y al revés
	function as_rutas_alias($contexto) {
		return $contexto === 'fnfh'
			? array('quienes-somos' => 'fnfh', 'administrador-fondo' => 'quienes-somos')
			: array('administrador-fondo' => 'quienes-somos');
	}

	// Ruta de la petición ('/fnfh/recaudo/') -> datos de la página
	function as_rutas_analizar($ruta) {
		$ruta = (string)$ruta;
		$segs = array_values(array_filter(explode('/', $ruta), 'strlen'));
		$prefijo = isset($segs[0]) && strtolower($segs[0]) === 'fnfh';
		$slug = $prefijo ? (isset($segs[1]) ? $segs[1] : '') : (isset($segs[0]) ? $segs[0] : '');
		$slugMin = strtolower($slug);
		if ($slugMin === '' || $slugMin === 'index' || $slugMin === 'home') {
			$pagina = 'home';
		} else {
			$alias = as_rutas_alias($prefijo ? 'fnfh' : 'asohofrucol');
			$pagina = isset($alias[$slugMin]) ? $alias[$slugMin] : $slug;
		}
		return array(
			'fnfh'    => $prefijo,      // la URL trae el prefijo /fnfh
			'pagina'  => $pagina,       // nombre del archivo sin .php
			'segs'    => count($segs),  // segmentos de la ruta (para <base> y normalizar)
		);
	}
}
