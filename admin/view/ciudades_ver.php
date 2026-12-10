
<section class="content-header">
	<div class="container-fluid">
		<div class="row mb-2">
			<div class="col-sm-6"><h1><?php echo __("Ver ciudades"); ?></h1></div>
			<div class="col-sm-6">
				<ol class="breadcrumb float-sm-right">
					<li class="breadcrumb-item"><a href="<?php echo PATO; ?>">Home</a></li>
					<li class="breadcrumb-item"><a href="<?php echo PATO.MODULO."/"; ?>">ciudades</a></li>
					<li class="breadcrumb-item active">Ver ciudades</li>
				</ol>
			</div>
		</div>
	</div>
</section>

<div class="container-fluid">

<div class="row justify-content-center">
	<div class="col-9">

<div class="row" itemscope itemtype="">

<div class="col-2 text-right"><strong><?php echo __("id"); ?>:</strong></div>
<div class="col-4"><?php echo $sale->fields["id"]; ?></div>

<div class="col-2 text-right"><strong><?php echo __("Departamento"); ?>:</strong></div>
<div class="col-4"><?php echo $sale->fields["departamentos_departamento"]; ?></div>

<div class="col-2 text-right"><strong><?php echo __("Ciudad"); ?>:</strong></div>
<div class="col-4"><?php echo $sale->fields["ciudad"]; ?></div>

<div class="col-2 text-right"><strong><?php echo __("Código"); ?>:</strong></div>
<div class="col-4"><?php echo $sale->fields["codigo"]; ?></div>

<div class="col-2 text-right"><strong><?php echo __("Estado"); ?>:</strong></div>
<div class="col-4"><?php if($sale->fields["estado"]){echo __("Activo");}else{echo __("Inactivo");} ?></div>

<div class="col-2 text-right"><strong><?php echo __("Creado"); ?>:</strong></div>
<div class="col-4"><?php echo $sale->fields["creado"]; ?></div>

<div class="col-2 text-right"><strong><?php echo __("Editado"); ?>:</strong></div>
<div class="col-4"><?php echo $sale->fields["editado"]; ?></div>

</div>

	</div>
</div>

</div>
