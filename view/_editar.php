
<section class="content-header">
	<div class="container-fluid">
		<div class="row mb-2">
			<div class="col-sm-6"><h1><?php echo __("Editar "); ?></h1></div>
			<div class="col-sm-6">
				<ol class="breadcrumb float-sm-right">
					<li class="breadcrumb-item"><a href="<?php echo PATO; ?>">Home</a></li>
					<li class="breadcrumb-item"><a href="<?php echo PATO.MODULO."/"; ?>"></a></li>
					<li class="breadcrumb-item active">Editar </li>
				</ol>
			</div>
		</div>
	</div>
</section>

<div class="container-fluid">

<div class="row justify-content-center">
	<div class="col-9">
		<form id="-editando" name="-editando" class="form-horizontal" method="post" action="<?php echo PATO; ?>/editando/<?php echo $this->valor[0]; ?>/" enctype="multipart/form-data">


<div class="form-group row">
	<div class="col-12"><button type="submit" class="btn btn-primary btn-block" data-loading-text="Verificando..." style="margin-top:10px;"><i class="fas fa-save"></i>&nbsp;&nbsp;<?php echo __("Guardar"); ?></button></div>
</div>

		</form>
	</div>
</div>

</div>
<script>
var pavem=0;
$(function(){
	
	$("#-editando").submit(function(){
		var err=0;$(".is-invalid").removeClass("is-invalid");$(".popover").hide();$("[type=submit]").button("loading");


		if(err==0){return true;}else{$("[type=submit]").button("reset");return false;}
	});
});
</script>