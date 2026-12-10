<?php
$banners = $db->Execute("SELECT * FROM bannersHome WHERE seccion=7");
$rssql = $db->Execute("SELECT * FROM contenidos WHERE seccion=7");
$rssqlnuevo = $db->Execute("SELECT * FROM contenidos WHERE seccion=7 AND estado=1 AND nuevocontenido=1");
$videofaltante = $db->Execute("SELECT * FROM contenidos WHERE id=133");
$archivosgenerales = $db->Execute("SELECT * FROM archivosGenerales WHERE seccion=7");
$leyes = $db->Execute("SELECT * FROM leyesydecretos WHERE estado=1 ORDER BY orden ASC");
$profesionales = $db->Execute("SELECT departamento FROM gestores WHERE	gestores.estado=1	group by departamento	ORDER BY departamento ASC");
//$comunicados = $db->Execute("SELECT * FROM comunicados WHERE estado=1	ORDER BY orden ASC");
$preguntasfrecuentes = $db->Execute("SELECT * FROM preguntasfrecuentes WHERE estado=1	ORDER BY orden ASC");
$frutas = $db->Execute("SELECT * FROM frutas WHERE estado=1 AND tipo=1	ORDER BY orden ASC");
$hortalizas = $db->Execute("SELECT * FROM frutas WHERE estado=1 AND tipo=0	ORDER BY orden ASC");
$archivosinstructivosrep = $db->Execute("SELECT * FROM archivosGenerales WHERE id IN (1224,1225)");
$archivosinstructivoscon = $db->Execute("SELECT * FROM archivosGenerales WHERE id IN (1226,1227)");
$categoria1 = $db->Execute("SELECT * FROM instructivosyvideos WHERE categoria=1");
$categoria2 = $db->Execute("SELECT * FROM instructivosyvideos WHERE categoria=2");

//comunicados
$paginascom = $_GET["paginascom"];if(!$paginascom){$paginascom = 1;}

$comunicados = $db->pageExecute("SELECT * FROM comunicados WHERE estado=1	ORDER BY orden ASC", 5, $paginascom);
$totalcomunicados = $db->Execute("SELECT count(*) as total FROM comunicados WHERE estado=1");
$total_paginascom = ceil($totalcomunicados->fields["total"] / 5);

//certificados
$paginascer = $_GET["paginascer"];if(!$paginascer){$paginascer = 1;}

$certificados = $db->pageExecute("SELECT * FROM certificados", 5, $paginascer);
$totalcertificados = $db->Execute("SELECT count(*) as total FROM certificados");
$total_paginascer =ceil($totalcertificados->fields["total"] / 5);

?>
<meta name="description" content="Entérese de los hechos más importantes del sector hortifrutícola de Colombia y el mundo">
<meta name="keywords" content="Noticias y eventos,Noticias,Convocatorias,Eventos">
<script async src="https://www.googletagmanager.com/gtag/js?id=G-8JE9E6WFTB"></script>
<script>
window.dataLayer = window.dataLayer || [];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','G-8JE9E6WFTB');
</script>

<!-- recaudo -->
<section class="bloq-sup">
	<div class="b-height30"></div>
	<div class="box-titulo">
		<div class="container">
			<div class="b-width85 box-center">
				<div class="row ttGrand">
					<div class="col-sm-6">
						<div class="row">
							<div class="col-4 col-md-4 align-self-center rectborder">
								<img src="<?php echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>"	class="img-fluid">
							</div>
							<div class="col-8 col-md-8 align-self-center"><h2 class="txt-naranja"><?php echo $rssql->fields["titulo"]; ?></h2></div>
						</div>
						<div id="gif-container" style="display:none"><img src="Recaudo.gif" alt="Recaudo" /></div>
					</div>
					<div class="col-sm-6 align-self-center">
						<p><?php echo $rssql->fields["subtitulo"]; ?></p>
					</div>
				</div>
			</div><!-- 85% =======-->
		</div><!-- fin container =======-->
	</div>
	<div class="b-height30"></div>
	<?php if($banners->fields["estado"] == 1){ ?>
		<a target="_blank" href="<?php echo $banners->fields["vinculo"]; ?>"> <img src="<?php echo $banners->fields["img"]; ?>" title="<?php echo $banners->fields["alt1"]; ?>" alt="<?php echo $banners->fields["alt1"]; ?>" class="d-none d-md-block w-100"></a>
		<a target="_blank" href="<?php echo $banners->fields["vinculo"]; ?>"><img src="<?php echo $banners->fields["img"]; ?>" title="<?php echo $banners->fields["alt1"]; ?>" alt="<?php echo $banners->fields["alt1"]; ?>" class="d-md-none w-100"></a>
	<?php } ?>
</section>

<!-- menu -->
<section class="menuInt menuInt-naranja">
	<div class="container-fluid sinespa">
		<div class="row" style="--bs-gutter-x: 0rem !important;">
			<div class="col-6 col-sm sinespa"><a class="submenuint naranja item8 activeMenuItem" href="#inversion">Pasarela de pagos</a></div>
			<div class="col-6 col-sm sinespa"><a class="submenuint naranja item1" href="#leyes">Leyes y Decretos de Recaudo</a></div>
			<div class="col-6 col-sm sinespa"><a class="submenuint naranja item2" href="#certificados">Recaudadores Web - Certificado de traslado</a></div>
			<div class="col-6 col-sm sinespa"><a class="submenuint naranja item3" href="#pazysalvo">Pasos para paz y salvo</a></div>
		</div>
		<div class="row" style="--bs-gutter-x: 0rem !important;">
			<div class="col-6 col-sm sinespa"><a class="submenuint naranja item4" href="#profesionales">Información profesionales de recaudo</a></div>
			<div class="col-6 col-sm sinespa"><a class="submenuint naranja item5" href="#sujetos">Lista de productos sujetos a recaudo</a></div>
			<div class="col-6 col-sm sinespa"><a class="submenuint naranja item6" href="#instructivos">Instructivos y videos</a></div>
			<div class="col-6 col-sm sinespa"><a class="submenuint naranja item7" href="#preguntas">Preguntas frecuentes</a></div>
			<div class="col-6 col-sm sinespa"><a class="submenuint naranja item7" href="#comunicados">Comunicados</a></div>
		</div>
	</div><!-- fin container =======-->
