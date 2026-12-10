<div class="container-fluid">
	<h4>Nueva Carga Reporte Proyectos</h4>

	<form id="bannershome-agregando" name="bannershome-agregando" class="form-horizontal" method="post" action="<?php echo PATO; ?>proyectos/cambiarplanoproyectos/" enctype="multipart/form-data">
		<div class="row">
			<div class="col-12">&nbsp;</div>
		</div>
		<div class="row">
			<div class="col-12">
				<div class="form-group row">
					<label for="archivo" class="col-12">
						Archivo excel .xls o .xlsx (<a href="https://asohofrucol.com.co/img/proyectos2.xls">descargar plantilla nuevo</a>)
					</label>
					<div class="col-12">
						<input type="file" id="archivo" name="archivo" accept=".xls,.xlsx" />
					</div>
				</div>
				<div class="form-group row">
					<div class="col-5">
						<button type="submit" class="btn btn-primary btn-block mt-2" data-loading-text="Verificando...">
							<i class="fas fa-save"></i>&nbsp;&nbsp;Guardar
						</button>
					</div>
				</div>
			</div>
		</div>
	</form>
</div>
<script type="application/javascript">
	var pavem = 0;
	$(function() {
		$("#bannershome-agregando").submit(function(){
			var err = 0;
			$(".has-error").removeClass("has-error");
			$(".popover").hide();
			$("[type=submit]").button("loading");
			if (err == 0){return true;}else{$("[type=submit]").button("reset");return false;}
		});
	});
</script>
