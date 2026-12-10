<h4><?php echo __("Editar color"); ?></h4>

<form id="colores-editando" name="colores-editando" class="form-horizontal" method="post" action="<?php echo PATO; ?>colores/editando/<?php echo (int)$this->valor[0]; ?>/">

<div class="row"><div class="col-12">&nbsp;</div></div>

<div class="row">
	<div class="col-12">

<div class="form-group row">
<label class="col-3"><?php echo __("Componente"); ?></label>
<div class="col-7"><p class="form-control-plaintext"><?php echo htmlspecialchars($sale->fields["nombre"]); ?></p></div>
</div>

<div class="form-group row">
<label for="selector" class="col-3"><?php echo __("Color"); ?></label>
<div class="col-7 d-flex align-items-center">
	<input id="selector" type="color" value="<?php echo htmlspecialchars($sale->fields["valor"]); ?>" style="width:64px;height:40px;padding:2px;border:1px solid #ccc;border-radius:4px;" />
	<input id="valor" name="valor" type="text" value="<?php echo htmlspecialchars($sale->fields["valor"]); ?>" maxlength="7" pattern="#[0-9A-Fa-f]{6}" class="form-control ml-3" style="max-width:140px;" required />
</div>
</div>

<div class="form-group row">
<label class="col-3"><?php echo __("Vista previa"); ?></label>
<div class="col-7">
	<div id="previa" style="display:inline-flex;align-items:center;gap:10px;padding:10px 16px;border-radius:4px;color:#fff;background:<?php echo htmlspecialchars($sale->fields["valor"]); ?>">
		<?php if ($sale->fields["clave"] == 'eventos') { ?><i class="fas fa-calendar"></i> <em style="font-family:'Noto Serif',serif;">II Seminario de Plátano</em><?php } else { ?><strong><?php echo htmlspecialchars($sale->fields["nombre"]); ?></strong><?php } ?>
	</div>
	<?php $asOriginal = array('eventos' => '#6C60EA', 'home-bloque-1' => '#00B300', 'home-bloque-2' => '#FFE200', 'home-bloque-3' => '#FFB000', 'proyectos-principal' => '#01D9BE', 'proyectos-destacado' => '#FFE200', 'entidad-asohofrucol' => '#006C00', 'entidad-fnfh' => '#008A00');
	if (isset($asOriginal[$sale->fields["clave"]])) { ?><small class="form-text text-muted"><?php echo __("Valor original:") . ' ' . $asOriginal[$sale->fields["clave"]]; ?></small><?php } ?>
</div>
</div>

<div class="form-group row">
	<div class="col-3"><a class="btn btn-secondary btn-block mt-2" href="<?php echo PATO.MODULO; ?>"><i class="fas fa-chevron-left"></i>&nbsp;&nbsp;<?php echo __("Volver"); ?></a></div>
	<div class="col-5"><button type="submit" class="btn btn-primary btn-block mt-2"><i class="fas fa-save"></i>&nbsp;&nbsp;<?php echo __("Guardar"); ?></button></div>
</div>

	</div>
</div>

</form>

<script type="application/javascript">
$(function(){
	var valido = /^#[0-9a-fA-F]{6}$/;
	$("#selector").on("input change", function(){ $("#valor").val(this.value.toUpperCase()); $("#previa").css("background", this.value); });
	$("#valor").on("input", function(){ if(valido.test(this.value)){ $("#selector").val(this.value); $("#previa").css("background", this.value); } });
	$("#colores-editando").submit(function(){ return valido.test($("#valor").val()); });
});
</script>