</section>
<br>
<br>
<section>
	<a id="inversion"></a>
	<div class="container">
		<div class="b-width80 box-center">
			<div class="row align-items-center">
				<div class="col-sm-7">
					<div class="intitulo middle">
						<img src="assets/img/recaudo/titulo07.png" class="img-fluid" />
						<h2 class="txt-naranja">Paga por PSE</h2>
					</div>
					 <div class="subtInt">
						<h2>Realiza el traslado de la Cuota de Fomento Hortifrutícola de manera segura por PSE</h2>
						<span class="lineInt bg-naranja"></span>
					</div>
					<div class="b-height60"></div>
					<div class="prebox">
						<h4 class="txt-naranja"><strong>Pago Seguro En Línea - PSE</strong></h4>
						<div class="btn-arrow btn-arrow-right btn-arrow-naranja">
							<a href="https://checkout.wompi.co/l/mpPA42" target="_blank"><i class="icon i-arrow-large-right"></i></a>
						</div>
					</div>
				</div>
				<div class="col-sm-5"><img src="/img/contenido/87.png" class="img-fluid" /></div>
			</div>
		</div>
	</div>
</section>


<section class="bg-bancos pt-5">
	<div class="container">
		<div class="b-width80 box-center">
			<div class="row align-items-center mb-3 mb-lg-5 pb-0 pb-lg-5">
				<div class="col-12 col-md-6">
					<div class="subtInt">
						<h2>Cuentas Bancarias de Recaudo Cuota de Fomento Hortifruticola</h2>
						<span class="lineInt bg-naranja"></span>
					</div>
				</div>
				<div class="col-12 col-md-6 ">
					<div class="subtInt">
						<p class="textparrafo">La Asociación Hortifrutícola de Colombia - ASOHOFRUCOL, Administrador del Fondo Nacional de Fomento Hortifrutícula - FNFH, tiene 3 cuentas de convenio de recaudo para la Cuota de Fomento Hortifrutícola:</p>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="container">
		<div class="b-width80 box-center">
			<div class="row align-items-center mb-5 pb-5">
				<div class="col-12 col-md-4 d-flex flex-column text-center">
					<div class="bg-banco-white">
						<img src="assets/img/recaudo/bancolombia.png" title="Logo del Grupo Bancolombia dentro de un círculo blanco." alt="Logo del Grupo Bancolombia dentro de un círculo blanco." />
					</div>
					<p class="banco-convenio">Convenio 87867</p>
					<p class="banco-tipo-banco">Cuenta corriente</p>
					<p class="banco-numero-cuenta">053-000010-76</p>
				</div>
				<div class="col-12 col-md-4 d-flex flex-column text-center">
					<div class="bg-banco-white">
						<img src="assets/img/recaudo/banco-occidente.png" title="Logo del Banco de Occidente dentro de un círculo blanco." alt="Logo del Banco de Occidente dentro de un círculo blanco." />
					</div>
					<p class="banco-convenio">Convenio 022330</p>
					<p class="banco-convenio">Corresponsales 13991</p>
					<p class="banco-tipo-banco">Cuenta corriente</p>
					<p class="banco-numero-cuenta">221-84417-8</p>
				</div>
				<div class="col-12 col-md-4 d-flex flex-column text-center">
					<div class="bg-banco-white">
						<img src="assets/img/recaudo/Davivienda.png" title="Logo del Banco Davivienda dentro de un círculo blanco." alt="Logo del Banco Davivienda dentro de un círculo blanco." />
					</div>
					<p class="banco-convenio">Convenio 1526581</p>
					<p class="banco-tipo-banco">Cuenta corriente</p>
					<p class="banco-numero-cuenta">007869996509</p>
				</div>
			</div>
			<div class="slide-avisoimportante">
				<!--<div class="first-slide" style="background-image: url('assets/img/recaudo/avisoimportante.png')" alt="En plastilina, personaje femenino de Los Amigos brindando información importante sobre el recaudo." title="En plastilina, personaje femenino de Los Amigos brindando información importante sobre el recaudo.">
						<p><b>Las cuentas anteriores de recaudo estarán habilitadas hasta la última semana de julio de 2021</b>(cierre definitivo e irrevocable y solo quedarán operando las nuevas)</p>
				</div>-->
				<div class="second-slide" style="background-image: url('assets/img/recaudo/recuerdeque.png')" alt="En plastilina, personaje femenino de Los Amigos recordando que el recaudo fomenta el campo colombiano." title="En plastilina, personaje femenino de Los Amigos recordando que el recaudo fomenta el campo colombiano.">
						<p><b>Con su recaudo se fomenta la productividad de las frutas y hortalizas del Campo Colombiano</b></p>
				</div>
			</div>
		</div>
	</div>
	<div class="b-height60"></div>
	<div class="position-relative mb-5">
		<img src="assets/img/recaudo/bannercuentasbancarias.jpg" alt="Un profesional de Asohofrucol-FNFH, sostiene en sus manos un aguacate pequeño que está en un árbol.	- Un productor sostiene dos piñas en sus brazos, mientras sonríe para la cámara." title="Un profesional de Asohofrucol-FNFH, sostiene en sus manos un aguacate pequeño que está en un árbol.	- Un productor sostiene dos piñas en sus brazos, mientras sonríe para la cámara." class="d-none d-md-block img-fluid w-100"/>
		<img class="absolute-frutas" src="assets/img/recaudo/frutas.png" />
	</div>
	<img src="assets/img/recaudo/bannercuentasbancariasmobile2.png" alt="Un profesional de Asohofrucol-FNFH, sostiene en sus manos un aguacate pequeño que está en un árbol." title="Un profesional de Asohofrucol-FNFH, sostiene en sus manos un aguacate pequeño que está en un árbol." class="d-md-none w-100" />
</section>


<!-- titulo : Leyes y Decretos -->
<section class="titulos">
	<a id="leyes"></a>
	<div class="b-height60"></div>
	<div class="container">
		<div class="b-width80 box-center">
			<!-- titulo -->
			<div class="intitulo middle">
				<img src="assets/img/recaudo/titulo01.png" class="img-fluid">
				<div class="texto">
					<h2 class="txt-naranja mt-4 pt-3"><?php $rssql->MoveNext();
																						echo $rssql->fields["titulo"]; ?></h2>
				</div>
			</div>
		</div><!-- 80% =======-->
	</div><!-- fin container =======-->
	<div class="b-height60"></div>
