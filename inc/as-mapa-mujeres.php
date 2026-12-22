<?php
// ============================================================================
// Mapas interactivos por departamento (jVectorMap co_merc).
// - as_mapa_mujeres(): datos fijos de la tabla mujeresatendidas (página Mujeres).
// - as_mapa_proyecto(): datos propios del bloque de plantilla (JSON en datos).
// RA01: en celular el mapa ocupa el ancho disponible y la tarjeta del
// departamento va debajo del mapa, sin superponerse (CSS en ajustes-2026.css).
// ============================================================================
if (!function_exists('as_mapa_mujeres')) {

function as_mapa_mujeres($db, $id = 'map', $titulo = '') {
	$id = preg_replace('/[^a-zA-Z0-9_\-]/', '', (string)$id);
	$codigos = array();
	$rs = @$db->Execute("SELECT departamentos.codigo FROM mujeresatendidas LEFT JOIN departamentos ON departamentos.id=mujeresatendidas.departamento_id WHERE mujeresatendidas.estado=1");
	while ($rs && !$rs->EOF) {
		$c = trim((string)$rs->fields['codigo']);
		if (preg_match('/^[A-Za-z0-9\-]+$/', $c)) $codigos[$c] = '#8C6DFF';
		$rs->MoveNext();
	}
	$t = trim(html_entity_decode((string)$titulo, ENT_QUOTES, 'UTF-8'));
	?>
<div class="as-mapa-m" data-mapa="<?php echo $id; ?>">
	<?php if ($t !== '') { ?><h3 class="as-mapa-m__titulo"><?php echo htmlspecialchars($t, ENT_QUOTES, 'UTF-8'); ?></h3><?php } ?>
	<div class="mapa-interac as-mapa-m__cont">
		<p class="as-mapa-m__ayuda">Toque o haga clic en un departamento para ver el dato.</p>
		<div class="as-mapa-m__mapa" id="<?php echo $id; ?>"></div>
		<div class="box-mapa box-mapa2 as-mapa-m__tarjeta" style="display:none" aria-live="polite">
			<h3 class="textgrandcollp morado text-left as-mapa-m__depto">Meta</h3>
			<ul class="list-bloque">
				<li>
					<img src="/assets/img/pnfh/cf7.png" class="img-fluid iconomap" alt="">
					<div class="btextmap"><p><strong class="as-mapa-m__valor"></strong></p><span>Mujeres atendidas</span></div>
				</li>
			</ul>
		</div>
	</div>
</div>
<script>
$(function () {
	var $c = $('[data-mapa="<?php echo $id; ?>"]');
	if (!$.fn.vectorMap || !$c.length) return;
	$('#<?php echo $id; ?>').vectorMap({
		map: 'co_merc',
		series: { regions: [{ values: <?php echo json_encode((object)$codigos); ?>, attribute: 'fill' }] },
		onRegionClick: function (event, code) {
			$.ajax({
				type: 'POST',
				url: '/traermujeresatendidas.php',
				data: { codigo: code },
				success: function (datos) {
					if (datos === 'na') return;
					var arr = String(datos).split('&');
					$c.find('.as-mapa-m__tarjeta').show();
					$c.find('.as-mapa-m__valor').text(arr[0]);
					$c.find('.as-mapa-m__depto').text(arr[4]);
				}
			});
		}
	});
});
</script>
<?php
}

// Mapa con datos propios del bloque de plantilla (JSON embebido, sin AJAX a Mujeres).
// $datos: array('etiqueta' => string, 'color_default' => '#HEX', 'color_fondo' => '#HEX', 'color_tarjeta' => '#HEX',
// 'departamentos' => array(array('codigo'=>, 'valor'=>, 'color'=>)))
function as_mapa_proyecto($id, $titulo, $datos) {
	$id = preg_replace('/[^a-zA-Z0-9_\-]/', '', (string)$id);
	$etiqueta = trim(isset($datos['etiqueta']) ? (string)$datos['etiqueta'] : 'Dato');
	if ($etiqueta === '') $etiqueta = 'Dato';
	$colorDef = preg_match('/^#[0-9a-fA-F]{6}$/', isset($datos['color_default']) ? $datos['color_default'] : '') ? strtoupper($datos['color_default']) : '#00A0A6';
	// Fondo del mapa y tarjeta (título del departamento + línea superior, mismo tono)
	$colorFondo = preg_match('/^#[0-9a-fA-F]{6}$/', isset($datos['color_fondo']) ? $datos['color_fondo'] : '') ? strtoupper($datos['color_fondo']) : '#05C9CF';
	$colorTarjeta = preg_match('/^#[0-9a-fA-F]{6}$/', isset($datos['color_tarjeta']) ? $datos['color_tarjeta'] : '') ? strtoupper($datos['color_tarjeta']) : '#8C6DFF';
	$deptos = isset($datos['departamentos']) && is_array($datos['departamentos']) ? $datos['departamentos'] : array();

	$colores = array();
	$valores = array();
	foreach ($deptos as $d) {
		$c = trim(isset($d['codigo']) ? (string)$d['codigo'] : '');
		if (!preg_match('/^[A-Za-z0-9\-]+$/', $c)) continue;
		$v = trim(isset($d['valor']) ? (string)$d['valor'] : '');
		if ($v === '') continue;
		$col = preg_match('/^#[0-9a-fA-F]{6}$/', isset($d['color']) ? $d['color'] : '') ? strtoupper($d['color']) : $colorDef;
		$colores[$c] = $col;
		$valores[$c] = $v;
	}
	if (!$valores) return '';

	$t = trim(html_entity_decode((string)$titulo, ENT_QUOTES, 'UTF-8'));
	$jsonValores = json_encode($valores, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);
	$jsonColores = json_encode((object)$colores);
	?>
<div class="as-mapa-m as-mapa-m--proyecto" data-mapa="<?php echo $id; ?>" style="--mapa-fondo:<?php echo $colorFondo; ?>;--mapa-tarjeta:<?php echo $colorTarjeta; ?>">
	<?php if ($t !== '') { ?><h3 class="as-mapa-m__titulo"><?php echo htmlspecialchars($t, ENT_QUOTES, 'UTF-8'); ?></h3><?php } ?>
	<div class="mapa-interac as-mapa-m__cont">
		<p class="as-mapa-m__ayuda">Toque o haga clic en un departamento para ver el dato.</p>
		<div class="as-mapa-m__mapa" id="<?php echo $id; ?>"></div>
		<div class="box-mapa box-mapa2 as-mapa-m__tarjeta" style="display:none" aria-live="polite">
			<h3 class="textgrandcollp morado text-left as-mapa-m__depto"></h3>
			<ul class="list-bloque">
				<li>
					<img src="/assets/img/pnfh/cf7.png" class="img-fluid iconomap" alt="">
					<div class="btextmap"><p><strong class="as-mapa-m__valor"></strong></p><span class="as-mapa-m__etiqueta"><?php echo htmlspecialchars($etiqueta, ENT_QUOTES, 'UTF-8'); ?></span></div>
				</li>
			</ul>
		</div>
	</div>
</div>
<script>
$(function () {
	var $c = $('[data-mapa="<?php echo $id; ?>"]');
	if (!$.fn.vectorMap || !$c.length) return;
	var valores = <?php echo $jsonValores; ?>;
	$('#<?php echo $id; ?>').vectorMap({
		map: 'co_merc',
		series: { regions: [{ values: <?php echo $jsonColores; ?>, attribute: 'fill' }] },
		onRegionClick: function (event, code) {
			if (!valores[code]) { $c.find('.as-mapa-m__tarjeta').hide(); return; }
			$c.find('.as-mapa-m__tarjeta').show();
			$c.find('.as-mapa-m__valor').text(valores[code]);
			// Nombre del departamento: lo toma del mapa (region name) o cae al código
			var map = $('#<?php echo $id; ?>').vectorMap('get', 'mapObject');
			var nombre = (map && map.getRegionName) ? map.getRegionName(code) : code;
			$c.find('.as-mapa-m__depto').text(nombre || code);
		}
	});
});
</script>
<?php
	return true;
}

}
