<?php
// Módulo reutilizable: informes anuales y semestrales de proyectos (antes dentro de proyecto.php).
// Se usa en /proyecto y como "módulo existente" en la plantilla de proyectos (G14). Requiere: $db.
$informeanual = $db->Execute("SELECT * FROM informeproyectos WHERE estado=1 AND tipo=1 ORDER BY ano DESC");
$anosemestral = $db->Execute("SELECT DISTINCT ano FROM informeproyectos WHERE estado=1 AND tipo=0 ORDER BY ano DESC");
?>
<section>
  <div class="b-height15"></div>
  <div class="container">
	<div class="b-width80 box-center">
	  <h2 class="treport">Informe Anual</h2>
	  <?php while (!$informeanual->EOF){ ?>
		<div class="collTnt verazul">
		  <div class="row sinespa">
			<div class="col-sm-2 align-self-center sinespa">
			  <div class="middle" style="padding: 0:">
				<img src="assets/img/proyectos/flechita-azul.png" class="img-fluid">
				<h2 class="numeroa"><?php echo $informeanual->fields["ano"]; ?></h2>
			  </div>
			</div>
			<div class="col-sm-9 col-10 align-self-center sinespa"><p><?php echo $informeanual->fields["titulo"]; ?></p></div>
			<div class="col-sm-1 col-2">
			  <div class="d-flex justify-content-between">
				<!-- boton descargar azul -->
				<div class="btn-circulo btn-circulo-azul">
				  <a target="_blank" href="<?php if($informeanual->fields["vinculo"] != ""){echo $informeanual->fields["vinculo"];}else{echo $informeanual->fields["archivo"];} ?>">
					<i class="icon i-arrow-short-down"></i>
				  </a>
				</div>
			  </div>
			</div>
		  </div>
		</div>
	  <?php $informeanual->MoveNext();} ?>
	  <!--  <div class="espaciointernotabla">
		<div class="d-flex align-items-center">
		  <p class="intMenta mb-0"><strong>Ver más informes</strong></p>
		  <div class="btn-circulo-solido btn-circulo-solido-amarillo">
			<button role="button">
			  <i class="icon i-ver-mas"></i>
			</button>
		  </div>
		</div>
	  </div>-->
	</div><!-- 80% =======-->
  </div>
</section>


<section>
  <div class="container">
	<div class="b-width80 box-center">
	  <div class="b-height60"></div>
	  <h2 class="treport">Informe Semestral</h2>
	  <?php while (!$anosemestral->EOF){
		$semestre = $db->Execute("SELECT * FROM informeproyectos WHERE estado=1 AND tipo=0 AND ano=" . (int)$anosemestral->fields["ano"] . " ORDER BY ano DESC");
	  ?>
		<div class="c-coll collTnt">
		  <div class="row sinespa">
			<div class="col-sm-2 sinespa">
			  <span style="bottom: 9px; position: relative; display: inline-block;"><img src="assets/img/proyectos/flechita-azul.png" class="img-fluid"></span>
			  <span class="td1-tb1"><?php echo $anosemestral->fields["ano"]; ?></span>
			</div>
			<div class="col-sm-9">
			  <div id="btnproyectos<?php echo $anosemestral->fields["ano"]; ?>" class="contenido mostrarInt" style="visibility: visible;">
				<div class="b-height8"></div>
				<div class="row sinespa">
				  <div class="col-sm-11  col-10 align-self-center sinespa"><p class="Pgrandcollp"><?php echo $semestre->fields["titulo"]; ?></p></div>
				  <div class="col-sm-1 col-2 align-self-center sinespa">
					<div class="btn-circulo btn-circulo-azul" style=" margin: 0 !important">
					  <a class="sinespa" target="_blank" href="<?php if($semestre->fields["vinculo"] != ""){echo $semestre->fields["vinculo"];}else{echo $semestre->fields["archivo"];} ?>">
						<i class="icon i-arrow-short-down"></i>
					  </a>
					</div>
				  </div>
				</div>
				<hr>
				<?php $semestre->MoveNext();while (!$semestre->EOF){ ?>
				  <div class="b-height4"></div>
				  <div class="row sinespa">
					<div class="col-sm-11 col-10  align-self-center sinespa"><p class="Pgrandcollp"><?php echo $semestre->fields["titulo"]; ?></p></div>
					<div class="col-sm-1 col-2 align-self-center sinespa">
					  <div class="btn-circulo btn-circulo-azul" style=" margin: 0 !important">
						<a class="sinespa" target="_blank" href="<?php if($semestre->fields["vinculo"] != ""){echo $semestre->fields["vinculo"];}else{echo $semestre->fields["archivo"];} ?>">
						  <i class="icon i-arrow-short-down"></i>
						</a>
					  </div>
					</div>
				  </div>
				  <hr>
				<?php $semestre->MoveNext();} ?>
			  </div>
			</div>
			<div class="col-sm-1 pc">
			  <div class="align-self-right">
				<div class="btn-circulo btn-circulo-masmenos btn-circulo-azul">
				  <button role="button" class="btn-coll" data-targetcoll="btnproyectos<?php echo $anosemestral->fields["ano"]; ?>"></button>
				</div>
			  </div>
			</div>
		  </div>
		</div>
	  <?php $anosemestral->MoveNext();} ?>
	</div>
  </div>
  </div>
</section>