</section>
<!-- Leyes y Decretos --->
<section class="cont-int">
	<div class="container">
		<div class="b-width80 box-center">
			<div class="row align-items-center">
				<div class="col-12 col-sm-6">
					<div class="subtInt">
						<h2><?php echo $rssql->fields["subtitulo"]; ?></h2>
						<div class="b-height10"></div>
						<span class="lineInt bg-naranja"></span>
					</div>
				</div>
				<div class="col-12 col-sm-6">
					<div class="subtInt">
						<p class="textparrafo">
							<?php echo $rssql->fields["texto1"]; ?>
						</p>
						<div class="b-height10"></div>
					</div>
				</div>
			</div>
			<div class="b-height10"></div>
			<!-- colapsables -->
			<div>

				<?php $e = 0;
				while (!$leyes->EOF){ ?>
					<div class="c-coll collTnt collTnt-naranja2 <?php if($e == 0){
																												echo "bordertop";
																											} if($e>=5){ echo "oculto"; } ?>" >
						<div class="row sinespa">
							<div class="col-2 col-sm-1 align-self-center sinespa">
								<img src="assets/img/recaudo/flechita_naranja.png" class="img-fluid">
								<span><?php echo $leyes->fields["orden"]; ?></span>
							</div>
							<div class="col-8 col-sm-10 align-self-center sinespa">
								<p><strong><?php echo $leyes->fields["titulo"]; ?></strong></p>
							</div>
							<div class="col-2 col-sm-1 align-self-center sinespa">
								<div class="btn-circulo btn-circulo-naranja">
									<a target="_blank" href="<?php if($leyes->fields["vinculo"] != ""){
																							echo $leyes->fields["vinculo"];
																						} else {
																							echo $leyes->fields["archivo"];
																						}	?>">
										<i class="icon i-arrow-short-right"></i>
									</a>
								</div>
							</div>
						</div>
					</div>
				<?php $e++;
					$leyes->MoveNext();
				} ?>

				<!-- -->
				<div class="d-flex align-items-center" id="botonmasmenosley">
					<p class="txt-naranja mb-0"><strong>Ver más informes</strong></p>
					<div class="btn-circulo-solido btn-circulo-solido-naranja">
						<button role="button" onclick="vermasmenosleyes(1)">
							<i class="icon i-ver-mas"></i>
						</button>
					</div>
				</div>
			</div>
			<!-- video -->
			<div class="b-height30"></div>
			<div class="box-videoInt">
				<?php $rssql->MoveNext();
				echo $rssql->fields["texto1"]; ?>
			</div>
		</div><!-- 80% =======-->
	</div><!-- fin container =======-->
	<div class="b-height60"></div>
</section>
<!--Cuentas bancarias de recaudo-->

<!-- Certificado de traslado -->
<section class="mt-5">
	<a id="certificados"></a>
	<div class="container">
		<div class="b-width80 box-center">
			<div class="row align-items-center">
				<div class="col-12"> <!--class="col-12 col-sm-6" anterior-->
					<div class="intitulo middle">
						<img src="assets/img/recaudo/titulo02.png" class="img-fluid">
						<div class="texto">
							<h2 class="txt-naranja">Recaudadores Web - Certificado de traslado</h2>
						</div>
					</div>
				</div>
			</div>
			<div class="b-height30"></div>
			<!-- colapsables -->
			<div>
		<?php	$s = 1; $archivosgenerales->MoveNext();
											while (!$certificados->EOF){ ?>
															<div class="c-coll collTnt collTnt-naranja2 <?php if($s==1){ echo "bordertop"; } ?>">
					<div class="row align-items-center sinespa">
						<div class="col-2 col-sm-1 align-self-center sinespa pl-4 pb-3">
							<img src="assets/img/recaudo/bullet.png" class="img-fluid">
						</div>
						<div class="col-8 col-sm-10 align-self-center sinespa">
							<p><strong><?php echo $certificados->fields["nombre"];	?> </strong></p>
						</div>
						<div class="col-2 col-sm-1 align-self-center sinespa">
							<div class="btn-circulo btn-circulo-naranja">
								<a target="_blank" href="<?php if($certificados->fields["vinculo"] != ""){
																						echo $certificados->fields["vinculo"];
																					} else {
																						echo $certificados->fields["archivo"];
																					}	?>">
									<i class="icon i-arrow-short-right"></i>
								</a>
							</div>
						</div>
					</div>
				</div>
											<?php $s++;
												$certificados->MoveNext();
											} ?>



			</div>
						<div class="b-height30"></div>

		<?php if($total_paginascer > 1){ ?>


			<nav aria-label="Page navigation example">
				<ul class="pagination justify-content-center pbiblio">
					<li class="pagt">
						<a class="" style="color:#FF7C00;" href="recaudo?paginascer=<?php echo $paginascer - 1; ?>#certificados" aria-label="Previous">
							<span aria-hidden="true">&laquo;</span>
						</a>
					</li>



					<?php
					//muestro los distintos índices de las páginas, si es que hay varias páginas

					for ($i = 1; $i <= $total_paginascer; $i++){
						if($paginascer == $i){
							//si muestro el índice de la página actual, no coloco enlace
					?>
							<li class="paget1"><a class="" href="#" style="color: #fff;background-color: #FF7C00;"><?php echo $i; ?></a></li>
						<?php
						} else {
						?>
							<li class="paget1"><a class="" style="color:#FF7C00;" href="recaudo?paginascer=<?php echo $i; ?>#certificados"><?php echo $i; ?></a></li>
					<?php
						}
						//si el índice no corresponde con la página mostrada actualmente, coloco el enlace para ir a esa página


					}


					?>

					<li class="pagt">
						<a class="" style="color:#FF7C00;" href="recaudo?paginascer=<?php echo $paginascer + 1; ?>#certificados" aria-label="Next">
							<span aria-hidden="true">&raquo;</span>
						</a>
					</li>
				</ul>
			</nav>
			</section>

		<?php }	?>
		</div>
	</div>
	<div class="b-height60"></div>
