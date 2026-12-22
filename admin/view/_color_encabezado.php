<?php
// A·AS-17 (AD03): campo «Color de fondo del encabezado» de noticias y eventos.
// Recibe $asColorDefecto; en edición toma el valor guardado de $sale.
$asColorValor = isset($sale) && is_object($sale) ? trim((string)($sale->fields["color_encabezado"] ?? "")) : "";
if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $asColorValor)) $asColorValor = "";
if (MODULO == "eventos" || MODULO == "eventos/") {
	// El color por defecto de los eventos se edita en «Colores».
	$asColorSeccion = @$this->obj->db->Execute("SELECT valor FROM colores WHERE clave='eventos' AND estado=1");
	if ($asColorSeccion && !$asColorSeccion->EOF && preg_match('/^#[0-9A-Fa-f]{6}$/', $asColorSeccion->fields["valor"])) $asColorDefecto = $asColorSeccion->fields["valor"];
}
?>
<div class="form-group row">
	<label for="color_encabezado" class="col-3"><?php echo __("Color de fondo del encabezado"); ?></label>
	<div class="col-7">
		<div class="d-flex align-items-center flex-wrap" style="gap:12px;">
			<input id="color_encabezado_selector" type="color" aria-label="<?php echo __("Elegir color del encabezado"); ?>" value="<?php echo $asColorValor !== "" ? $asColorValor : $asColorDefecto; ?>" style="width:64px;height:40px;padding:2px;border:1px solid #ccc;border-radius:4px;" />
			<input id="color_encabezado" name="color_encabezado" type="text" value="<?php echo $asColorValor; ?>" maxlength="7" pattern="#[0-9A-Fa-f]{6}" placeholder="<?php echo __("Por defecto"); ?>" title="<?php echo __("Color hexadecimal, por ejemplo #FFFFFF"); ?>" class="form-control" style="max-width:140px;" />
			<button type="button" id="color_encabezado_quitar" class="btn btn-outline-secondary btn-sm"><?php echo __("Usar color por defecto"); ?></button>
		</div>
		<small class="form-text text-muted"><?php echo __("Solo cambia el fondo del encabezado de esta publicación. Si queda vacío, usa el color de la sección."); ?></small>
	</div>
</div>
<script type="application/javascript">
$(function(){
	var defecto = "<?php echo $asColorDefecto; ?>";
	$("#color_encabezado_selector").on("input change", function(){ $("#color_encabezado").val(this.value.toUpperCase()); });
	$("#color_encabezado").on("input", function(){
		if(/^#[0-9a-fA-F]{6}$/.test(this.value)) $("#color_encabezado_selector").val(this.value);
		else if(this.value === "") $("#color_encabezado_selector").val(defecto);
	});
	$("#color_encabezado_quitar").on("click", function(){ $("#color_encabezado").val(""); $("#color_encabezado_selector").val(defecto); });
});
</script>
