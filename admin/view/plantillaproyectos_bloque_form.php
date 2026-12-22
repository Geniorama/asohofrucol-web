<?php
// A·AS-8 · G14: formulario de un componente de la página de proyecto (campos según el tipo)
if(!function_exists("pp_v")){ function pp_v($t){ return htmlspecialchars(html_entity_decode((string)$t, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8'); } }
if(!function_exists("pp_d")){ function pp_d($d, $k, $def = ''){ return isset($d[$k]) && !is_array($d[$k]) ? (string)$d[$k] : $def; } }
$esNuevo = empty($sale['id']);
$pid = (int)$pagina['id'];
$tipoNombre = isset($tipos[$tipo]) ? $tipos[$tipo] : $tipo;
$conImagen = in_array($tipo, array('seccion', 'imagen_texto', 'imagen', 'frase'), true);
$conContenido = in_array($tipo, array('seccion', 'texto', 'imagen_texto', 'grafica', 'powerbi'), true);
$conAncho = !in_array($tipo, array('seccion', 'frase', 'modulo', 'mapa'), true);
$colorBloque = as_pp_color($sale['color']);
?>
<h4><?php echo ($esNuevo ? __("Nuevo componente") : __("Editar componente")) . ': ' . pp_v($tipoNombre); ?></h4>
<p class="text-muted"><?php echo __("Página"); ?>: <strong><?php echo pp_v($pagina['titulo']); ?></strong></p>

<form class="form-horizontal" method="post" enctype="multipart/form-data" action="<?php echo PATO; ?>plantillaproyectos/bloque_guardar/<?php echo $pid; ?>/<?php echo (int)$sale['id']; ?>/">
<input type="hidden" name="tipo" value="<?php echo pp_v($tipo); ?>">
<div class="row"><div class="col-12">&nbsp;</div></div>

<div class="form-group row">
	<label for="titulo" class="col-3"><?php echo $tipo === 'seccion' ? __("Título de la sección") : __("Título (opcional)"); ?></label>
	<div class="col-7"><input id="titulo" name="titulo" type="text" maxlength="300" value="<?php echo pp_v($sale['titulo']); ?>" class="form-control"<?php if($tipo === 'seccion') echo ' required'; ?>></div>
</div>

<?php if($conAncho){ ?>
<div class="form-group row">
	<label for="ancho" class="col-3"><?php echo __("Ancho"); ?></label>
	<div class="col-4">
		<select id="ancho" name="ancho" class="form-control">
			<?php foreach(array('completo' => __("Completo (1 columna)"), 'mitad' => __("Mitad (2 columnas)"), 'tercio' => __("Tercio (3 columnas)")) as $k => $n){ ?>
			<option value="<?php echo $k; ?>"<?php if(trim($sale['ancho']) === $k) echo ' selected'; ?>><?php echo $n; ?></option>
			<?php } ?>
		</select>
	</div>
	<div class="col-4"><small class="form-text text-muted"><?php echo __("Componentes seguidos con el mismo ancho se ubican lado a lado."); ?></small></div>
</div>
<?php } ?>

<?php if($tipo === 'seccion'){ ?>
<div class="form-group row">
	<label class="col-3"><?php echo __("Menú interno"); ?></label>
	<div class="col-7">
		<div class="custom-control custom-checkbox"><input type="checkbox" class="custom-control-input" id="en_menu" name="en_menu" value="1"<?php if(!empty($sale['en_menu'])) echo ' checked'; ?>><label class="custom-control-label" for="en_menu"><?php echo __("Mostrar esta sección en el menú interno"); ?></label></div>
		<input id="menu_texto" name="menu_texto" type="text" maxlength="100" value="<?php echo pp_v($sale['menu_texto']); ?>" class="form-control mt-2" placeholder="<?php echo __("Texto corto en el menú (si se deja vacío, usa el título)"); ?>">
	</div>
</div>
<?php } ?>

<?php if($tipo === 'imagen_texto'){ $pos = pp_d($d, 'posicion', 'arriba'); ?>
<div class="form-group row">
	<label for="posicion" class="col-3"><?php echo __("Posición de la imagen"); ?></label>
	<div class="col-4">
		<select id="posicion" name="posicion" class="form-control">
			<?php foreach(array('arriba' => __("Arriba del texto (tarjeta)"), 'icono' => __("Ícono pequeño arriba del título"), 'izquierda' => __("A la izquierda"), 'derecha' => __("A la derecha")) as $k => $n){ ?>
			<option value="<?php echo $k; ?>"<?php if($pos === $k) echo ' selected'; ?>><?php echo $n; ?></option>
			<?php } ?>
		</select>
	</div>
</div>
<?php } ?>

<?php if($conImagen){ $img = trim((string)$sale['imagen']); ?>
<div class="form-group row">
	<label for="imagen" class="col-3"><?php echo $tipo === 'seccion' ? __("Ícono de la sección") : ($tipo === 'frase' ? __("Imagen al lado de la frase") : __("Imagen")); ?></label>
	<div class="col-5">
		<input type="file" id="imagen" name="imagen" accept=".png,.svg,.jpg,.jpeg,.webp,.gif"<?php if($tipo === 'imagen' && $img === '') echo ' required'; ?>>
		<small class="form-text text-muted"><?php echo $tipo === 'seccion' ? __("Opcional. Si no hay ícono se muestran las iniciales del título.") : __("JPG, PNG, WEBP, GIF o SVG. Máximo 15 MB."); ?></small>
		<?php if($img !== '' && $tipo !== 'imagen'){ ?><div class="custom-control custom-checkbox mt-2"><input type="checkbox" class="custom-control-input" id="quitar_imagen" name="quitar_imagen" value="1"><label class="custom-control-label" for="quitar_imagen"><?php echo __("Quitar la imagen actual"); ?></label></div><?php } ?>
	</div>
	<div class="col-2"><?php if($img !== ''){ ?><img src="<?php echo pp_v($img); ?>" alt="" style="max-height:70px;max-width:100%;"><?php } ?></div>
</div>
<?php if($tipo !== 'seccion'){ ?>
<div class="form-group row">
	<label for="alt" class="col-3"><?php echo __("Texto alternativo de la imagen"); ?></label>
	<div class="col-7"><input id="alt" name="alt" type="text" maxlength="300" value="<?php echo pp_v($sale['alt']); ?>" class="form-control">
	<small class="form-text text-muted"><?php echo __("Describe la imagen para lectores de pantalla."); ?></small></div>
</div>
<?php } ?>
<?php } ?>

<?php if($tipo === 'seccion'){ $foto = pp_d($d, 'foto'); ?>
<div class="form-group row">
	<label for="foto" class="col-3"><?php echo __("Foto al lado del texto"); ?></label>
	<div class="col-5">
		<input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png,.webp">
		<small class="form-text text-muted"><?php echo __("Opcional. Se muestra a la derecha del texto de la sección."); ?></small>
		<?php if($foto !== ''){ ?><div class="custom-control custom-checkbox mt-2"><input type="checkbox" class="custom-control-input" id="quitar_foto" name="quitar_foto" value="1"><label class="custom-control-label" for="quitar_foto"><?php echo __("Quitar la foto actual"); ?></label></div><?php } ?>
		<input id="foto_alt" name="foto_alt" type="text" maxlength="300" value="<?php echo pp_v(pp_d($d, 'foto_alt')); ?>" class="form-control mt-2" placeholder="<?php echo __("Texto alternativo de la foto"); ?>">
	</div>
	<div class="col-2"><?php if($foto !== ''){ ?><img src="<?php echo pp_v($foto); ?>" alt="" style="max-height:70px;max-width:100%;"><?php } ?></div>
</div>
<?php } ?>

<?php if($tipo === 'frase'){ ?>
<div class="form-group row">
	<label for="frase" class="col-3"><?php echo __("Frase"); ?></label>
	<div class="col-7"><input id="frase" name="frase" type="text" maxlength="600" value="<?php echo pp_v(pp_d($d, 'frase')); ?>" class="form-control" required></div>
</div>
<div class="form-group row">
	<label for="autor" class="col-3"><?php echo __("Autor y cargo"); ?></label>
	<div class="col-7"><div class="form-row">
		<div class="col-6"><input id="autor" name="autor" type="text" maxlength="150" value="<?php echo pp_v(pp_d($d, 'autor')); ?>" class="form-control" placeholder="<?php echo __("Nombre"); ?>"></div>
		<div class="col-6"><input id="cargo" name="cargo" type="text" maxlength="200" value="<?php echo pp_v(pp_d($d, 'cargo')); ?>" class="form-control" placeholder="<?php echo __("Cargo o lugar"); ?>"></div>
	</div></div>
</div>
<?php } ?>

<?php if($tipo === 'grafica'){
	$gt = pp_d($d, 'tipo', 'barras');
	$series = isset($d['series']) && is_array($d['series']) ? $d['series'] : array();
	$filas = isset($d['filas']) && is_array($d['filas']) ? $d['filas'] : array();
	$nFilas = max(12, count($filas) + 3);
?>
<div class="form-group row">
	<label for="g_tipo" class="col-3"><?php echo __("Tipo de gráfica"); ?></label>
	<div class="col-4">
		<select id="g_tipo" name="g_tipo" class="form-control">
			<?php foreach(array('barras' => __("Barras verticales"), 'barras_h' => __("Barras horizontales"), 'barras_apiladas' => __("Barras apiladas"), 'linea' => __("Línea"), 'area' => __("Área"), 'radar' => __("Radar"), 'polar' => __("Área polar"), 'pastel' => __("Pastel"), 'dona' => __("Dona (usa solo la serie 1)")) as $k => $n){ ?>
			<option value="<?php echo $k; ?>"<?php if($gt === $k) echo ' selected'; ?>><?php echo $n; ?></option>
			<?php } ?>
		</select>
	</div>
</div>
<div class="form-group row">
	<label class="col-3"><?php echo __("Series"); ?></label>
	<div class="col-7">
		<?php for($k = 0; $k < 3; $k++){ $s = isset($series[$k]) && is_array($series[$k]) ? $series[$k] : array(); $sc = as_pp_color(pp_d($s, 'color')); ?>
		<div class="form-row mb-1 align-items-center">
			<div class="col-6"><input name="serie_nombre[<?php echo $k; ?>]" type="text" maxlength="80" value="<?php echo pp_v(pp_d($s, 'nombre')); ?>" class="form-control form-control-sm" placeholder="<?php echo __("Serie") . ' ' . ($k + 1) . ($k ? ' ' . __("(opcional)") : ''); ?>"></div>
			<div class="col-3"><div class="custom-control custom-checkbox"><input type="checkbox" class="custom-control-input" id="serie_usar_color_<?php echo $k; ?>" name="serie_usar_color[<?php echo $k; ?>]" value="1"<?php if($sc !== '') echo ' checked'; ?>><label class="custom-control-label small" for="serie_usar_color_<?php echo $k; ?>"><?php echo __("Color propio"); ?></label></div></div>
			<div class="col-3"><input name="serie_color[<?php echo $k; ?>]" type="color" value="<?php echo pp_v($sc !== '' ? $sc : '#00A0A6'); ?>" class="form-control form-control-sm" style="height:32px"></div>
		</div>
		<?php } ?>
		<small class="form-text text-muted"><?php echo __("Con una sola serie sin nombre no se muestra leyenda. Barras agrupadas: llene 2 o 3 series."); ?></small>
	</div>
</div>
<div class="form-group row">
	<label class="col-3"><?php echo __("Datos"); ?></label>
	<div class="col-9">
		<div class="form-row small text-muted mb-1">
			<div class="col-3"><?php echo __("Etiqueta"); ?></div><div class="col-2"><?php echo __("Serie 1"); ?></div><div class="col-2"><?php echo __("Serie 2"); ?></div><div class="col-2"><?php echo __("Serie 3"); ?></div><div class="col-3"><?php echo __("Color de la barra o porción"); ?></div>
		</div>
		<?php for($i = 0; $i < $nFilas; $i++){ $f = isset($filas[$i]) && is_array($filas[$i]) ? $filas[$i] : array(); $vals = isset($f['valores']) && is_array($f['valores']) ? $f['valores'] : array(); $fc = as_pp_color(pp_d($f, 'color')); ?>
		<div class="form-row mb-1 align-items-center">
			<div class="col-3"><input name="fila_etiqueta[<?php echo $i; ?>]" type="text" maxlength="80" value="<?php echo pp_v(pp_d($f, 'etiqueta')); ?>" class="form-control form-control-sm"></div>
			<?php for($k = 0; $k < 3; $k++){ ?>
			<div class="col-2"><input name="fila_valor[<?php echo $k; ?>][<?php echo $i; ?>]" type="text" inputmode="decimal" maxlength="30" value="<?php echo pp_v(isset($vals[$k]) ? $vals[$k] : ''); ?>" class="form-control form-control-sm"></div>
			<?php } ?>
			<div class="col-1"><div class="custom-control custom-checkbox"><input type="checkbox" class="custom-control-input" id="fila_usar_color_<?php echo $i; ?>" name="fila_usar_color[<?php echo $i; ?>]" value="1"<?php if($fc !== '') echo ' checked'; ?>><label class="custom-control-label" for="fila_usar_color_<?php echo $i; ?>"><span class="sr-only"><?php echo __("Color propio"); ?></span></label></div></div>
			<div class="col-2"><input name="fila_color[<?php echo $i; ?>]" type="color" value="<?php echo pp_v($fc !== '' ? $fc : '#00A0A6'); ?>" class="form-control form-control-sm" style="height:32px"></div>
		</div>
		<?php } ?>
		<small class="form-text text-muted"><?php echo __("Los valores admiten decimales con coma o punto (12,5 o 12.5) y se muestran tal cual, sin redondear. Las filas vacías se ignoran. Guarde para tener más filas."); ?></small>
	</div>
</div>
<?php } ?>

<?php if($tipo === 'powerbi'){
	$enl = isset($d['enlaces']) && is_array($d['enlaces']) ? $d['enlaces'] : array();
	$nEnl = max(4, count($enl) + 1);
?>
<div class="form-group row">
	<label class="col-3"><?php echo __("Tableros de Power BI"); ?></label>
	<div class="col-7">
		<?php for($i = 0; $i < $nEnl; $i++){ $e = isset($enl[$i]) && is_array($enl[$i]) ? $enl[$i] : array(); ?>
		<div class="form-row mb-1">
			<div class="col-4"><input name="pbi_titulo[<?php echo $i; ?>]" type="text" maxlength="150" value="<?php echo pp_v(pp_d($e, 'titulo')); ?>" class="form-control form-control-sm" placeholder="<?php echo __("Título"); ?>"></div>
			<div class="col-8"><input name="pbi_url[<?php echo $i; ?>]" type="url" maxlength="1000" value="<?php echo pp_v(pp_d($e, 'url')); ?>" class="form-control form-control-sm" placeholder="https://app.powerbi.com/view?r=..."></div>
		</div>
		<?php } ?>
		<small class="form-text text-muted"><?php echo __("Use el enlace de \"Publicar en la web\" de Power BI. Solo se aceptan direcciones https://app.powerbi.com/."); ?></small>
	</div>
</div>
<?php } ?>

<?php if($tipo === 'mapa'){
	$etiqueta = pp_d($d, 'etiqueta', 'Dato');
	$colorDef = as_pp_color(pp_d($d, 'color_default'), '#00A0A6');
	$colorFondo = as_pp_color(pp_d($d, 'color_fondo'), $colorBloque !== '' ? $colorBloque : '#05C9CF');
	$colorTarjeta = as_pp_color(pp_d($d, 'color_tarjeta'), '#8C6DFF');
	$guardados = array();
	if (isset($d['departamentos']) && is_array($d['departamentos'])) {
		foreach ($d['departamentos'] as $dd) {
			$cc = trim(isset($dd['codigo']) ? $dd['codigo'] : '');
			if ($cc !== '') $guardados[$cc] = $dd;
		}
	}
?>
<div class="form-group row">
	<label for="mapa_etiqueta" class="col-3"><?php echo __("Etiqueta de la métrica"); ?></label>
	<div class="col-5"><input id="mapa_etiqueta" name="mapa_etiqueta" type="text" maxlength="80" value="<?php echo pp_v($etiqueta); ?>" class="form-control" placeholder="<?php echo __("Ej.: Productores atendidos"); ?>"></div>
	<div class="col-4"><small class="form-text text-muted"><?php echo __("Texto que aparece bajo el valor en la tarjeta del departamento."); ?></small></div>
</div>
<div class="form-group row">
	<label for="mapa_color_fondo" class="col-3"><?php echo __("Color de fondo del mapa"); ?></label>
	<div class="col-3"><input id="mapa_color_fondo" name="mapa_color_fondo" type="color" value="<?php echo pp_v($colorFondo); ?>" class="form-control" style="height:40px"></div>
	<div class="col-6"><small class="form-text text-muted"><?php echo __("Color detrás del mapa."); ?></small></div>
</div>
<div class="form-group row">
	<label for="mapa_color_tarjeta" class="col-3"><?php echo __("Color de la tarjeta informativa"); ?></label>
	<div class="col-3"><input id="mapa_color_tarjeta" name="mapa_color_tarjeta" type="color" value="<?php echo pp_v($colorTarjeta); ?>" class="form-control" style="height:40px"></div>
	<div class="col-6"><small class="form-text text-muted"><?php echo __("Cambia a la vez el título del departamento y la línea superior de la tarjeta."); ?></small></div>
</div>
<div class="form-group row">
	<label for="mapa_color_default" class="col-3"><?php echo __("Color por defecto de los departamentos"); ?></label>
	<div class="col-3"><input id="mapa_color_default" name="mapa_color_default" type="color" value="<?php echo pp_v($colorDef); ?>" class="form-control" style="height:40px"></div>
	<div class="col-6"><small class="form-text text-muted"><?php echo __("Se usa en departamentos que no tengan color propio."); ?></small></div>
</div>
<div class="form-group row">
	<label class="col-3"><?php echo __("Datos por departamento"); ?></label>
	<div class="col-9">
		<div class="form-row small text-muted mb-1">
			<div class="col-4"><?php echo __("Departamento"); ?></div>
			<div class="col-3"><?php echo __("Valor"); ?></div>
			<div class="col-2"><?php echo __("Color propio"); ?></div>
			<div class="col-3"><?php echo __("Color"); ?></div>
		</div>
		<?php
		$lista = isset($departamentos) && is_array($departamentos) ? $departamentos : array();
		if (!$lista) echo '<p class="text-warning">' . __("No se encontraron departamentos activos con código. Verifique la tabla departamentos.") . '</p>';
		foreach ($lista as $i => $dep) {
			$cod = trim((string)$dep['codigo']);
			$nom = trim(html_entity_decode((string)$dep['departamento'], ENT_QUOTES, 'UTF-8'));
			$g = isset($guardados[$cod]) ? $guardados[$cod] : array();
			$val = isset($g['valor']) ? $g['valor'] : '';
			$col = as_pp_color(isset($g['color']) ? $g['color'] : '');
		?>
		<div class="form-row mb-1 align-items-center">
			<div class="col-4"><strong><?php echo pp_v($nom); ?></strong><input type="hidden" name="mapa_codigo[<?php echo $i; ?>]" value="<?php echo pp_v($cod); ?>"></div>
			<div class="col-3"><input name="mapa_valor[<?php echo $i; ?>]" type="text" maxlength="60" value="<?php echo pp_v($val); ?>" class="form-control form-control-sm" placeholder="<?php echo __("vacío = no se pinta"); ?>"></div>
			<div class="col-2"><div class="custom-control custom-checkbox"><input type="checkbox" class="custom-control-input" id="mapa_usar_<?php echo $i; ?>" name="mapa_usar_color[<?php echo $i; ?>]" value="1"<?php if($col !== '') echo ' checked'; ?>><label class="custom-control-label" for="mapa_usar_<?php echo $i; ?>"><span class="sr-only"><?php echo __("Color propio"); ?></span></label></div></div>
			<div class="col-3"><input name="mapa_color[<?php echo $i; ?>]" type="color" value="<?php echo pp_v($col !== '' ? $col : $colorDef); ?>" class="form-control form-control-sm" style="height:32px"></div>
		</div>
		<?php } ?>
		<small class="form-text text-muted"><?php echo __("Solo se muestran en el mapa los departamentos con valor. El color propio es opcional."); ?></small>
	</div>
</div>
<?php } ?>

<?php if($tipo === 'modulo'){ $mod = pp_d($d, 'modulo'); ?>
<div class="form-group row">
	<label for="modulo" class="col-3"><?php echo __("Módulo"); ?></label>
	<div class="col-7">
		<select id="modulo" name="modulo" class="form-control" required>
			<option value=""><?php echo __("Seleccione"); ?></option>
			<?php foreach($modulos as $k => $n){ ?><option value="<?php echo pp_v($k); ?>"<?php if($mod === $k) echo ' selected'; ?>><?php echo pp_v($n); ?></option><?php } ?>
		</select>
		<small class="form-text text-muted"><?php echo __("Muestra un módulo existente del sitio con sus datos actuales."); ?></small>
	</div>
</div>
<?php } ?>

<?php if($conContenido){ ?>
<div class="form-group row">
	<label for="contenido" class="col-3"><?php echo $tipo === 'grafica' || $tipo === 'powerbi' ? __("Texto de apoyo (opcional)") : __("Texto"); ?></label>
	<div class="col-9"><textarea id="contenido" name="contenido" rows="8" class="form-control"><?php echo htmlspecialchars((string)$sale['contenido'], ENT_QUOTES, 'UTF-8'); ?></textarea></div>
</div>
<?php } ?>

<?php if($tipo !== 'modulo' && $tipo !== 'mapa'){ // el mapa tiene sus propios colores ?>
<div class="form-group row">
	<label for="color" class="col-3"><?php echo __("Color del componente"); ?></label>
	<div class="col-7"><div class="form-row align-items-center">
		<div class="col-6"><div class="custom-control custom-checkbox"><input type="checkbox" class="custom-control-input" id="usar_color" name="usar_color" value="1"<?php if($colorBloque !== '') echo ' checked'; ?>><label class="custom-control-label" for="usar_color"><?php echo __("Usar un color distinto al de la página"); ?></label></div></div>
		<div class="col-3"><input id="color" name="color" type="color" value="<?php echo pp_v($colorBloque !== '' ? $colorBloque : as_pp_color($pagina['color'], '#00A0A6')); ?>" class="form-control" style="height:40px"></div>
	</div></div>
</div>
<?php } ?>

<div class="form-group row">
	<label class="col-3"><?php echo __("Estado"); ?></label>
	<div class="col-7"><div class="custom-control custom-checkbox"><input type="checkbox" class="custom-control-input" id="estado" name="estado" value="1"<?php if(!empty($sale['estado'])) echo ' checked'; ?>><label class="custom-control-label" for="estado"><?php echo __("Visible en la página"); ?></label></div></div>
</div>

<div class="form-group row">
	<div class="col-3"><a class="btn btn-secondary btn-block mt-2" href="<?php echo PATO; ?>plantillaproyectos/bloques/<?php echo $pid; ?>/"><i class="fas fa-chevron-left"></i>&nbsp;&nbsp;<?php echo __("Volver"); ?></a></div>
	<div class="col-5"><button type="submit" class="btn btn-primary btn-block mt-2"><i class="fas fa-save"></i>&nbsp;&nbsp;<?php echo __("Guardar"); ?></button></div>
</div>
</form>