</section>
<!-- Pasos para paz y salvo -->
<section class="cont-int">
	<a id="pazysalvo"></a>
	<div class="b-height60"></div>
	<div class="container">
		<div class="b-width80 box-center">
			<div class="row">
				<div class="col-sm-7">
					<div class="intitulo middle">
						<img src="assets/img/recaudo/titulo03.png" class="img-fluid">
						<h2 class="txt-naranja"><?php $rssql->MoveNext();
																		echo $rssql->fields["titulo"]; ?></h2>
					</div>
					<!-- contenido ingles / español ===-->
					<div class="b-height15"></div>
					<div class="subtInt">
						<h2><?php echo $rssql->fields["subtitulo"]; ?></h2>
						<div class="b-height10"></div>
						<span class="lineInt bg-naranja"></span>
					</div>
				</div>
				<div class="col-sm-5 sinmgMobil">
					<div class="imgprograma-comercio" style="position: relative;">
						<div class="b-width90 box-center">
							<img src="<?php echo $rssql->fields["img"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid imgfull">
						</div>
					</div>
				</div>
			</div>
			<!-- -->
			<div class="row">
				<div class="col-12 col-sm-7">
					<div class="b-height10"></div>
					<?php echo $rssql->fields["texto1"]; ?>
				</div>
				<div class="col-12 col-sm-5">
					<?php echo $rssql->fields["texto2"]; ?>
				</div>
			</div>
			<div class="b-height60"></div>
		</div><!-- 80% =======-->
	</div><!-- fin container =======-->
</section>
<!-- bloque recaudo -->
<section>
	<div class="row">
		<?php $banners->MoveNext();
		if($banners->fields["estado"] == 1){ ?>
			<a href="<?php echo $banners->fields["vinculo"]; ?>">
				<div class="col-sm-4 inthj sinespa imgBackrecaudo" style="background-image: url(<?php
																																												echo $banners->fields["img"]; ?>) !important;" alt="<?php echo $banners->fields["alt1"]; ?>" title="<?php echo $banners->fields["alt1"]; ?>">
			</a>
		<?php } ?>
	</div>
	<div class="col-sm-8 inthj bg-amarillo">
		<div class="b-height15"></div>
		<div class="b-width75 box-center">
			<div class="b-height30"></div>
			<div class="text-center b-width80 mb-4">
				<img src="<?php $rssql->MoveNext();
									echo $rssql->fields["img"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid">
			</div>
			<?php echo $rssql->fields["texto1"]; ?>
			<div class="b-height30"></div>
		</div>
	</div>
	</div>
	<div class="b-height60"></div>
</section>
<!-- profesionales -->
<section class="titulos">
	<a id="profesionales"></a>
	<div class="container">
		<div class="b-width80 box-center">
			<!-- titulo -->
			<div class="intitulo middle">
				<img src="assets/img/recaudo/titulo04.png" class="img-fluid">
				<div class="texto">
					<h2 class="txt-naranja">Información profesionales <br>de recaudo</h2>
				</div>
				<div class="b-height10"></div>
			</div>
			<!-- colapsables -->
			<div>

				<?php $s = 0;
				while (!$profesionales->EOF){ ?>
					<div class="c-coll collTnt collTnt-naranja bordertop <?php if($s>=5){ echo "oculto2"; } ?>">
						<div class="row align-items-center sinespa">
							<div class="col-10 col-sm-11 align-self-center sinespa">
								<img src="assets/img/recaudo/flechita_naranja.png" class="img-fluid">
								<span class="txt-naranja"><?php echo $profesionales->fields["departamento"]; ?></span>
							</div>
							<div class="col-2 col-sm-1 align-self-center sinespa">
								<div class="d-flex align-items-center">
									<div class="btn-circulo btn-circulo-masmenos btn-circulo-naranja">
										<button role="button" class="btn-coll" data-targetcoll="botonplus<?php echo $s; ?>"></button>
									</div>
								</div>
							</div>
						</div>
						<div id="botonplus<?php echo $s; ?>" class="contenido mostrarInt" style="visibility: visible;">
							<div class="b-height15"></div>
							<div class="c-tabla c-tabla2 table-responsive-sm">
								<table>
									<tbody>
										<?php

										$gestorpersona = $db->Execute("SELECT * FROM gestores WHERE departamento like '" . $profesionales->fields["departamento"] . "'");
										$r = 0;
										while (!$gestorpersona->EOF){ ?>
											<tr>
												<td class="<?php if($r > 0){
																			echo "b-none";
																		} ?>">
													<div class="">
														<h5 class="txt-negro"><strong><?php echo $gestorpersona->fields["nombre"]; ?></strong></h5>
														<p><b class="txt-naranja">Cargo: </b><?php echo $gestorpersona->fields["cargo"]; ?></p>
													</div>
												</td>
												<td class="">
													<p class="mt-4"><b class="txt-naranja">Correo electrónico: </b><?php echo $gestorpersona->fields["correo"]; ?></p>
												</td>
												<td>
													<p class="mt-4">
														<b class="txt-naranja">Teléfono: </b><br class="d-lg-none"><?php echo $gestorpersona->fields["telefono"]; ?>
														<a href="https://wa.me/<?php echo $gestorpersona->fields["telefono"]; ?>" target="_blank" class="pl-2"><img src="assets/img/recaudo/flechita_naranja.png" class="img-fluid"></a>
													</p>
												</td>
											</tr>

										<?php $gestorpersona->MoveNext();
											$r++;
										} ?>

									</tbody>
								</table>
							</div>
						</div>
					</div>
				<?php $s++;
					$profesionales->MoveNext();
				} ?>
			</div>
			<!-- -->
				 <div class="d-flex align-items-center mt-3" id="gestoresmasmenos1">
				<p class="txt-naranja mb-0"><strong>Ver más profesionales</strong></p>
				<div class="btn-circulo-solido btn-circulo-solido-naranja">
					<button role="button" onclick="vergestoresmasmenos(1)">
						<i class="icon i-ver-mas"></i>
					</button>
				</div>
			</div>
		</div><!-- 80% =======-->
	</div><!-- fin container =======-->
	<div class="b-height60"></div>
