<?php
// A·AS-6: agregar / editar una opción del menú
function mnu_v($t){ return htmlspecialchars(html_entity_decode((string)$t, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8'); }
$esNuevo = empty($sale['id']);
$padreActual = (int)$sale['padre_id'];
?>
<h4><?php echo $esNuevo ? __("Agregar al menú") : __("Editar opción del menú"); ?></h4>

<form id="menu-form" class="form-horizontal" method="post" enctype="multipart/form-data" action="<?php echo PATO; ?>menu/<?php echo $accion; ?>/<?php echo $esNuevo ? '' : (int)$sale['id'].'/'; ?>">
<div class="row"><div class="col-12">&nbsp;</div></div>
<div class="row"><div class="col-12">

<div class="form-group row">
	<label for="entidad" class="col-3"><?php echo __("Menú de"); ?></label>
	<div class="col-7">
		<select id="entidad" name="entidad" class="custom-select"<?php if(!$esNuevo && $padreActual) echo ' disabled'; ?>>
		<?php foreach($entidades as $k => $n){ ?><option value="<?php echo $k; ?>"<?php if($entidad === $k) echo ' selected'; ?>><?php echo $n; ?></option><?php } ?>
		</select>
		<?php if(!$esNuevo && $padreActual){ ?><input type="hidden" name="entidad" value="<?php echo $entidad; ?>"><small class="form-text text-muted"><?php echo __("Una opción pertenece al menú de su categoría."); ?></small><?php } ?>
	</div>
</div>

<div class="form-group row">
	<label for="padre_id" class="col-3"><?php echo __("Nivel"); ?></label>
	<div class="col-7">
		<select id="padre_id" name="padre_id" class="custom-select"<?php if($tieneHijos) echo ' disabled'; ?>>
			<option value="0"><?php echo __("Primer nivel (categoría o acceso directo)"); ?></option>
			<?php foreach($padres as $p){ ?><option value="<?php echo (int)$p['id']; ?>"<?php if($padreActual === (int)$p['id']) echo ' selected'; ?>><?php echo __("Opción dentro de:") . ' ' . mnu_v($p['titulo']); ?></option><?php } ?>
		</select>
		<small class="form-text text-muted"><?php echo $tieneHijos ? __("Esta categoría tiene opciones, por eso queda en primer nivel (máximo dos niveles).") : __("Al cambiar de menú, guarde primero para ver las categorías de ese menú."); ?></small>
	</div>
</div>

<div class="form-group row">
	<label for="titulo" class="col-3"><?php echo __("Nombre"); ?></label>
	<div class="col-7"><input id="titulo" name="titulo" type="text" maxlength="150" value="<?php echo mnu_v($sale['titulo']); ?>" class="form-control" required></div>
</div>

<div class="form-group row">
	<label for="url" class="col-3"><?php echo __("URL o ancla"); ?></label>
	<div class="col-7">
		<input id="url" name="url" type="text" maxlength="500" value="<?php echo mnu_v($sale['url']); ?>" class="form-control" placeholder="recaudo · leyes#manual · https://...">
		<small class="form-text text-muted"><?php echo __("Página del sitio (recaudo), sección de una página con ancla (leyes#manual) o dirección completa (https://...). En una categoría con opciones se deja vacío: se despliega."); ?></small>
	</div>
</div>

<div class="form-group row">
	<label class="col-3"><?php echo __("Abrir en"); ?></label>
	<div class="col-7"><div class="custom-control custom-checkbox mt-1">
		<input type="checkbox" class="custom-control-input" id="nueva_ventana" name="nueva_ventana" value="1"<?php if(!empty($sale['nueva_ventana'])) echo ' checked'; ?>>
		<label class="custom-control-label" for="nueva_ventana"><?php echo __("Pestaña nueva (para sitios externos)"); ?></label>
	</div></div>
</div>

<div id="bloque-primer-nivel">
<div class="form-group row">
	<label class="col-3"><?php echo __("Ícono"); ?></label>
	<div class="col-7"><div class="custom-control custom-checkbox mt-1">
		<input type="checkbox" class="custom-control-input" id="icono" name="icono" value="inicio"<?php if($sale['icono'] === 'inicio') echo ' checked'; ?>>
		<label class="custom-control-label" for="icono"><?php echo __("Mostrar ícono de casa (Inicio)"); ?></label>
	</div></div>
</div>

</div>

<div class="form-group row">
	<label for="gif" class="col-3"><?php echo __("GIF lengua de señas"); ?></label>
	<div class="col-6">
		<input type="file" id="gif" name="gif" accept=".gif,.png,.jpg,.jpeg,.webp">
		<small class="form-text text-muted"><?php echo __("Opcional. Se muestra en el desplegable de escritorio (no en celular). En una categoría es el GIF fijo del desplegable; en una opción aparece al pasar el mouse o el foco por ella. Si no hay GIF, el desplegable se ajusta sin dejar espacio."); ?></small>
		<?php if(trim((string)$sale['gif']) !== ''){ ?>
		<div class="custom-control custom-checkbox mt-2">
			<input type="checkbox" class="custom-control-input" id="quitar_gif" name="quitar_gif" value="1">
			<label class="custom-control-label" for="quitar_gif"><?php echo __("Quitar el GIF actual"); ?></label>
		</div>
		<?php } ?>
	</div>
	<div class="col-3"><?php if(trim((string)$sale['gif']) !== ''){ ?><img src="<?php echo mnu_v($sale['gif']); ?>" alt="" style="width:96px;height:96px;border-radius:50%;object-fit:cover;border:1px solid #ccc;"><?php } ?></div>
</div>

<div class="form-group row">
	<label for="gif_alt" class="col-3"><?php echo __("Descripción del GIF"); ?></label>
	<div class="col-7"><input id="gif_alt" name="gif_alt" type="text" maxlength="250" value="<?php echo mnu_v($sale['gif_alt']); ?>" class="form-control" placeholder="<?php echo __("Ej.: Recursos en lengua de señas"); ?>"></div>
</div>

<div class="form-group row">
	<label for="estado" class="col-3"><?php echo __("Estado"); ?></label>
	<div class="col-7"><select name="estado" id="estado" class="custom-select">
		<option value="1"<?php if($sale['estado']) echo ' selected'; ?>><?php echo __("Activo (se muestra)"); ?></option>
		<option value="0"<?php if(!$sale['estado']) echo ' selected'; ?>><?php echo __("Inactivo (oculto)"); ?></option>
	</select></div>
</div>

<div class="form-group row">
	<div class="col-3"><a class="btn btn-secondary btn-block mt-2" href="<?php echo PATO; ?>menu/?entidad=<?php echo $entidad; ?>"><i class="fas fa-chevron-left"></i>&nbsp;&nbsp;<?php echo __("Volver"); ?></a></div>
	<div class="col-5"><button type="submit" class="btn btn-primary btn-block mt-2"><i class="fas fa-save"></i>&nbsp;&nbsp;<?php echo __("Guardar"); ?></button></div>
</div>

</div></div>
</form>

<script type="application/javascript">
$(function(){
	function nivel(){ $("#bloque-primer-nivel").toggle($("#padre_id").val() === "0"); }
	$("#padre_id").on("change", nivel); nivel();
});
</script>
