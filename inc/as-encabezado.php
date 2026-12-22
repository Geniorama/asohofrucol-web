<?php
// A·AS-17 (AD03): color de fondo del encabezado propio de cada noticia o evento.
// Columna color_encabezado (sql/2026-12-color-encabezado.sql). Vacío o inválido = color de la sección.
function as_encabezado_color($valor) {
	$valor = trim((string) $valor);
	if (!preg_match('/^#[0-9a-fA-F]{6}$/', $valor)) return array('estilo' => '', 'clase' => '');

	// Luminancia relativa (WCAG): se elige texto negro o blanco, el que más contraste dé.
	$l = 0;
	foreach (array(1 => 0.2126, 3 => 0.7152, 5 => 0.0722) as $pos => $peso) {
		$c = hexdec(substr($valor, $pos, 2)) / 255;
		$l += $peso * ($c <= 0.03928 ? $c / 12.92 : pow(($c + 0.055) / 1.055, 2.4));
	}
	$textoNegro = ($l + 0.05) / 0.05 >= 1.05 / ($l + 0.05);

	return array(
		'estilo' => ' style="background-color:' . $valor . ' !important"',
		'clase'  => ' as-encabezado ' . ($textoNegro ? 'as-encabezado--claro' : 'as-encabezado--oscuro'),
	);
}