</section>
<!-- productos -->
<section class="cont-int">
	<a id="sujetos"></a>
	<div class="container">
		<div class="b-width80 box-center">
			<div class="row">
				<div class="col-sm-7">
					<div class="intitulo middle">
						<img src="assets/img/recaudo/titulo03.png" class="img-fluid">
						<h2 class="txt-naranja"><?php $rssql->MoveNext();
																		echo $rssql->fields["titulo"]; ?></h2>
					</div>
					<!-- contenido ingles / español ===-->
					<div class="b-height15"></div>
					<div class="subtInt">
						<h2><?php echo $rssql->fields["subtitulo"]; ?></h2>
						<span class="lineInt bg-naranja"></span>
						<div class="b-height10"></div>
						<?php echo $rssql->fields["texto1"]; ?>
					</div>
				</div>
				<div class="col-sm-5 sinmgMobil">
					<div class="imgprograma-comercio" style="position: relative;">
						<div class="b-width90 box-center">
							<!-- imagen -->
							<div class="c-image d-flex justify-content-center align-items-center h-100">
								<img src="<?php echo $rssql->fields["img"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid">
								<img src="assets/img/recaudo/decoration01.png" class="img-fluid decoration decoration-bottom-right">
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="b-height45"></div>
			<div class="row">
				<div class="col-12 col-md-6">
					<div class="c-tabla c-tabla3 table-responsive-sm">
						<table>
							<tbody>
								<tr>
									<td class="">
										<div class="">
											<img src="assets/img/recaudo/flechita_naranja.png" class="img-fluid mr-3">
											<strong class="h3 txt-naranja">Frutas</strong>
										</div>
									</td>
								</tr>
								<tr>
									<td class="">
										<ul class="c-list-frutas">
											<?php $s = 1;
											while (!$frutas->EOF){ ?>
												<li class="d-flex align-items-center <?php if($s > 10){
																																					echo 'esconder';
																																				} ?>">
													<img src="<?php echo $frutas->fields["img"]; ?>" class="img-fluid">
													<p><span class="txt-naranja"><?php echo $frutas->fields["titulo"]; ?> /</span> <?php echo $frutas->fields["titulo_en"]; ?></p>
												</li>
											<?php $s++;
												$frutas->MoveNext();
											} ?>
										</ul>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
				<div class="col-12 col-md-6">
					<div class="c-tabla c-tabla3 table-responsive-sm">
						<table>
							<tbody>
								<tr>
									<td class="">
										<div class="">
											<img src="assets/img/recaudo/flechita_naranja.png" class="img-fluid mr-3">
											<strong class="h3 txt-naranja">Hortalizas</strong>
										</div>
									</td>
								</tr>
								<tr>
									<td class="">
										<ul class="c-list-frutas">
											<?php $s = 1;
											while (!$hortalizas->EOF){ ?>
												<li class="d-flex align-items-center <?php if($s > 10){
																																					echo 'esconder';
																																				} ?>">
													<img src="<?php echo $hortalizas->fields["img"]; ?>" class="img-fluid">
													<p><span class="txt-naranja"><?php echo $hortalizas->fields["titulo"]; ?> /</span> <?php echo $hortalizas->fields["titulo_en"]; ?></p>
												</li>
											<?php $s++;
												$hortalizas->MoveNext();
											} ?>
										</ul>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</div>
			<div class="b-height15"></div>
			<div class="text-center">
				<div class="c-btnagrandar d-flex align-items-center justify-content-center"	id="botona1">
					<p class="txt-naranja">Ver</p>
					<div class="btn-circulo btn-circulo-masmenos btn-circulo-naranja">
						<button class="verMasMenos" onclick="mostrarfrutasyv(1)" role="button"></button>
					</div>
				</div>
			</div>
			<div class="b-height60"></div>
		</div><!-- 80% =======-->
	</div><!-- fin container =======-->
</section>
<!-- comunicados -->
<section class="cont-int">
<a id="comunicados"></a>
	<div class="container">
		<div class="b-width80 box-center">
 <div class="intitulo middle">
				<img src="assets/img/recaudo/logoc.png" class="img-fluid">
				<div class="texto">
					<h2 class="txt-naranja mt-md-4">Comunicados</h2>
				</div>
			</div>
			<div class="b-height10"></div>
			<!-- colapsables -->
			<div>

				<?php while (!$comunicados->EOF){ ?>
					<div class="c-coll collTnt collTnt-naranja2 bordertop">
						<div class="row sinespa">
							<div class="col-4 col-sm-2 align-self-center sinespa">
								<img src="assets/img/recaudo/flechita_naranja.png" class="img-fluid">
								<img src="assets/img/recaudo/comunicado.png" class="img-fluid">
							</div>
							<div class="col-6 col-sm-9 align-self-center sinespa">
								<h4><strong class="txt-naranja"><?php echo $comunicados->fields["titulo"]; ?></strong></h4>
							</div>
							<div class="col-2 col-sm-1 align-self-center sinespa">
								<div class="btn-circulo btn-circulo-naranja">
									<a target="_blank" href="<?php echo $comunicados->fields["archivo"]; ?>">
										<i class="icon i-arrow-short-down"></i>
									</a>
								</div>
							</div>
						</div>
					</div>
				<?php $comunicados->MoveNext();
				} ?>
				<div class="b-height30"></div>

		<?php if($total_paginascom > 1){ ?>


			<nav aria-label="Page navigation example">
				<ul class="pagination justify-content-center pbiblio">
					<li class="pagt">
						<a class="" style="color:#FF7C00;" href="recaudo?paginascom=<?php echo $paginascom - 1; ?>#videos" aria-label="Previous">
							<span aria-hidden="true">&laquo;</span>
						</a>
					</li>



					<?php
					//muestro los distintos índices de las páginas, si es que hay varias páginas

					for ($i = 1; $i <= $total_paginascom; $i++){
						if($paginascom == $i){
							//si muestro el índice de la página actual, no coloco enlace
					?>
							<li class="paget1"><a class="" href="#" style="color: #fff;background-color: #FF7C00;"><?php echo $i; ?></a></li>
						<?php
						} else {
						?>
							<li class="paget1"><a class="" style="color:#FF7C00;" href="recaudo?paginascom=<?php echo $i; ?>#comunicados"><?php echo $i; ?></a></li>
					<?php
						}
						//si el índice no corresponde con la página mostrada actualmente, coloco el enlace para ir a esa página


					}


					?>

					<li class="pagt">
						<a class="" style="color:#FF7C00;" href="recaudo?paginascom=<?php echo $paginascom + 1; ?>#comunicados" aria-label="Next">
							<span aria-hidden="true">&raquo;</span>
						</a>
					</li>
				</ul>
			</nav>
			</section>

		<?php }	?>
				<!--		<div class="d-flex align-items-center">
					<p class="txt-naranja mb-0"><strong>Ver más informes</strong></p>
					<div class="btn-circulo-solido btn-circulo-solido-naranja">
						<button role="button">
							<i class="icon i-ver-mas"></i>
						</button>
					</div>
				</div> -->
			</div>
		</div><!-- 80% =======-->
	</div><!-- fin container =======-->
	<div class="b-height60"></div>
