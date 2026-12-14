<?php
// A·AS-8 · G14: componentes (bloques) de una página de proyecto
if(!function_exists("pp_b")){ function pp_b($t){ return htmlspecialchars(html_entity_decode((string)$t, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8'); } }
$ppIco = array('seccion' => 'fa-heading', 'texto' => 'fa-align-left', 'imagen_texto' => 'fa-id-card', 'imagen' => 'fa-image', 'frase' => 'fa-quote-left', 'grafica' => 'fa-chart-bar', 'powerbi' => 'fa-chart-line', 'modulo' => 'fa-puzzle-piece');
$ppAncho = array('completo' => 'Completo', 'mitad' => '1/2', 'tercio' => '1/3');
?>
<h4><?php echo __("Componentes de la página"); ?></h4>
<p class="mb-1"><strong><?php echo pp_b($pagina['titulo']); ?></strong>
	<?php echo $pagina['publicado'] ? '<span class="badge badge-success">'.__("Publicada").'</span>' : '<span class="badge badge-warning">'.__("Sin publicar").'</span>'; ?></p>
<p class="text-muted"><?php echo __("Se muestran en este orden debajo del encabezado y el banner. Los componentes seguidos de ancho 1/2 o 1/3 quedan en la misma fila (2 o 3 columnas); en celular se apilan. Un componente sin contenido no se muestra."); ?></p>

<div class="mb-3">
	<a class="btn btn-secondary" href="<?php echo PATO; ?>plantillaproyectos/"><i class="fas fa-chevron-left"></i>&nbsp; <?php echo __("Volver al listado"); ?></a>
	<a class="btn btn-outline-secondary" href="<?php echo PATO; ?>plantillaproyectos/editar/<?php echo (int)$pagina['id']; ?>/"><i class="fas fa-edit"></i>&nbsp; <?php echo __("Encabezado, banner y colores"); ?></a>
	<?php if($pagina['publicado']){ ?><a class="btn btn-outline-secondary" target="_blank" href="/proyecto-pagina?p=<?php echo pp_b($pagina['slug']); ?>"><i class="fas fa-external-link-alt"></i>&nbsp; <?php echo __("Ver en el sitio"); ?></a><?php } ?>
</div>

<div class="mb-3">
	<span class="mr-2"><?php echo __("Agregar:"); ?></span>
	<?php foreach($tipos as $k => $n){ ?>
	<a class="btn btn-primary btn-sm mb-1" href="<?php echo PATO; ?>plantillaproyectos/bloque_agregar/<?php echo (int)$pagina['id']; ?>/<?php echo $k; ?>/"><i class="fas <?php echo $ppIco[$k]; ?>"></i>&nbsp; <?php echo __($n); ?></a>
	<?php } ?>
</div>

<?php if(empty($lista)){ ?>
	<div class="alert alert-info"><?php echo __("La página aún no tiene componentes."); ?></div>
<?php }else{ ?>
<style>
.pp-fila-a{display:grid;grid-template-columns:200px minmax(220px,3fr) 90px 80px 90px 190px;align-items:center;gap:8px;padding:6px 10px;border-bottom:1px solid #e3e3e3;}
.pp-fila-a.pp-cab-a{background:#343a40;color:#fff;font-weight:600;}
.pp-fila-a .pp-acc{text-align:center;white-space:nowrap;}
.pp-fila-a.pp-es-seccion{background:#f1f7f7;}
.pp-min{height:36px;max-width:70px;object-fit:cover;border-radius:4px;}
</style>
<div class="border mb-4">
	<div class="pp-fila-a pp-cab-a"><div><?php echo __("Tipo"); ?></div><div><?php echo __("Título / resumen"); ?></div><div><?php echo __("Ancho"); ?></div><div><?php echo __("Imagen"); ?></div><div><?php echo __("Estado"); ?></div><div class="pp-acc"><?php echo __("Acciones"); ?></div></div>
<?php $n = count($lista); foreach($lista as $i => $b){ $t = trim($b['tipo']); $d = as_blq_json($b['datos']);
	$res = trim(html_entity_decode(strip_tags((string)$b['contenido']), ENT_QUOTES, 'UTF-8'));
	if($t === 'frase') $res = isset($d['frase']) ? $d['frase'] : '';
	if($t === 'grafica') $res = (isset($d['filas']) ? count($d['filas']) : 0) . ' ' . __("filas de datos");
	if($t === 'powerbi') $res = (isset($d['enlaces']) ? count($d['enlaces']) : 0) . ' ' . __("tablero(s)");
	if($t === 'modulo'){ $mods = as_pp_modulos(); $res = isset($d['modulo'], $mods[$d['modulo']]) ? $mods[$d['modulo']] : ''; }
	$ancho = in_array($t, array('seccion', 'frase', 'modulo'), true) ? 'completo' : trim($b['ancho']);
?>
	<div id="bloque-<?php echo (int)$b['id']; ?>" class="pp-fila-a<?php if($t === 'seccion') echo ' pp-es-seccion'; ?>">
		<div><i class="fas <?php echo isset($ppIco[$t]) ? $ppIco[$t] : 'fa-square'; ?>"></i> <?php echo isset($tipos[$t]) ? __($tipos[$t]) : pp_b($t); ?><?php if($b['en_menu']) echo '<br><span class="badge badge-info">'.__("En el menú").'</span>'; ?></div>
		<div><?php if(trim((string)$b['titulo']) !== '') echo '<strong>'.pp_b($b['titulo']).'</strong><br>'; ?><small class="text-muted"><?php echo htmlspecialchars(function_exists('mb_substr') ? mb_substr($res, 0, 110, 'UTF-8') : substr($res, 0, 110), ENT_QUOTES, 'UTF-8'); ?></small></div>
		<div><?php echo isset($ppAncho[$ancho]) ? __($ppAncho[$ancho]) : ''; ?></div>
		<div><?php if(trim((string)$b['imagen']) !== ''){ ?><img class="pp-min" src="<?php echo pp_b($b['imagen']); ?>" alt=""><?php } ?></div>
		<div><?php echo $b['estado'] ? __("Visible") : '<span class="text-danger">'.__("Oculto").'</span>'; ?></div>
		<div class="pp-acc">
			<a class="btn btn-default btn-sm<?php if($i == 0) echo ' disabled'; ?>" title="<?php echo __("Subir"); ?>" href="<?php echo PATO; ?>plantillaproyectos/bloque_subir/<?php echo (int)$b['id']; ?>/"><i class="fas fa-arrow-up"></i></a>
			<a class="btn btn-default btn-sm<?php if($i == $n - 1) echo ' disabled'; ?>" title="<?php echo __("Bajar"); ?>" href="<?php echo PATO; ?>plantillaproyectos/bloque_bajar/<?php echo (int)$b['id']; ?>/"><i class="fas fa-arrow-down"></i></a>
			<a class="btn btn-default btn-sm" title="<?php echo __("Editar"); ?>" href="<?php echo PATO; ?>plantillaproyectos/bloque_editar/<?php echo (int)$b['id']; ?>/"><i class="fas fa-edit"></i></a>
			<a class="btn btn-default btn-sm" title="<?php echo __("Eliminar"); ?>" href="<?php echo PATO; ?>plantillaproyectos/bloque_eliminar/<?php echo (int)$b['id']; ?>/" onclick="return confirm('<?php echo __("¿Eliminar este componente?"); ?>');"><i class="fas fa-trash"></i></a>
		</div>
	</div>
<?php } ?>
</div>
<?php } ?>
