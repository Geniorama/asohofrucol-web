
<section class="content-header">
	<div class="container-fluid">
		<div class="row mb-2">
			<div class="col-sm-6"><h1><?php echo __("Ver usuarios"); ?></h1></div>
			<div class="col-sm-6">
				<ol class="breadcrumb float-sm-right">
					<li class="breadcrumb-item"><a href="<?php echo PATO; ?>">Home</a></li>
					<li class="breadcrumb-item"><a href="<?php echo PATO.MODULO."/"; ?>">usuarios</a></li>
					<li class="breadcrumb-item active">Ver usuarios</li>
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

<div class="col-2 text-right"><strong><?php echo __("Email"); ?>:</strong></div>
<div class="col-4"><?php echo $sale->fields["email"]; ?></div>

<div class="col-2 text-right"><strong><?php echo __("Clave"); ?>:</strong></div>
<div class="col-4"><?php echo $sale->fields["clave"]; ?></div>

<div class="col-2 text-right"><strong><?php echo __("Nombre"); ?>:</strong></div>
<div class="col-4"><?php echo $sale->fields["nombre"]; ?></div>

<div class="col-2 text-right"><strong><?php echo __("Apellidos"); ?>:</strong></div>
<div class="col-4"><?php echo $sale->fields["apellidos"]; ?></div>

<div class="col-2 text-right"><strong><?php echo __("Tipo documento"); ?>:</strong></div>
<div class="col-4"><?php
					if(!$sale->fields["tipo_documento"]){echo __("&nbsp;");}
					if($sale->fields["tipo_documento"]==1){echo __("Cedula de Ciudadania");}
					if($sale->fields["tipo_documento"]==2){echo __("Cedula de Extrangeria");}
					if($sale->fields["tipo_documento"]==3){echo __("Targeta de Identidad");}
					if($sale->fields["tipo_documento"]==4){echo __("Pasaporte");}
					?></div>

<div class="col-2 text-right"><strong><?php echo __("Documento"); ?>:</strong></div>
<div class="col-4"><?php echo $sale->fields["documento"]; ?></div>

<div class="col-2 text-right"><strong><?php echo __("Celular"); ?>:</strong></div>
<div class="col-4"><?php echo $sale->fields["celular"]; ?></div>

<div class="col-2 text-right"><strong><?php echo __("Dirección"); ?>:</strong></div>
<div class="col-4"><?php echo $sale->fields["direccion"]; ?></div>

<div class="col-2 text-right"><strong><?php echo __("Ciudad"); ?>:</strong></div>
<div class="col-4"><?php echo $sale->fields["ciudad_id"]; ?></div>

<div class="col-2 text-right"><strong><?php echo __("Sexo"); ?>:</strong></div>
<div class="col-4"><?php if($sale->fields["sexo"]==2){echo __("Mujer");}else{echo __("Hombre");} ?></div>

<div class="col-2 text-right"><strong><?php echo __("Nacimiento"); ?>:</strong></div>
<div class="col-4"><?php echo $sale->fields["nacimiento"]; ?></div>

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