</section>
<!-- Instructivos y videos -->
<section class="titulos">
	<a id="instructivos"></a>
	<div class="container">
		<div class="b-width80 box-center">
			<!-- titulo -->
			<div class="intitulo middle">
				<img src="assets/img/recaudo/titulo05.png" class="img-fluid">
				<div class="texto">
					<h2 class="txt-naranja mt-md-4">Instructivos y videos</h2>
				</div>
			</div>
			<div class="b-height30"></div>
			<!-- consignación Cuota -->
			<div>
				<div class="row align-items-center">
					<div class="col-12 col-sm-8">
						<div class="subtInt">
							<h2>Instructivo para consignación Cuota de Fomento Hortifrutícola</h2>
							<span class="lineInt bg-naranja"></span>
						</div>
					</div>
				</div>
				<div class="b-height10"></div>

						<?php while(!$categoria1->EOF){
if($categoria1->fields["tipo"]==2){

	?>
				<!-- collapse -->
				<div class="c-coll collTnt collTnt-naranja2 bordertop">
					<div class="row sinespa">
						<div class="col-4 col-sm-2 align-self-center sinespa">
							<img src="assets/img/recaudo/flechita_naranja.png" class="img-fluid">
							<img src="assets/img/recaudo/instructivo.png" class="img-fluid">
						</div>
						<div class="col-6 col-sm-9 align-self-center sinespa">
							<h4><strong class="txt-naranja"><?php echo $categoria1->fields["nombre"]; ?></strong></h4>
						</div>
						<div class="col-2 col-sm-1 align-self-center sinespa">
							<div class="btn-circulo btn-circulo-naranja">
								<a target="_blank" href="<?php echo $categoria1->fields["link"]; ?>">
									<i class="icon i-arrow-short-down"></i>
								</a>
							</div>
						</div>
					</div>
				</div>
<?php }

if($categoria1->fields["tipo"]==1){
?>
				<div class="c-coll collTnt b-none collTnt-naranja2">
					<div class="row sinespa">
						<div class="col-4 col-sm-2 align-self-center sinespa">
							<img src="assets/img/recaudo/flechita_naranja.png" class="img-fluid">
							<img src="/img/contenido/86.png" class="img-fluid">
						</div>
						<div class="col-6 col-sm-9 align-self-center sinespa">
							<h4><strong class="txt-naranja"><?php echo $categoria1->fields["nombre"]; ?></strong></h4>
						</div>
						<div class="col-2 col-sm-1 align-self-center sinespa"></div>
						<div class="col-12">
							<div class="b-height10"></div>
							<div class="box-videoInt">
								<?php echo $categoria1->fields["video"]; ?>
							</div>
						</div>
					</div>
				</div>

<?php }

	$categoria1->MoveNext(); 					}
?>
			</div>
			<div class="b-height30"></div>
			<!-- información Cuota -->
			<div>
				<div class="row align-items-center">
					<div class="col-12 col-sm-8">
						<div class="subtInt">
							<h2>Instructivo para reporte de información Cuota de Fomento Hortifrutícola</h2>
							<span class="lineInt bg-naranja"></span>
						</div>
					</div>
				</div>
				<div class="b-height10"></div>
				<!-- collapse -->
						<?php while(!$categoria2->EOF){
if($categoria2->fields["tipo"]==2){

	?>
				<!-- collapse -->
				<div class="c-coll collTnt collTnt-naranja2 bordertop">
					<div class="row sinespa">
						<div class="col-4 col-sm-2 align-self-center sinespa">
							<img src="assets/img/recaudo/flechita_naranja.png" class="img-fluid">
							<img src="assets/img/recaudo/instructivo.png" class="img-fluid">
						</div>
						<div class="col-6 col-sm-9 align-self-center sinespa">
							<h4><strong class="txt-naranja"><?php echo $categoria2->fields["nombre"]; ?></strong></h4>
						</div>
						<div class="col-2 col-sm-1 align-self-center sinespa">
							<div class="btn-circulo btn-circulo-naranja">
								<a target="_blank" href="<?php echo $categoria2->fields["link"]; ?>">
									<i class="icon i-arrow-short-down"></i>
								</a>
							</div>
						</div>
					</div>
				</div>
<?php }

if($categoria2->fields["tipo"]==1){
?>
				<div class="c-coll collTnt b-none collTnt-naranja2">
					<div class="row sinespa">
						<div class="col-4 col-sm-2 align-self-center sinespa">
							<img src="assets/img/recaudo/flechita_naranja.png" class="img-fluid">
							<img src="/img/contenido/86.png" class="img-fluid">
						</div>
						<div class="col-6 col-sm-9 align-self-center sinespa">
							<h4><strong class="txt-naranja"><?php echo $categoria2->fields["nombre"]; ?></strong></h4>
						</div>
						<div class="col-2 col-sm-1 align-self-center sinespa"></div>
						<div class="col-12">
							<div class="b-height10"></div>
							<div class="box-videoInt">
								<?php echo $categoria2->fields["video"]; ?>
							</div>
						</div>
					</div>
				</div>

<?php }

	$categoria2->MoveNext();
	}
?>


			</div>
		</div><!-- 80% =======-->
	</div><!-- fin container =======-->
	<div class="b-height60"></div>
</section>
<!-- imagen -->
<section>
	<div class="container-fluid sinespa">
		<div class="c-image-full">
			<?php $banners->MoveNext();
			if($banners->fields["estado"] == 1){ ?>
				<img src="<?php
									echo $banners->fields["img"]; ?>" alt="<?php echo $banners->fields["alt1"]; ?>" title="<?php echo $banners->fields["alt1"]; ?>">
			<?php } ?>
		</div>
	</div>
