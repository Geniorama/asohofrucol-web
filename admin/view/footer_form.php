<?php
// A·AS-7: agregar / editar un elemento del footer
function ftr_v($t){ return htmlspecialchars(html_entity_decode((string)$t, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8'); }
$esNuevo = empty($sale['id']);
$entActual = strtolower(trim($sale['entidad']));
?>
<h4><?php echo $esNuevo ? __("Agregar al footer") : __("Editar elemento del footer"); ?></h4>

<form id="footer-form" class="form-horizontal" method="post" enctype="multipart/form-data" action="<?php echo PATO; ?>footer/<?php echo $accion; ?>/<?php echo $esNuevo ? '' : (int)$sale['id'].'/'; ?>">
<div class="row"><div class="col-12">&nbsp;</div></div>
<div class="row"><div class="col-12">

<div class="form-group row">
	<label for="seccion" class="col-3"><?php echo __("Sección"); ?></label>
	<div class="col-7"><select id="seccion" name="seccion" class="custom-select">
		<?php foreach($secciones as $k => $n){ ?><option value="<?php echo $k; ?>"<?php if($seccion === $k) echo ' selected'; ?>><?php echo __($n); ?></option><?php } ?>
	</select></div>
</div>

<div class="form-group row">
	<label for="entidad" class="col-3"><?php echo __("Se muestra en"); ?></label>
	<div class="col-7"><select id="entidad" name="entidad" class="custom-select">
		<?php foreach($entidades as $k => $n){ ?><option value="<?php echo $k; ?>"<?php if($entActual === $k) echo ' selected'; ?>><?php echo __($n); ?></option><?php } ?>
	</select>
	<small class="form-text text-muted"><?php echo __("El footer de cada entidad muestra sus elementos propios y los de «Ambas entidades», en el orden del listado."); ?></small></div>
</div>

<div class="form-group row">
	<label for="titulo" class="col-3"><?php echo __("Texto visible"); ?></label>
	<div class="col-7"><input id="titulo" name="titulo" type="text" maxlength="200" value="<?php echo ftr_v($sale['titulo']); ?>" class="form-control" required>
	<small class="form-text text-muted ftr-solo-logos"><?php echo __("En logos es la descripción de la imagen para lectores de pantalla."); ?></small></div>
</div>

<div class="form-group row">
	<label for="url" class="col-3"><?php echo __("URL o ancla"); ?></label>
	<div class="col-7"><input id="url" name="url" type="text" maxlength="500" value="<?php echo ftr_v($sale['url']); ?>" class="form-control" placeholder="contabilidad · contacto#PQRSD · https://...">
	<small class="form-text text-muted"><?php echo __("Página del sitio, sección con ancla o dirección completa. En la franja inferior, un elemento sin URL no se muestra."); ?></small></div>
</div>

<div class="form-group row">
	<label class="col-3"><?php echo __("Abrir en"); ?></label>
	<div class="col-7"><div class="custom-control custom-checkbox mt-1">
		<input type="checkbox" class="custom-control-input" id="nueva_ventana" name="nueva_ventana" value="1"<?php if(!empty($sale['nueva_ventana'])) echo ' checked'; ?>>
		<label class="custom-control-label" for="nueva_ventana"><?php echo __("Pestaña nueva (sitios externos y documentos)"); ?></label>
	</div></div>
</div>

<div class="form-group row ftr-solo-redes">
	<label for="icono" class="col-3"><?php echo __("Red social"); ?></label>
	<div class="col-7"><select id="icono" name="icono" class="custom-select">
		<?php foreach($redes as $k => $n){ ?><option value="<?php echo $k; ?>"<?php if($sale['icono'] === $k) echo ' selected'; ?>><?php echo __($n); ?></option><?php } ?>
	</select></div>
</div>

<div class="form-group row ftr-con-imagen">
	<label for="imagen" class="col-3"><?php echo __("Imagen"); ?></label>
	<div class="col-6">
		<input type="file" id="imagen" name="imagen" accept=".png,.svg,.jpg,.jpeg,.webp,.gif">
		<small class="form-text text-muted"><?php echo __("Logos: obligatoria. Redes: opcional, reemplaza el ícono (cuadrado, fondo transparente). PNG, SVG, JPG, WEBP o GIF de máximo 8 MB."); ?></small>
		<?php if(trim((string)$sale['imagen']) !== ''){ ?>
		<div class="custom-control custom-checkbox mt-2">
			<input type="checkbox" class="custom-control-input" id="quitar_imagen" name="quitar_imagen" value="1">
			<label class="custom-control-label" for="quitar_imagen"><?php echo __("Quitar la imagen actual"); ?></label>
		</div>
		<?php } ?>
	</div>
	<div class="col-3"><?php if(trim((string)$sale['imagen']) !== ''){ ?><img src="<?php echo ftr_v($sale['imagen']); ?>" alt="" style="height:64px;max-width:100%;object-fit:contain;background:#008A00;padding:6px;border-radius:6px;<?php if($sale['icono'] === 'blanco') echo 'filter:brightness(0) invert(1);'; ?>"><?php } ?></div>
</div>

<div class="form-group row ftr-solo-logos">
	<label class="col-3"><?php echo __("Color"); ?></label>
	<div class="col-7"><div class="custom-control custom-checkbox mt-1">
		<input type="checkbox" class="custom-control-input" id="blanco" name="blanco" value="1"<?php if($sale['icono'] === 'blanco') echo ' checked'; ?>>
		<label class="custom-control-label" for="blanco"><?php echo __("Mostrar el logo en blanco sobre el fondo de color"); ?></label>
	</div></div>
</div>

<div class="form-group row">
	<label for="estado" class="col-3"><?php echo __("Estado"); ?></label>
	<div class="col-7"><select name="estado" id="estado" class="custom-select">
		<option value="1"<?php if($sale['estado']) echo ' selected'; ?>><?php echo __("Activo (se muestra)"); ?></option>
		<option value="0"<?php if(!$sale['estado']) echo ' selected'; ?>><?php echo __("Inactivo (oculto)"); ?></option>
	</select></div>
</div>

<div class="form-group row">
	<div class="col-3"><a class="btn btn-secondary btn-block mt-2" href="<?php echo PATO; ?>footer/?seccion=<?php echo $seccion; ?>"><i class="fas fa-chevron-left"></i>&nbsp;&nbsp;<?php echo __("Volver"); ?></a></div>
	<div class="col-5"><button type="submit" class="btn btn-primary btn-block mt-2"><i class="fas fa-save"></i>&nbsp;&nbsp;<?php echo __("Guardar"); ?></button></div>
</div>

</div></div>
</form>

<script type="application/javascript">
$(function(){
	function sec(){
		var s = $("#seccion").val();
		$(".ftr-solo-redes").toggle(s === "redes");
		$(".ftr-solo-logos").toggle(s === "logos");
		$(".ftr-con-imagen").toggle(s === "redes" || s === "logos");
	}
	$("#seccion").on("change", sec); sec();
});
</script>
