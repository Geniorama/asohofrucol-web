<div class="container-fluid">
	<h4>Nueva Carga Reporte Proyectos</h4>
	<form id="bannershome-agregando" name="bannershome-agregando" class="form-horizontal" method="post" action="<?php echo PATO; ?>estadisticas/cambiarplanoareas/" enctype="multipart/form-data">
		<div class="row">
			<div class="col-12">&nbsp;</div>
		</div>
		<div class="row">
			<div class="col-12">
				<div class="form-group row">
					<label for="archivo" class="col-3" style="color:green;">Insertados: <?php echo $this->valor[0]; ?> </label>
					<label for="archivo" class="col-3" style="color:red;">no Insertados: <?php echo (isset($this->valor[1]) && !empty($this->valor[1]))?$this->valor[1]:0; ?> </label>
				</div>
				<div class="form-group row">
					<div class="col-2">
						<a class="btn btn-secondary btn-block mt-2" href="<?php echo PATO; ?>estadisticas/agregarproyectosplano/">
							<i class="fas fa-chevron-left"></i>&nbsp;&nbsp;Volver
						</a>
					</div>
				</div>
			</div>
		</div>
	</form>
</div>
<script type="application/javascript">
	var pavem = 0;
	$(function() {
		$("#bannershome-agregando").submit(function() {
			var err = 0;
			$(".has-error").removeClass("has-error");
			$(".popover").hide();
			$("[type=submit]").button("loading");
			if(err == 0){return true;}else{$("[type=submit]").button("reset");return false;}
		});
	});
</script>
