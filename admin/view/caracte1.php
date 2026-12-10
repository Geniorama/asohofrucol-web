<h4><?php echo __("Nueva Carga Reporte Caracterización de productores"); ?></h4>

<form id="bannershome-agregando" name="bannershome-agregando" class="form-horizontal" method="post" action="<?php echo PATO; ?>estadisticas/cambiarplanocaracte/" enctype="multipart/form-data">

	<div class="row">
		<div class="col-12">&nbsp;</div>
	</div>

	<div class="row">
		<div class="col-12">





			<div class="form-group row">
				<label for="archivo" class="col-3">Archivo excel xlsx (<a href="https://asohofrucol.com.co/img/caracterizacionprod1.xlsx">descargar plantilla actual</a>)</label>
				<div class="col-9"><input type="file" id="file" name="file" accept=".xlsx" /></div>
				<div class="col-9"><input type="hidden" id="enviado" name="enviado" value="1" /></div>
			</div>
			<?php if(isset($_POST["enviado"])){ ?>
<div class="form-group row">
				<label for="archivo" class="col-3" style="color:green;">Insertados: <?php echo $totalinsertados; ?> </label>
				<label for="archivo" class="col-3" style="color:red;">no Insertados: <?php echo $totalfallidos; ?> </label>
			</div>
<?php } ?>
			<div class="form-group row">
				<div class="col-2"><a class="btn btn-secondary btn-block mt-2" href="<?php echo PATO.MODULO; ?>"><i class="fas fa-chevron-left"></i>&nbsp;&nbsp;<?php echo __("Volver"); ?></a></div>
				<div class="col-5"><button type="submit" class="btn btn-primary btn-block mt-2" data-loading-text="Verificando..."><i class="fas fa-save"></i>&nbsp;&nbsp;<?php echo __("Guardar"); ?></button></div>
			</div>

		</div>
	</div>

</form>

<script type="application/javascript">
	var pavem = 0;
	$(function() {

		$("#bannershome-agregando").submit(function() {
			var err = 0;
			$(".has-error").removeClass("has-error");
			$(".popover").hide();
			$("[type=submit]").button("loading");




			if (err == 0) {
				return true;
			} else {
				$("[type=submit]").button("reset");
				return false;
			}
		});
	});
</script>