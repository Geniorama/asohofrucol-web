<?php if (ifaut()) { ?>
	</div>
	<!-- /.content-wrapper -->

	<!-- Control Sidebar -->
	<aside class="control-sidebar control-sidebar-dark">
		<!-- Control sidebar content goes here -->
	</aside>
	<!-- /.control-sidebar -->

	<!-- Main Footer -->
	<footer class="main-footer">
		<strong>Copyright &copy; <?php echo date('Y'); ?> Asohofrucol</strong> All rights reserved.
		<div class="float-right d-none d-sm-inline-block"><b>Version</b> <?php echo JCFWV; ?></div>
	</footer>

	</div>
	<!-- ./wrapper -->

	<script src="<?php echo PATU; ?>js/jquery.dataTables.min.js"></script>
	<script src="<?php echo PATU; ?>js/dataTables.bootstrap4.min.js"></script>
	<script src="<?php echo PATU; ?>js/dataTables.responsive.min.js"></script>
	<script src="<?php echo PATU; ?>js/responsive.bootstrap4.min.js"></script>


<?php } else { ?>
	</div>
	</div>

	<div class="row">
		<div class="col-md-12">&nbsp;</div>
	</div>

	<div class="footer" align="center">
		<p><a href="<?php echo MIURL; ?>" target="_blank" class="blanco"><?php echo MIURL; ?></a> - <?php echo __('® Todos los derechos reservados.'); ?></p>
	</div>

	</div>
	</div>
<?php } ?>

<div id="fondo"></div>
<div id="popup1"></div>
<div style="float:left;display:none;"><?php print_r($_COOKIE); ?></div>
<iframe width="1" height="1" frameborder="0" name="nmprimir" id="imprimir" src="<?php echo PATO; ?>nada/"></iframe>
<script>
	$(function() {
		jf_fin();
	});
</script>
<script src="<?php echo PATU; ?>js/tether.min.js"></script>
<!--script src="<?php echo PATU; ?>js/bootstrap.min.js"></script-->
<script src="<?php echo PATU; ?>js/bootstrap.bundle.min.js"></script>
<!--script src="<?php echo PATO; ?>js/Chart.min.js"></script-->
<script src="<?php echo PATO; ?>js/demo.js"></script>
<script src="<?php echo PATO; ?>js/dashboard3.js"></script>
</body>

</html>