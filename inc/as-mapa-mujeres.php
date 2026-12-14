<?php
// ============================================================================
// Mapa de mujeres atendidas por departamento (antes solo en mujeres.php).
// Componente reutilizable: lo usan /mujeres y la plantilla de proyectos (G14).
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

}
