	<?php
	$banners = $db->Execute("SELECT * FROM bannersHome WHERE seccion=14");
	$rssql = $db->Execute("SELECT * FROM contenidos WHERE seccion=14");
	$archivosconvocatorias = $db->Execute("SELECT * FROM archivosconvocatorias WHERE estado=1");

	?>
	<section class="bloq-sup">
		<div class="b-height30"></div>
		<div class="box-titulo">
			<div class="container">
				<div class="b-width85 box-center">
					<div class="row ttGrand">
						<div class="col-sm-6">
							<div class="row">
								<div class="col-4 col-md-4 align-self-center rectborder">
									<img src="<?php echo $rssql->fields["img"]; ?>" class="img-fluid">
								</div>
								<div class="col-8 col-md-8 align-self-center">
									<h2 class="color-trabaje"><?php echo $rssql->fields["titulo"]; ?></h2>
								</div>
							</div>
						</div>
						<div class="col-sm-5 offset-sm-1 align-self-center">
							<p><?php echo $rssql->fields["subtitulo"]; ?></p>
						</div>
					</div>
				</div><!-- 85% =======-->
			</div><!-- fin container =======-->
		</div>
		<div class="b-height30"></div>
		<?php if ($banners->fields["estado"] == 1) { ?>
			<a target="_blank" href="<?php echo  $banners->fields["vinculo"] ?>"><img src="<?php echo $banners->fields["img"]; ?>" class="d-block w-100 trabajemb"></a>
		<?php  } ?>
	</section>

	<section class="menuInt">
		<div class="container-fluid sinespa">
			<div class="row">
				<div class="col-6 col-sm sinespa">
					<a class="submenuint menutrabaje activeMenutrabaje" href="#convoca">
						Convocatorias
					</a>
				</div>
				<div class="col-6 col-sm sinespa">
					<a class="submenuint menutrabaje item2" href="#registro">
						REGISTRO HOJA DE VIDA
					</a>
				</div>
			</div>
		</div><!-- fin container =======-->
	</section>
	<div class="b-height45"></div>

	<a id="convoca"></a>
	<section class="cont-int">
		<a id="manual"></a>
		<div class="b-height15 mobil"></div>
		<img src="<?php $rssql->MoveNext();
					echo $rssql->fields["img"]; ?>" class="img-fluid imgfull mobil">
		<div class="container">
			<div class="b-width80 box-center">
				<div class="b-height45"></div>
				<div class="row align-items-center">
					<div class="col-sm-7 align-items-center">
						<div class="intitulo middle">
							<img src="assets/img/trabajecn/trabaje(c).png" class="img-fluid">
							<h2 class="color-trabaje"><?php echo $rssql->fields["titulo"]; ?></h2>
						</div>
						<div class="b-height15"></div>
						<div class="margen-ley-t b-width60">
							<p class="textparrafo">
								<?php echo $rssql->fields["texto1"]; ?>
							</p>
							<div class="box-center">
								<div class="d-flex align-items-center">
									<p class="color-trabaje mb-0 "><strong>Aplicar</strong></p>
									<div class="btn-arrow btn-arrow-right btn-arrow-trabaje">
										<a href="#">
											<i class="icon i-arrow-large-right"></i>
										</a>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-sm-5  align-items-center">
						<img src="<?php
									echo $rssql->fields["img"]; ?>" class="img-fluid imgfull">
					</div>
				</div>
				<div class="b-height30"></div>
				<div class="table-responsive">
					<table class="table tablejunta">
						<thead style="border-top: 1px solid #000;"></thead>
						<tbody>
							<?php while (!$archivosconvocatorias->EOF) { ?>
								<tr>
									<td>
										<img src="assets/img/quieneSomos/hojita.png" class="img-fluid">
										<p><?php echo $archivosconvocatorias->fields["nombre"]; ?></p>
									</td>
									<td style="text-align: right;">
										<div style="display: inline-block;">
											<div class="btn-circulo btn-circulo-verde">
												<a target="_blank" href="<?php if ($archivosconvocatorias->fields["vinculo"] != "") {
																				echo $archivosconvocatorias->fields["vinculo"];
																			} else {
																				echo $archivosconvocatorias->fields["archivo"];
																			}
																			?>">
													<i class="icon i-arrow-short-down"></i>
												</a>
											</div>
										</div>
									</td>
								</tr>
							<?php $archivosconvocatorias->MoveNext();
							} ?>
						</tbody>
					</table>
				</div>
			</div><!-- 80% =======-->
		</div><!-- fin container =======-->
	</section>

	<div class="b-height30"></div>

	<div class="boxgriscontacto">
		<div class="b-height20"></div>
		<a id="registro"></a>
		<section class="cont-int">
			<a id="manual"></a>
			<div class="container">
				<div class="b-width80 box-center">
					<div class="b-height45"></div>
					<div class="row">
						<div class="col-sm-6 sinmgMobil">
							<div class="imgprograma-comercio" style="position: relative;">
								<img src="assets/img/trabajecn/imag_trabajeconnosotros_2_fondoregustro_618x442.png" class="imgtrabaje-back pc">
								<div class="b-width90 box-center">
									<img src="assets/img/trabajecn/imag_trabajeconnosotros_1_convocatorias_desktop.jpg" class="img-fluid imgfull pc">
								</div>
							</div>
						</div>
						<div class="col-sm-6">
							<div class="intitulo middle">
								<img src="assets/img/trabajecn/trabaje(rhv).png" class="img-fluid">
								<h2 class="color-trabaje"><?php $rssql->MoveNext();
															echo $rssql->fields["titulo"]; ?></h2>
							</div>
							<div class="b-height15"></div>
							<div class="margen-ley-t b-width60">
								<p class="textparrafo">
									<?php
									echo $rssql->fields["texto1"]; ?>
								</p>
								<div class="box-center">
									<div class="d-flex align-items-center">
										<p class="color-trabaje mb-0 "><strong>Registrar</strong></p>
										<div class="btn-arrow btn-arrow-right btn-arrow-trabaje">
											<a href="#">
												<i class="icon i-arrow-large-right"></i>
											</a>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div><!-- 80% =======-->
			</div><!-- fin container =======-->
		</section>
		<div class="b-height20"></div>
	</div>
	<div class="b-height15"></div>
	<section>
		<div class="container-fluid sinespa">
			<div class="b-height15"></div>
			<div class="imgfoot">
				<div class="container">
					<div class="anc85">
						<div class="box-texto-foot">
							<div class="texto-t">
								<span><?php $rssql->MoveNext();
										echo $rssql->fields["titulo"]; ?></span>
								<p><?php
									echo $rssql->fields["subtitulo"]; ?></p>
							</div>
							<a href="#" class="boton2"> <img src="assets/img/Grupo 4616.png"></a>
						</div>
					</div>
				</div>
				<?php $banners->MoveNext();
				if ($banners->fields["estado"] == 1) { ?>
					<a href="<?php echo $banners->fields["vinculo"];  ?>"><img src="<?php echo $banners->fields["img"]; ?>" class="back-imgboot"></a>
				<?php } ?>
			</div>
		</div>
	</section>
	<div class="clearfix"></div>