</section>
<!-- preguntas frecuentes -->
<section>
	<a id="preguntas"></a>
	<div class="b-height60"></div>
	<div class="container">
		<div class="b-width80 box-center">
			<div class="intitulo middle">
				<img src="assets/img/recaudo/titulo06.png" class="img-fluid">
				<div class="texto pt-md-3">
					<!-- -->
					<div class="row">
						<div class="col-sm-8">
							<h2 class="txt-naranja">Preguntas frecuentes</h2>
						</div>
					</div>
				</div>
			</div>
			<div class="b-height30"></div>
			<!-- colapsables -->
			<div>

				<?php $e = 0;
				while (!$preguntasfrecuentes->EOF){ ?>
					<div class="c-coll collTnt collTnt-naranja <?php if($e == 0){
																												echo "bordertop";
																											} ?>">
						<div class="row align-items-center sinespa">
							<div class="col-12 col-sm-6 align-self-center sinespa">
								<div class="row">
								 <!-- <img src="assets/img/recaudo/bullet.png" class="img-fluid col-1 col-sm-1 img-bp"> -->
				 <img src="assets/img/recaudo/bullet.png" style="width: 45px;height: 25px;">
									<span class="h5 txt-negro col-11 col-sm-10"><?php echo $preguntasfrecuentes->fields["titulo"]; ?></span>
								</div>
							</div>
							<div class="col-10 col-sm-5 align-self-center sinespa">
								<span class="h5 txt-negro txt-light c-line-left"><?php echo $preguntasfrecuentes->fields["tituloen"]; ?></span>
							</div>
							<div class="col-2 col-sm-1 align-self-center sinespa">
								<div class="d-flex align-items-center">
									<div class="btn-circulo btn-circulo-masmenos btn-circulo-naranja">
										<button role="button" class="btn-coll" data-targetcoll="botonpf<?php echo $preguntasfrecuentes->fields["id"]; ?>"></button>
									</div>
								</div>
							</div>
						</div>
						<div id="botonpf<?php echo $preguntasfrecuentes->fields["id"]; ?>" class="contenido mostrarInt" style="visibility: visible;">
							<div class="b-height15"></div>
							<p>
								<?php echo $preguntasfrecuentes->fields["texto"]; ?> </p>
						</div>
					</div>
				<?php $e++;
					$preguntasfrecuentes->MoveNext();
				} ?>


			</div>
			<div class="b-height30"></div>
			<!-- colapsables -->
			<!--		 <div>
				<h2 class="txt-naranja"><strong>Elementos de la cuota de fomento hortifrutícola</strong></h2>
				<div class="c-coll collTnt collTnt-naranja bordertop">
					<div class="row align-items-center sinespa">
						<div class="col-12 col-sm-6 align-self-center sinespa pr-5">
							<div class="row">
								<img src="assets/img/recaudo/bullet.png" class="img-fluid col-1 col-sm-1 img-bp">
								<span class="h5 txt-negro col-11 col-sm-10">¿Quiénes son los sujetos obligados al pago de la Cuota de Fomento Hortifrutícola?</span>
							</div>
						</div>
						<div class="col-10 col-sm-5 align-self-center sinespa">
							<span class="h5 txt-negro txt-light c-line-left">Who are the subjects obligated to pay the Cuota de Fomento Hortifrutícola?</span>
						</div>
						<div class="col-2 col-sm-1 align-self-center sinespa">
							<div class="d-flex align-items-center">
								<div class="btn-circulo btn-circulo-masmenos btn-circulo-naranja">
									<button role="button" class="btn-coll" data-targetcoll="botonelement1"></button>
								</div>
							</div>
						</div>
					</div>
					<div id="botonelement1" class="contenido mostrarInt" style="visibility: visible;">
						<div class="b-height15"></div>
						<p>
							Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas sagittis, urna interdum dictum molestie, augue mauris vestibulum nunc, eget efficitur purus ante ut est. Curabitur aliquet ornare lacinia. Vestibulum in elementum eros. Nullam id imperdiet arcu. Fusce nisl mi, ultrices a scelerisque ut, volutpat non eros. Maecenas semper libero eros, non consectetur ligula tristique id. Mauris vitae diam sollicitudin felis ornare elementum vel ut augue. Pellentesque non ligula ac orci faucibus tristique. Cras at iaculis ex, et congue erat.
						</p>
					</div>
				</div>

			</div> -->
		</div><!-- 80% =======-->
	</div><!-- fin container =======-->
	<div class="b-height60"></div>
</section>
<!-- pasarela de pagos
<section>
	<a id="inversion"></a>
	<div class="container">
		<div class="b-width80 box-center">
			<div class="row align-items-center">
				<div class="col-sm-7">
					<div class="intitulo middle">
						<img src="assets/img/recaudo/titulo07.png" class="img-fluid">
						<h2 class="txt-naranja"><?php $rssql->MoveNext();
																		echo $rssql->fields["titulo"]; ?></h2>
		 -->	 <!--	</div>
					<div class="prebox">
						<h4 class="txt-naranja"><strong><?php echo $rssql->fields["subtitulo"]; ?></strong></h4>
						<!-- -->
					<!--		 <div class="btn-arrow btn-arrow-right btn-arrow-naranja">
							<a href="https://checkout.wompi.co/l/kPbz5l" target="_blank">
								<i class="icon i-arrow-large-right"></i>
							</a>
						</div>
					</div>
				</div>
				<div class="col-sm-5">
					<img src="<?php echo $rssql->fields["img"]; ?>" class="img-fluid">
				</div>
			</div>
		</div>
	</div>
	<div class="b-height30"></div>
