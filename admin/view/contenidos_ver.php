<h4><?php echo __("Ver contenidos"); ?></h4>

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
	<div class="col-5"><?php echo __("Texto1"); ?></div>
	<div class="col-7"><?php echo $sale->fields["texto1"]; ?>	</div>
</div>


<div class="row">
	<div class="col-5"><?php echo __("Texto2"); ?></div>
	<div class="col-7"><?php echo $sale->fields["texto2"]; ?>	</div>
</div>


<div class="row">
	<div class="col-5"><?php echo __("Texto1en"); ?></div>
	<div class="col-7"><?php echo $sale->fields["texto1en"]; ?>	</div>
</div>


<div class="row">
	<div class="col-5"><?php echo __("Texto2en"); ?></div>
	<div class="col-7"><?php echo $sale->fields["texto2en"]; ?>	</div>
</div>


<div class="row">
	<div class="col-5"><?php echo __("Estado"); ?></div>
	<div class="col-7"><?php if($sale->fields["estado"]){echo __("Activo");}else{echo __("Inactivo");} ?>	</div>
</div>


<div class="row">
	<div class="col-5"><?php echo __("Creado"); ?></div>
	<div class="col-7"><?php echo $sale->fields["creado"]; ?>	</div>
</div>


<div class="row">
	<div class="col-5"><?php echo __("Editado"); ?></div>
	<div class="col-7"><?php echo $sale->fields["editado"]; ?>	</div>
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

