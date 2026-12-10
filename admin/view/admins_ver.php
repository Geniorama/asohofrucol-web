<section class="content-header">
	<div class="container-fluid">
		<div class="row mb-2">
			<div class="col-sm-6"><h1><?php echo __("Ver Administrador"); ?></h1></div>
			<div class="col-sm-6">
				<ol class="breadcrumb float-sm-right">
					<li class="breadcrumb-item"><a href="<?php echo PATO; ?>">Home</a></li>
					<li class="breadcrumb-item"><a href="<?php echo PATO.MODULO.'/'; ?>">Administradores</a></li>
					<li class="breadcrumb-item active">Ver Administrador</li>
				</ol>
			</div>
		</div>
	</div>
</section>

<div class="container-fluid">

<div class="row justify-content-center">
	<div class="col-9">

<div class="row">
<div class="col-2 text-right"><strong><?php echo __("Id"); ?>:</strong></div>
<div class="col-4"><?php echo $sale->fields["id"]; ?></div>

<div class="col-2 text-right"><strong><?php echo __("Nombre"); ?>:</strong></div>
<div class="col-4"><?php echo $sale->fields["nombre"]; ?></div>

<div class="col-2 text-right"><strong><?php echo __("Email"); ?>:</strong></div>
<div class="col-4"><?php echo $sale->fields["email"]; ?></div>

<div class="col-2 text-right"><strong><?php echo __("Usuario"); ?>:</strong></div>
<div class="col-4"><?php echo $sale->fields["usuario"]; ?></div>

<div class="col-2 text-right"><strong><?php echo __("Clave"); ?>:</strong></div>
<div class="col-4"><?php echo $sale->fields["clave"]; ?></div>

<div class="col-2 text-right"><strong><?php echo __("Estado"); ?>:</strong></div>
<div class="col-4"><?php if($sale->fields["estado"]){echo __("Activo");}else{echo __("Inactivo");} ?></div>
</div>

	</div>
</div>

</div>