</section> -->
<?php while (!$rssqlnuevo->EOF){ ?>
	<div class="b-height30"></div>
	<section class="cont-int">
		<div class="container">
			<div class="b-width80 box-center">
				<div class="row">
					<div class="col-sm-12">
						<div class="subtInt">
							<h2><?php echo $rssqlnuevo->fields["titulo"];	?></h2>
							<h3><?php echo $rssqlnuevo->fields["subtitulo"];	?></h3>
							<span class="lineInt BackintVerde1"></span>
						</div>
						<!-- contenido ingles / español ===-->
						<div class="b-height15"></div>
						<?php if($rssqlnuevo->fields["texto1en"] != ""){ ?>
							<ul class="nav proycidioma" id="pills-tab" role="tablist">
								<li class="nav-item btn-circulo btn-circulo-idioma btn-circulo-idioma-verde" role="presentation">
									<button role="button" class="inglesEspanol active" id="pills-qsesp-tab" data-toggle="pill" href="#pills-qsesp" role="tab" aria-controls="pills-qsesp" aria-selected="true" data-targetidioma="esp">
										<i class="icon i-esp"></i>
									</button>
								</li>
								<li class="btn-circulo btn-circulo-idioma btn-circulo-idioma-verde" role="presentation">
									<button role="button" class="inglesEspanol" id="pills-qseng-tab" data-toggle="pill" href="#pills-qseng" role="tab" aria-controls="pills-qseng" aria-selected="false" data-targetidioma="eng">
										<i class="icon i-eng"></i>
									</button>
								</li>
							</ul>
						<?php } ?>
						<div class="b-height10"></div>
					</div>
				</div>
				<div class="row">
					<div class="col-sm-12">
						<div class="tab-content" id="pills-tabContent" style="border: 0;">
							<div class="tab-pane fade show active" id="pills-qsesp" role="tabpanel" aria-labelledby="pills-qsesp-tab">
								<?php echo $rssqlnuevo->fields["texto1"]; ?>
							</div>

							<?php if($rssqlnuevo->fields["texto1en"] != ""){ ?>
								<div class="tab-pane fade" id="pills-qseng" role="tabpanel" aria-labelledby="pills-qseng-tab">
									<?php echo $rssqlnuevo->fields["texto1en"]; ?>
								</div>
							<?php } ?>
						</div>
					</div>
				</div><!-- 80% =======-->
			</div><!-- fin container =======-->
	</section>
	<div class="b-height15"></div>
	<section>
		<div class="container">
			<div class="b-width80 box-center">
				<?php if($rssqlnuevo->fields["img"] != ""){ ?><img src="<?php echo $rssqlnuevo->fields["img"]; ?>" alt="<?php echo $rssqlnuevo->fields["alt1"]; ?>" title="<?php echo $rssqlnuevo->fields["alt1"]; ?>" class="img-fluid"> <?php } ?>
				<div class="d-flex justify-content-around">
					<!-- boton ver completo verde -->
					<!--<div class="c-btnagrandar d-flex align-items-center">
						<p class="txt-verde">Ver</p>
						<div class="btn-circulo btn-circulo-verde">
							<a href="#">
								<i class="icon i-arrow-short-down"></i>
							</a>
						</div>
					</div> -->
				</div>
			</div><!-- 80% =======-->
		</div><!-- fin container =======-->
	</section>
	<div class="b-height30"></div>

<?php $rssqlnuevo->MoveNext();
} ?>
<!-- footer -->
<section>
	<div class="container-fluid sinespa">
		<div class="b-height15"></div>
		<div class="imgfoot">
			<div class="container">
				<div class="anc85">
					<div class="box-texto-foot" style="top: 100px !important;">
						<div class="texto-t">
							<span><?php $rssql->MoveNext();
										echo $rssql->fields["titulo"]; ?></span>
							<p><?php echo $rssql->fields["subtitulo"]; ?></p>
						</div>
						<a href="<?php echo $vinculolafiliece; ?>" class="boton2"> <img src="assets/img/Grupo 4616.png" style="top: 100px !important;right:400px !important;"></a>
					</div>
				</div>
			</div>
			<?php $banners->MoveNext();
			if($banners->fields["estado"] == 1){ ?>
				<a target="_blank" href="<?php echo $banners->fields["vinculo"]; ?>"><img src="<?php
																																												echo $banners->fields["img"]; ?>" alt="<?php echo $banners->fields["alt1"]; ?>" title="<?php echo $banners->fields["alt1"]; ?>" class="back-imgboot"></a>
			<?php } ?>
		</div>
	</div>
</section>
<div class="clearfix"></div>

<script>
 $(".oculto").hide();
	$(".oculto2").hide();
	 $('.esconder').attr('style','display:none !important');
	function mostrarfrutasyv(val){

		if(val==1){

		 $(".esconder").show();
		 $("#botona1").html('<p class="txt-naranja">Ver</p><div class="btn-circulo btn-circulo btn-circulo-naranja"><button class="verMasMenos" onclick="mostrarfrutasyv(0)" role="button">-</button></div>');
	}

			if(val==0){

		 $('.esconder').attr('style','display:none !important');
		 $("#botona1").html('<p class="txt-naranja">Ver</p><div class="btn-circulo btn-circulo-masmenos btn-circulo-naranja"><button	onclick="mostrarfrutasyv(1)" role="button"></button></div>');
	}



	}
	function vermasmenosleyes(val){
	if(val==1){
	$(".oculto").show();

 $("#botonmasmenosley").html("<p class='txt-naranja mb-0'><strong>Ver menos informes</strong></p><div class='btn-circulo-solido btn-circulo-solido-naranja'><button role='button' onclick='vermasmenosleyes(0)'><i class='icon i-ver-menos'></i></button></div>");

	}
		if(val==0){
	$(".oculto").hide();

 $("#botonmasmenosley").html("<p class='txt-naranja mb-0'><strong>Ver más informes</strong></p><div class='btn-circulo-solido btn-circulo-solido-naranja'><button role='button' onclick='vermasmenosleyes(1)'><i class='icon i-ver-mas'></i></button></div>");

	}
	}

	function vergestoresmasmenos(val){
		if(val==1){
	$(".oculto2").show();

 $("#gestoresmasmenos1").html("<p class='txt-naranja mb-0'><strong>Ver menos profesionales</strong></p><div class='btn-circulo-solido btn-circulo-solido-naranja'><button role='button' onclick='vergestoresmasmenos(0)'><i class='icon i-ver-menos'></i></button></div>");

	}

			if(val==0){
	$(".oculto2").hide();

 $("#gestoresmasmenos1").html("<p class='txt-naranja mb-0'><strong>Ver más profesionales</strong></p><div class='btn-circulo-solido btn-circulo-solido-naranja'><button role='button' onclick='vergestoresmasmenos(1)'><i class='icon i-ver-mas'></i></button></div>");

	}

	}




</script>