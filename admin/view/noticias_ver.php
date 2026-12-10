<h4><?php echo __("Ver noticias"); ?></h4>

<div class="row">
	<div class="col-8" itemscope itemtype="">


<div class="row">
	<div class="col-5"><?php echo __("id"); ?></div>
	<div class="col-7"><?php echo $sale->fields["id"]; ?>	</div>
</div>


<div class="row">
	<div class="col-5"><?php echo __("Titulo"); ?></div>
	<div class="col-7"><?php echo $sale->fields["titulo"]; ?>	</div>
</div>


<div class="row">
	<div class="col-5"><?php echo __("Subtitulo"); ?></div>
	<div class="col-7"><?php echo $sale->fields["subtitulo"]; ?>	</div>
</div>


<div class="row">
	<div class="col-5"><?php echo __("Img"); ?></div>
	<div class="col-7"><?php echo $sale->fields["img"]; ?>	</div>
</div>


<div class="row">
	<div class="col-5"><?php echo __("Texto"); ?></div>
	<div class="col-7"><?php echo $sale->fields["texto"]; ?>	</div>
</div>


<div class="row">
	<div class="col-5"><?php echo __("Etiqueta"); ?></div>
	<div class="col-7"><?php echo $sale->fields["etiqueta"]; ?>	</div>
</div>


<div class="row">
	<div class="col-5"><?php echo __("Frase"); ?></div>
	<div class="col-7"><?php echo $sale->fields["frase"]; ?>	</div>
</div>


<div class="row">
	<div class="col-5"><?php echo __("Autor"); ?></div>
	<div class="col-7"><?php echo $sale->fields["autor"]; ?>	</div>
</div>


<div class="row">
	<div class="col-5"><?php echo __("Admin"); ?></div>
	<div class="col-7"><?php echo $sale->fields["admins_nombre"]; ?>	</div>
</div>


<div class="row">
	<div class="col-5"><?php echo __("Fecha"); ?></div>
	<div class="col-7"><?php echo $sale->fields["fecha"]; ?>	</div>
</div>


<div class="row">
	<div class="col-5"><?php echo __("Creado"); ?></div>
	<div class="col-7"><?php echo $sale->fields["creado"]; ?>	</div>
</div>


<div class="row">
	<div class="col-5"><?php echo __("Editado"); ?></div>
	<div class="col-7"><?php echo $sale->fields["editado"]; ?>	</div>
</div>


<div class="row">
	<div class="col-5"><?php echo __("Estado"); ?></div>
	<div class="col-7"><?php if($sale->fields["estado"]){echo __("Activo");}else{echo __("Inactivo");} ?>	</div>
</div>


<div class="form-group">
<div class="col-5">&nbsp;</div>
<div class="col-7"><button type="button" class="btn btn-primary btn-block mt-2" onClick="window.history.back();">
<i class="fas fa-chevron-left"></i>&nbsp;&nbsp;<?php echo __("volver"); ?>
</button></div>
</div>

	</div>
	<div class="col-4">&nbsp;</div>
</div>

