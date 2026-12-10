<script async src="https://www.googletagmanager.com/gtag/js?id=G-8JE9E6WFTB"></script>
<script>
	window.dataLayer = window.dataLayer || [];

	function gtag() {
		dataLayer.push(arguments);
	}
	gtag('js', new Date());
	gtag('config', 'G-8JE9E6WFTB');
</script>
<?php
$bannershome = $db->Execute("SELECT * FROM bannersHome WHERE seccion=1 AND estado=1");
$bannershomenuevos = $db->Execute("SELECT * FROM bannersHome WHERE seccion=111 AND estado=1 AND posicion=0");
$bannershomenuevos1 = $db->Execute("SELECT * FROM bannersHome WHERE seccion=111 AND estado=1 AND posicion=1");
$sliders = $db->Execute("SELECT * FROM sliders WHERE estado=1 ORDER BY orden ASC");
$rssql = $db->Execute("SELECT * FROM contenidos WHERE seccion=1");
$aliados = $db->Execute("SELECT * FROM aliados WHERE estado=1 ORDER BY orden");
$redes = $db->Execute("SELECT * FROM redes");
$certificaciones = $db->Execute("SELECT * FROM certificaciones WHERE estado=1 ORDER BY orden");
$noticias = $db->Execute("SELECT top 5 * FROM noticias WHERE estado=1 AND tipo<>2 ORDER BY fecha DESC");
$eventos = $db->Execute("SELECT top 5 * FROM eventos WHERE estado=1 ORDER BY fecha DESC");
$revistas = $db->Execute("SELECT top 5 * FROM revistas WHERE estado=1 ORDER BY fecha DESC");
$comasano = $db->Execute("SELECT top 3 * FROM comasano WHERE estado=1 ORDER BY creado DESC");
$rssqlnuevo = $db->Execute("SELECT * FROM contenidos WHERE seccion=1 AND estado=1 AND nuevocontenido=1");
$frutasfaltantes = $db->Execute("SELECT * FROM contenidos WHERE seccion=1 AND estado=1 AND id IN (139,140,141)");
$mujeresninos = $db->Execute("SELECT * FROM contenidos WHERE seccion=1 AND estado=1 AND id IN (165,166)");
$where = "WHERE 1=1 ";
if (isset($_POST["anocurso"]) && $_POST["anocurso"] > 0) {
	$where .= " AND ano=" . $_POST["anocurso"];
}
$estadisticas = $db->Execute("SELECT top 1 * FROM estadisticas " . $where . " ORDER BY ano DESC");
$estadisticas11 = $db->Execute("SELECT ano FROM estadisticas ORDER BY ano DESC");

// Para ajustar arreglo de circulos
$datos = [];
while (!$rssql->EOF) {
	$datos[] = [
		'img' => $rssql->fields['img'],
		'alt1' => $rssql->fields['alt1'],
		'titulo' => $rssql->fields['titulo'],
		'subtitulo' => $rssql->fields['subtitulo'],
		'texto1' => $rssql->fields['texto1']
	];
	$rssql->MoveNext();
}
?>
<meta name="description" content="Trabajamos por el desarrollo integral de la hortifrutícultura colombiana Fondo Nacional de Fomento Hortifrutícola, su cuota bien invertida.">
<meta name="keywords" content="FNFH,Recaudo,Plan Nacional de Fomento Hortifrutícola">

<!--css para fila redes sociales-->
<style>
	.col-sm-13 {
		-ms-flex: 0 0 25%;
		flex: 0 0 25%;
		max-width: 20%;
	}
</style>

<section>
	<div class="container-fluid sinespa">
		<div class="box-titulo">
			<div class="b-width85">
				<div class="row ttlo">
					<div class="col-sm-4 align-self-center offset-1" style="text-align: right;">
						<img src="assets/img/home-Icono01.png" class="iconlg img-fluid">
						<!--<img src="<?php echo $rssql->fields["img"]; ?>" class="iconlg img-fluid">-->
						<img src="<?php echo $datos[0]['img']; ?>" class="iconlg img-fluid">
					</div>
					<div class="col-sm-7 sinespa">
						<!--<h1 class="titu tverd1"><?php echo $rssql->fields["titulo"]; ?><span class="tgris1"><?php echo $rssql->fields["subtitulo"]; ?></span></h1>-->
						<h1 class="titu tverd1"><?php echo $datos[0]['titulo']; ?><span class="tgris1"><?php echo $datos[0]['subtitulo']; ?></span>
						</h1>
					</div>
				</div>
			</div><!-- fin width 80%-->
		</div>
	</div><!-- fin container-->
</section>

<section class="pc">

	<!--carrusel-->
	<div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
		<div class="carousel-inner">
			<?php
			$z = 1;
			while (!$sliders->EOF) {
				// Determinar la imagen que se usará dependiendo del dispositivo
				$imageSrc = isset($_SERVER['HTTP_USER_AGENT']) && preg_match('/Mobi|Android/i', $_SERVER['HTTP_USER_AGENT'])
					? $sliders->fields["imgm"]
					: $sliders->fields["img"];

				// Almacenar datos en arreglos
				$arrsn[] = $sliders->fields["nombre"];
				$arrsd[] = $sliders->fields["descripcion"];
				$arrsv[] = $sliders->fields["vinculo"];
				$arrsmob[] = $sliders->fields["imgm"];
				$arrsmobalt[] = $sliders->fields["alt1"];
			?>
				<div class="carousel-item <?php if ($z == 1) {
												echo "active";
											} ?>">
					<a href="<?php echo $sliders->fields['vinculo']; ?>" target="_blank">
						<img src="<?php echo $imageSrc; ?>"
							alt="<?php echo $sliders->fields["alt1"]; ?>"
							class="d-block w-100 img-fluid">
					</a>

				</div>
			<?php
				$z++;
				$sliders->MoveNext();
			} ?>
		</div>
		<div class="carousel-indicators">
			<?php for ($i = 0; $i < $z - 1; $i++) { ?>
				<button type="button" data-bs-target="#carouselExample" data-bs-slide-to="<?php echo $i; ?>"
					class="<?php if ($i == 0) echo 'active'; ?>" aria-current="true" aria-label="Slide <?php echo $i + 1; ?>"></button>
			<?php } ?>
		</div>
		<button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
			<span class="carousel-control-prev-icon" aria-hidden="true"></span>
			<span class="visually-hidden">Previous</span>
		</button>
		<button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
			<span class="carousel-control-next-icon" aria-hidden="true"></span>
			<span class="visually-hidden">Next</span>
		</button>
	</div>
	<!--fin carrusel-->

	<!--Botones bajo el carrusel-->
	<div></div>
	<ul class="row nav pillsHome" style="--bs-gutter-x: 0rem !important;" id="pills-tab" role="tablist">
		<li class="nav-item col-sm-4 sinespa">
			<span class="box-bnnr verde1 act1" id="pills-Invest-tab">
				<img src="assets/img/iconHoja.svg" class="hoja img-fluid">
				<h2><?php $rssql->Move(1);
					echo $arrsn[0]; ?></h2>
				<p><?php echo $arrsd[0]; ?><span class="line"></span></p>
				<div class="btn-arrow btn-arrow-right btn-arrow-blanco"><a href="<?php echo $arrsv[0]; ?>"><i class="icon i-arrow-large-right"></i></a></div>
			</span>
		</li>
		<li class="nav-item col-sm-4 sinespa" role="presentation">
			<span class="box-bnnr mg act2 amarillo1" id="pills-asist-tab">
				<img src="assets/img/iconHoja.svg" class="hoja img-fluid">
				<h2><?php $rssql->move(2);
					echo $arrsn[1]; ?></h2>
				<p><?php echo $arrsd[1]; ?><span class="line"></span></p>
				<div class="btn-arrow btn-arrow-right btn-arrow-blanco"><a href="<?php echo $arrsv[1]; ?>"><i class="icon i-arrow-large-right"></i></a></div>
			</span>
		</li>
		<li class="nav-item col-sm-4 sinespa" role="presentation">
			<span class="box-bnnr act3 naranja1" id="pills-transf-tab">
				<img src="assets/img/iconHoja.svg" class="hoja img-fluid">
				<h2><?php $rssql->move(3);
					echo $arrsn[2]; ?></h2>
				<p><?php echo $arrsd[2]; ?><span class="line"></span></p>
				<div class="btn-arrow btn-arrow-right btn-arrow-blanco"><a href="<?php echo $arrsv[2]; ?>"><i class="icon i-arrow-large-right"></i></a></div>
			</span>
		</li>
		<!--<li class="nav-item col-sm-3 sinespa" role="presentation">
			<span class="box-bnnr mg act2 amarillo1" id="pills-transf-tab" data-toggle="pill" href="#pills-Invest4" role="tab" aria-controls="pills-Invest4" aria-selected="false">
				<img src="assets/img/iconHoja.svg" class="hoja img-fluid">
				<h2><?php $rssql->move(4);
					echo $arrsn[3]; ?></h2>
				<p><?php echo $arrsd[3]; ?><span class="line"></span></p>
				<div class="btn-arrow btn-arrow-right btn-arrow-blanco"><a href="<?php echo $arrsv[3]; ?>"><i class="icon i-arrow-large-right"></i></a></div>
			</span>
		</li>-->
	</ul>
</section>
<section>
	<!--mobil-->
	<!-- banner mobil==================================-->
	<!-- Top content -->

	<div class="sliderbanner">

		<div class="sinespa">
			<img src="<?php $rssql->move(1);
						echo $arrsmob[0]; ?>" alt="<?php echo $arrsmobalt[0]; ?>" class="img-fluid jcajustama1" />
			<div class="box-bnnr verde1">
				<img src="assets/img/iconHoja.svg" class="hoja img-fluid" />
				<h2><?php echo $arrsn[0]; ?></h2>
				<p><?php echo $arrsd[0]; ?> <span class="line"></span></p>
				<div class="btn-arrow btn-arrow-right btn-arrow-blanco"><a href="<?php echo $arrsv[0]; ?>"><i class="icon i-arrow-large-right"></i></a></div>
			</div>
		</div>
		<div class="sinespa">
			<img src="<?php $rssql->move(2);
						echo $arrsmob[1]; ?>" alt="<?php echo $arrsmobalt[1]; ?>" class="img-fluid jcajustama1" />
			<div class="box-bnnr mg amarillo1">
				<img src="assets/img/iconHoja.svg" class="hoja img-fluid" />
				<h2><?php echo $arrsn[1]; ?></h2>
				<p><?php echo $arrsd[1]; ?><span class="line"></span></p>
				<div class="btn-arrow btn-arrow-right btn-arrow-blanco"><a href="<?php echo $arrsv[1]; ?>"><i class="icon i-arrow-large-right"></i></a></div>
			</div>
		</div>
		<div class="sinespa">
			<img src="<?php $rssql->move(3);
						echo $arrsmob[2]; ?>" alt="<?php echo $arrsmobalt[2]; ?>" class="img-fluid jcajustama1" />
			<div class="box-bnnr naranja1">
				<img src="assets/img/iconHoja.svg" class="hoja img-fluid" />
				<h2><?php echo $arrsn[2]; ?></h2>
				<p><?php echo $arrsd[2]; ?> <span class="line"></span></p>
				<div class="btn-arrow btn-arrow-right btn-arrow-blanco"><a href="<?php echo $arrsv[2]; ?>"><i class="icon i-arrow-large-right"></i></a></div>
			</div>
		</div>
		<!--new-->
		<div class="sinespa">
			<img src="<?php $rssql->move(4);
						echo $arrsmob[3]; ?>" alt="<?php echo $arrsmobalt[3]; ?>" class="img-fluid jcajustama1" />
			<div class="box-bnnr verde1">
				<img src="assets/img/iconHoja.svg" class="hoja img-fluid" />
				<h2><?php echo $arrsn[0]; ?></h2>
				<p><?php echo $arrsd[0]; ?> <span class="line"></span></p>
				<div class="btn-arrow btn-arrow-right btn-arrow-blanco"><a href="<?php echo $arrsv[0]; ?>"><i class="icon i-arrow-large-right"></i></a></div>
			</div>
		</div>
		<div class="sinespa">
			<img src="<?php $rssql->move(5);
						echo $arrsmob[4]; ?>" alt="<?php echo $arrsmobalt[4]; ?>" class="img-fluid jcajustama1" />
			<div class="box-bnnr mg amarillo1">
				<img src="assets/img/iconHoja.svg" class="hoja img-fluid" />
				<h2><?php echo $arrsn[1]; ?></h2>
				<p><?php echo $arrsd[1]; ?><span class="line"></span></p>
				<div class="btn-arrow btn-arrow-right btn-arrow-blanco"><a href="<?php echo $arrsv[1]; ?>"><i class="icon i-arrow-large-right"></i></a></div>
			</div>
		</div>
		<div class="sinespa">
			<img src="<?php $rssql->move(3);
						echo $arrsmob[5]; ?>" alt="<?php echo $arrsmobalt[2]; ?>" class="img-fluid jcajustama1" />
			<div class="box-bnnr naranja1">
				<img src="assets/img/iconHoja.svg" class="hoja img-fluid" />
				<h2><?php echo $arrsn[2]; ?></h2>
				<p><?php echo $arrsd[2]; ?> <span class="line"></span></p>
				<div class="btn-arrow btn-arrow-right btn-arrow-blanco"><a href="<?php echo $arrsv[2]; ?>"><i class="icon i-arrow-large-right"></i></a></div>
			</div>
		</div>
		<!--fin-->
	</div>
</section>

<script>
	var aj1 = 0;
	$(function() {
		$('.jcajustama1').map(function() {
			if ($(this).height() > aj1) aj1 = $(this).height();
		});
		$('.jcajustama1').height(aj1);
	});
</script>
<!-- FIN productos==================================-->

<div class="b-height30"></div>
<!-- Banners Home -->
<?php while (!$bannershomenuevos1->EOF) { ?>
	<section class="publicidad-2">
		<div class="container">
			<div class="b-width85 box-center" title="<?php echo $bannershomenuevos1->fields["alt1"]; ?>">
				<p class="publi"><?php echo $bannershomenuevos1->fields["titulo"]; ?></p>
				<a target="_blank" href="<?php echo $bannershomenuevos1->fields["vinculo"]; ?>">
					<picture>
						<source media="(max-width: 767px)" srcset="<?php echo $bannershomenuevos1->fields["imgmobil"]; ?>">
						</source>
						<img alt="<?php echo $bannershomenuevos1->fields["alt1"]; ?>" title="<?php echo $bannershomenuevos1->fields["alt1"]; ?>" src="<?php echo $bannershomenuevos1->fields["img"]; ?>" class="img-fluid" />
					</picture>
				</a>
			</div>
		</div>
	</section>
	<br>
<?php $bannershomenuevos1->MoveNext();
} ?>
<div class="container">
	<div class="row afiliese">
		<?php if ($bannershome->fields["estado"] == 1) { ?>
			<div class="col-sm-6">
				<div class="box-imagen" title="<?php echo $bannershome->fields["alt1"]; ?>">
					<a href="<?php echo $bannershome->fields["vinculo"]; ?>"><img alt="<?php echo $bannershome->fields["alt1"]; ?>" title="<?php echo $bannershome->fields["alt1"]; ?>" src="<?php echo $bannershome->fields["img"]; ?>" class="img-fluid"></a>
				</div>
			</div>
		<?php } ?>
		<?php $bannershome->MoveNext();
		if ($bannershome->fields["estado"] == 1) { ?>
			<div class="col-sm-6">
				<div class="box-couta" title="<?php echo $bannershome->fields["alt1"]; ?>">
					<?php echo $bannershome->fields["texto"]; ?>
					<a href="<?php echo $bannershome->fields["vinculo"]; ?>"><img alt="<?php echo $bannershome->fields["alt1"]; ?>" title="<?php echo $bannershome->fields["alt1"]; ?>" src="<?php echo $bannershome->fields["img"]; ?>" class="imgCuota img-fluid"></a>
				</div>
			</div>
		<?php } ?>
	</div>
</div>
<!-- fin bq (afiliese) -->


<!-- Banners Home -->
<?php while (!$bannershomenuevos->EOF){ 
?>
<section class="publicidad-2">
		<div class="container">
			<div class="b-width85 box-center" title="<?php echo $bannershomenuevos->fields["alt1"]; 
														?>">
				<p class="publi"><?php echo $bannershomenuevos->fields["titulo"]; 
									?></p>
				<a target="_blank" href="<?php  echo $bannershomenuevos->fields["vinculo"]; 
											?>">
					<picture>
						<source media="(max-width: 767px)" srcset="<?php echo $bannershomenuevos->fields["imgmobil"]; 
																	?>"></source>
						<img alt="<?php echo $bannershomenuevos->fields["alt1"]; 
									?>" title="<?php echo $bannershomenuevos->fields["alt1"]; 
												?>" src="<?php echo $bannershomenuevos->fields["img"]; 
															?>" class="img-fluid">
					</picture>
				</a>
			</div>
		</div>
	</section>
	<br>
<?php $bannershomenuevos->MoveNext();} 
?>

<!-- Banner afiliese estadísticas -->
<section class="px-2 px-lg-0">
	<div class="container">
		<div class="row bg-light">
			<div class="col-12 col-lg-6 p-0">
				<img src="assets/img/img-home-banner-powerbi-3.jpg" style="object-fit: cover;" alt="" class="w-100 h-100">
			</div>
			<div class="col-12 col-lg-6">
				<div class="p-4 d-flex flex-column justify-content-center align-items-start h-100">
					<h3 class="font-italic" style="font-family: 'Noto Serif', serif; font-size: 35px; color: #77c324;">Estadísticas del sector hortofrutícola</h3>
					<p>Aquí podrá encontrar las principales cifras del sector hortifrutícola, con datos actualizados sobre producción, comercio y tendencias del mercado.</p>
					<div class="btn-arrow btn-arrow-right btn-arrow-verde">
						<a href="estadisticas-del-sector" class="text-decoration-none"><i class="icon i-arrow-large-right"></i></a>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>


<!-- Noticias -->
<section title="Sección de noticias sobre Asohofrucol, el FNFH, el PNFH y relacionadas.">
	<div class="container pc">
		<div class="b-width85 box-center">
			<div class="b-height60"></div>
			<div class="titulosect tamarillo">
				<img src="assets/img/iconh2-1.png" class="img-fluid">
				<h2>Noticias <span>/ News</span></h2>
			</div>
			<div class="b-height15"></div>
			<div class="noti">
				<div class="partNot1" id="textpartNot1">
					<span><?php echo $etiqueta1 = $noticias->fields["etiqueta"]; ?></span>
					<p><?php echo $titulo1 = $noticias->fields["titulo"];
						$subtitulo1 = $noticias->fields["subtitulo"]; ?></p>
					<div class="btn-arrow btn-arrow-right btn-arrow-amarillo">
						<a href="noticia?id=<?php echo $id1 = $noticias->fields["id"]; ?>"><i class="icon i-arrow-large-right"></i></a>
					</div>
				</div>
				<div class="partNot2" style="background-image: url(<?php echo $imgnota1 = $noticias->fields["img"];
																	$imgalt1 = $noticias->fields["alt1"]; ?>) !important;"></div>
				<div class="partNot3"></div>
				<div class="partNot4">
					<div class="boxpartNot4Img" style="background-image: url(<?php $noticias->MoveNext();
																				echo $imgnota2 = $noticias->fields["img"];
																				$imgalt2 = $noticias->fields["alt1"]; ?>) !important;" title="<?php echo $noticias->fields["alt1"]; ?>"></div>
					<div class="boxpartNot4Text" id="">
						<span><?php echo $etiqueta2 = $noticias->fields["etiqueta"]; ?></span>
						<p><?php $subtitulo2 = $noticias->fields["subtitulo"];
							$titulo2 = $noticias->fields["titulo"];
							echo $titulo2; ?></p>
						<div class="btn-arrow btn-arrow-right btn-arrow-amarillo">
							<a href="noticia?id=<?php echo $id2 = $noticias->fields["id"]; ?>"><i class="icon i-arrow-large-right"></i></a>
						</div>
					</div>
				</div>
			</div>
			<div class="b-height10"></div>
			<div class="partNot5">
				<div class="row sinespa">
					<div class="col-sm-5 imgNota sinespa" style="background-image: url(<?php $noticias->MoveNext();
																						echo $imgnota3 = $noticias->fields["img"];
																						$imgalt3 = $noticias->fields["alt1"]; ?>) !important;" title="<?php echo $noticias->fields["alt1"]; ?>"></div>
					<div class="col-sm-7 sinespa">
						<div class="textNota">
							<span><?php echo $etiqueta3 = $noticias->fields["etiqueta"]; ?></span>
							<p><?php $subtitulo3 = $noticias->fields["subtitulo"];
								$titulo3 = $noticias->fields["titulo"];
								echo $titulo3; ?></p>
							<div class="btn-arrow btn-arrow-right btn-arrow-amarillo">
								<a href="noticia?id=<?php echo $id3 = $noticias->fields["id"]; ?>"><i class="icon i-arrow-large-right"></i></a>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="subpartNot5-1"></div>
			<div class="partNot6">
				<div class="box-2do">
					<span> <?php $noticias->MoveNext();
							echo $etiqueta4 = $noticias->fields["etiqueta"]; ?></span>
					<p class="t2"><?php $subtitulo4 = $noticias->fields["subtitulo"];
									$titulo4 = $noticias->fields["titulo"];
									echo $titulo4; ?></p>
					<div class="fflecha">
						<div class="btn-arrow btn-arrow-right btn-arrow-blanco">
							<a href="noticia?id=<?php echo $id4 = $noticias->fields["id"]; ?>"><i class="icon i-arrow-large-right"></i></a>
						</div>
					</div>
				</div>
				<div class="b-height10"></div>
				<div class="box-2do">
					<span> <?php $noticias->MoveNext();
							echo $etiqueta5 = $noticias->fields["etiqueta"]; ?></span>
					<p class="t2"><?php $subtitulo5 = $noticias->fields["subtitulo"];
									$titulo5 = $noticias->fields["titulo"];
									echo $titulo5; ?></p>
					<div class="fflecha">
						<div class="btn-arrow btn-arrow-right btn-arrow-blanco">
							<a href="noticia?id=<?php echo $id5 = $noticias->fields["id"]; ?>"><i class="icon i-arrow-large-right"></i></a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="container mobil">
		<div class="b-width85 box-center">
			<div class="b-height15"></div>
			<div class="titulosect tamarillo">
				<img src="assets/img/iconh2-1.png" class="img-fluid" />
				<h2>Noticias <span>/ News</span></h2>
			</div>
			<div class="b-height15"></div>
			<div class="noti-mobil">
				<img src="<?php echo $imgnota1; ?>" alt="<?php echo $imgalt1; ?>" title="<?php echo $imgalt1; ?>" class="img-fluid" />
			</div>
			<div class="noti-text-mobil">
				<span><?php echo $etiqueta1; ?></span>
				<p class="noti-text1"><?php echo $titulo1; ?></p>
				<p class="noti-text2"><?php echo $subtitulo1; ?></p>
				<div class="btn-arrow btn-arrow-right btn-arrow-amarillo">
					<a href="noticias?id=<?php echo $id1; ?>"><i class="icon i-arrow-large-right"></i></a>
				</div>
			</div>
			<div class="b-height15"></div>
			<div class="noti-mobil">
				<img src="<?php echo $imgnota2; ?>" alt="<?php echo $imgalt2; ?>" title="<?php echo $imgalt2; ?>" class="img-fluid">
			</div>
			<div class="noti-text-mobil">
				<span><?php echo $etiqueta2; ?></span>
				<p class="noti-text3"><?php echo $titulo2; ?></p>
				<div class="btn-arrow btn-arrow-right btn-arrow-amarillo">
					<a href="noticias?id=<?php echo $id2; ?>"><i class="icon i-arrow-large-right"></i></a>
				</div>
			</div>
			<div class="b-height15"></div>
			<div class="noti-mobil"></div>
			<div class="noti-text-mobil">
				<span><?php echo $etiqueta3; ?></span>
				<p class="noti-text3"><?php echo $titulo3; ?></p>
				<p class="noti-text2"><?php echo $subtitulo3; ?></p>
				<div class="btn-arrow btn-arrow-right btn-arrow-amarillo">
					<a href="noticias?id=<?php echo $id3; ?>"><i class="icon i-arrow-large-right"></i></a>
				</div>
			</div>
			<div class="b-height15"></div>
			<div class="box-2do">
				<span> <?php echo $etiqueta4; ?></span>
				<p class="t2"><?php echo $titulo4; ?></p>
				<div class="btn-arrow btn-arrow-right btn-arrow-blanco">
					<a href="noticias?id=<?php echo $id4; ?>"><i class="icon i-arrow-large-right"></i></a>
				</div>
				<div class="clearfix"></div>
			</div>
			<div class="b-height15"></div>
			<div class="box-2do">
				<span> <?php echo $etiqueta5; ?></span>
				<p class="t2"><?php echo $titulo5; ?></p>
				<div class="btn-arrow btn-arrow-right btn-arrow-blanco">
					<a href="noticias?id=<?php echo $id5; ?>"><i class="icon i-arrow-large-right"></i></a>
				</div>
				<div class="clearfix"></div>
			</div>
		</div>
	</div>
</section>

<!-- Biblioteca -->
<section>
	<div class="b-height30"></div>
	<div class="container">
		<div class="b-width85 box-center">
			<div class="titulosect trojo">
				<img src="assets/img/iconh2-2.png" class="img-fluid otrot" />
				<h2>Biblioteca Virtual <span>/ Virtual Library</span></h2>
			</div>
		</div>
	</div>
	<div class="b-height10"></div>
	<div class="row sinespa pc" style="--bs-gutter-x: 0rem !important;">
		<div class="col-sm-3 sinespa">
			<div class="box-vd">
				<img src="assets/img/iconbtca1bn.png" class="lb1 img-fluid" />
				<p>Fotos <span>Photos</span></p>
				<div class="btn-circulo-solido btn-circulo-solido-rojo" style="display: block; margin: 0 auto;">
					<button role="button" onclick="window.location='biblioteca#fotos'"><i class="icon i-ver-mas"></i></button>
				</div>
			</div>
		</div>
		<div class="col-sm-3 sinespa">
			<div class="box-vd">
				<img src="assets/img/iconbtca2bn.png" class="lb2 img-fluid" />
				<p>Videos <span>Videos</span></p>
				<div class="btn-circulo-solido btn-circulo-solido-rojo" style="display: block; margin: 0 auto;">
					<button role="button" onclick="window.location='biblioteca#videos'"><i class="icon i-ver-mas"></i></button>
				</div>
			</div>
		</div>
		<div class="col-sm-3 sinespa">
			<div class="box-vd">
				<img src="assets/img/iconbtca3bn.png" class="lb3 img-fluid" />
				<p>Podcast <span>Podcast</span></p>
				<div class="btn-circulo-solido btn-circulo-solido-rojo" style="display: block; margin: 0 auto;">
					<button role="button" onclick="window.location='biblioteca#podcast'"><i class="icon i-ver-mas"></i></button>
				</div>
			</div>
		</div>
		<div class="col-sm-3 sinespa">
			<div class="box-vd">
				<img src="assets/img/iconbtca4bn.png" class="lb4 img-fluid" />
				<p>Libros <span>Books</span></p>
				<div class="btn-circulo-solido btn-circulo-solido-rojo" style="display: block; margin: 0 auto;">
					<button role="button" onclick="window.location='biblioteca#libros'"><i class="icon i-ver-mas"></i></button>
				</div>
			</div>
		</div>
	</div>

	<!-- slider mobil-->
	<div class="sliderverde">
		<div class="box-vd">
			<img src="assets/img/iconbtca1bn.png" class="lb1 img-fluid" />
			<p>Fotos <span>Photos</span></p>
			<div class="btn-circulo-solido btn-circulo-solido-rojo" style="display: block; margin: 0 auto;">
				<button role="button"><i class="icon i-ver-mas"></i></button>
			</div>
		</div>
		<div class="box-vd">
			<img src="assets/img/iconbtca2bn.png" class="lb2 img-fluid" />
			<p>Videos <span>Videos</span></p>
			<div class="btn-circulo-solido btn-circulo-solido-rojo" style="display: block; margin: 0 auto;">
				<button role="button"><i class="icon i-ver-mas"></i></button>
			</div>
		</div>
		<div class="box-vd">
			<img src="assets/img/iconbtca3bn.png" class="lb3 img-fluid" />
			<p>Podcast <span>Podcast</span></p>
			<div class="btn-circulo-solido btn-circulo-solido-rojo" style="display: block; margin: 0 auto;">
				<button role="button"><i class="icon i-ver-mas"></i></button>
			</div>
		</div>
		<div class="box-vd">
			<img src="assets/img/iconbtca4bn.png" class="lb4 img-fluid" />
			<p>Libros <span>Books</span></p>
			<div class="btn-circulo-solido btn-circulo-solido-rojo" style="display: block; margin: 0 auto;">
				<button role="button"><i class="icon i-ver-mas"></i></button>
			</div>
		</div>
	</div>
</section>


<!-- Eventos -->
<div class="b-height45"></div>
<section style="position: relative;" class="pc">
	<div class="contaimgback">
		<div class="row">
			<div class="col-xl-6 sinespa img-back"><img src="assets/img/back-morado.png" class="img-fluid" /></div>
		</div>
	</div>
	<div class="container">
		<div class="b-width85 box-center">
			<div class="titulosect tmorado"><img src="assets/img/iconh2-3.png" class="img-fluid" />
				<h2>Eventos<span>/ Events</span></h2>
			</div>
		</div>
		<div class="b-height15"></div>
		<div class="slidereventos">
			<?php $i = 0;
			while (!$eventos->EOF) { ?>
				<div class="event">
					<div class="row">
						<div class="col-6 sinespa">
							<div class="box-img-event" style="background-image: url(<?php echo $imagen[$i] = $eventos->fields["img"]; ?>)" title="<?php echo $alt1[$i] = $eventos->fields["alt1"]; ?>"></div>
						</div>
						<div class="col-6 sinespa">
							<div class="baGris">
								<p class="lugar"><?php echo $lugar[$i] = $eventos->fields["lugar"]; ?></p>
								<p class="nombre"><?php echo $tituloevento[$i] = $eventos->fields["titulo"]; ?></p>
								<p class="descripcion"><?php echo $subtituloevento[$i] = $eventos->fields["subtitulo"]; ?></p>
								<ul class="uldatos">
									<li><img src="assets/img/hoja-morada.png" class="img-fluid"><?php echo $fecha1evento[$i] = $eventos->fields["fecha1"]; ?></li>
									<li><img src="assets/img/hoja-morada.png" class="img-fluid"><?php echo	$horaevento[$i] = $eventos->fields["hora"]; ?></li>
								</ul>
								<div class="btn-arrow btn-arrow-right btn-arrow-morado">
									<a href="evento?id=<?php echo $idevento[$i] = $eventos->fields["id"]; ?>">
										<i class="icon i-arrow-large-right"></i>
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			<?php $i++;
				$eventos->MoveNext();
			} ?>
		</div>
	</div>
</section>
<div class="b-height60 pc"></div>
<section style="position: relative;" class="mobil">
	<div class="contaimgback">
		<div class="row">
			<div class="col-xl-6 sinespa img-back"><img src="assets/img/back-morado.png" class="img-fluid" /></div>
		</div>
	</div>
	<div class="container">
		<div class="b-width85">
			<div class="titulosect tmorado"><img src="assets/img/iconh2-3.png" class="img-fluid" />
				<h2>Eventos<span>/ Events</span></h2>
			</div>
		</div>
	</div>
	<div class="b-height15"></div>
	<div class="slidereventos-mobil">
		<?php for ($i1 = 0; $i1 < count($idevento); $i1++) { ?>
			<div class="event">
				<div class="row sinespa">
					<div class="col-sm-6 sinespa">
						<div class="box-img-event" style="background-image: url(<?php echo $imagen[$i1]; ?>) !important;" title="<?php echo $alt1[$i]; ?>"></div>
					</div>
					<div class="col-sm-6 sinespa">
						<div class="baGris">
							<p class="lugar"><?php echo $lugar[$i1]; ?></p>
							<p class="nombre"><?php echo $tituloevento[$i1]; ?></p>
							<p class="descripcion"><?php echo $subtituloevento[$i1]; ?></p>
							<ul class="datos">
								<li><img src="assets/img/hoja-morada.png" class="img-fluid"> <?php echo $fecha1evento[$i1]; ?></li>
								<li><img src="assets/img/hoja-morada.png" class="img-fluid"> <?php echo $horaevento[$i1]; ?></li>
							</ul>
							<div class="btn-arrow btn-arrow-right btn-arrow-morado">
								<a href="evento?id=<?php echo $idevento[$i1]; ?>"><i class="icon i-arrow-large-right"></i></a>
							</div>
						</div>
					</div>
				</div>
			</div>
		<?php } ?>
	</div>
</section>

<!-- Circulos -->
<section>
	<div class="b-height15"></div>
	<div class="container-fluid pc">
		<div class="anchogrande b-width85 box-center">
			<div class="row">
				<div class="col-sm-4">
					<div class="prebox">
						<div class="box-circulo">
							<img src="<?php echo $datos[4]['img']; ?>" title="<?php echo $datos[4]['alt1']; ?>" alt="<?php echo $datos[4]['alt1']; ?>" class="img-fluid">
						</div>
						<p class="text-cir texnarj"><?php echo $datos[4]['titulo']; ?></p>
						<div class="btn-arrow btn-arrow-right btn-arrow-mostaza">
							<a href="fnfh">
								<i class="icon i-arrow-large-right"></i>
							</a>
						</div>
					</div>
					<div class="b-height30"></div>
				</div>
				<div class="col-sm-4">
					<div class="prebox">
						<div class="box-circulo">
							<img src="<?php echo $datos[5]['img']; ?>" title="<?php echo $datos[5]['alt1']; ?>" alt="<?php echo $datos[5]['alt1']; ?>" class="img-fluid">
						</div>
						<p class="text-cir tmenta"><?php echo $datos[5]['titulo']; ?></p>
						<div class="btn-arrow btn-arrow-right btn-arrow-azul">
							<a href="pnfh">
								<i class="icon i-arrow-large-right"></i>
							</a>
						</div>
					</div>
					<div class="b-height30"></div>
				</div>
				<div class="col-sm-4">
					<div class="prebox">
						<div class="box-circulo">
							<img src="<?php echo $datos[6]['img']; ?>" title="<?php echo $datos[6]['alt1']; ?>" alt="<?php echo $datos[6]['alt1']; ?>" class="img-fluid">
						</div>
						<p class="text-cir texnarj"><?php echo $datos[6]['titulo']; ?></p>
						<div class="btn-arrow btn-arrow-right btn-arrow-naranja">
							<a href="recaudo">
								<i class="icon i-arrow-large-right"></i>
							</a>
						</div>
					</div>
					<div class="b-height30"></div>
				</div>
			</div>
		</div>
	</div>

	<div class="container mobil">
		<div class="slidercirculos">
			<div class="prebox">
				<div class="box-circulo">
					<img src="<?php echo $datos[4]['img']; ?>" title="<?php echo $datos[4]['alt1']; ?>" alt="<?php echo $datos[4]['alt1']; ?>" class="img-fluid">
				</div>
				<p class="text-cir texnarj"><?php echo $datos[4]['titulo']; ?></p>
				<div class="btn-arrow btn-arrow-right btn-arrow-mostaza">
					<a href="fnfh"><i class="icon i-arrow-large-right"></i></a>
				</div>
				<div class="b-height30"></div>
			</div>
			<div class="prebox">
				<div class="box-circulo">
					<img src="<?php echo $datos[5]['img']; ?>" title="<?php echo $datos[5]['alt1']; ?>" alt="<?php echo $datos[5]['alt1']; ?>" class="img-fluid">
				</div>
				<p class="text-cir tmenta"><?php echo $datos[5]['titulo']; ?></p>
				<div class="btn-arrow btn-arrow-right btn-arrow-azul">
					<a href="pnfh"><i class="icon i-arrow-large-right"></i></a>
				</div>
				<div class="b-height30"></div>
			</div>
			<div class="prebox">
				<div class="box-circulo">
					<img src="<?php echo $datos[6]['img']; ?>" title="<?php echo $datos[6]['alt1']; ?>" alt="<?php echo $datos[6]['alt1']; ?>" class="img-fluid">
				</div>
				<p class="text-cir texnarj"><?php echo $datos[6]['titulo']; ?></p>
				<div class="btn-arrow btn-arrow-right btn-arrow-naranja">
					<a href="recaudo"><i class="icon i-arrow-large-right"></i></a>
				</div>
				<div class="b-height30"></div>
			</div>
		</div>
	</div>
</section>
<!-- Código antiguo Circulos, error en apuntadores -->
<!--<section>
	<div class="b-height15"></div>
	<div class="container-fluid pc">
		<div class="anchogrande b-width85 box-center">
			<div class="row">
				<div class="col-sm-4">
					<div class="prebox">
						<div class="box-circulo">
							<img src="<?php $rssql->Move(4);
										echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid">
						</div>
						<p class="text-cir texnarj"><?php echo $rssql->fields["titulo"]; ?></p>
						<div class="btn-arrow btn-arrow-right btn-arrow-mostaza">
							<a href="fnfh">
								<i class="icon i-arrow-large-right"></i>
							</a>
						</div>
					</div>
					<div class="b-height30"></div>
				</div>
				<div class="col-sm-4">
					<div class="prebox">
						<div class="box-circulo">
							<img src="<?php $rssql->Move(5);
										echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid">
						</div>
						<p class="text-cir tmenta"><?php echo $rssql->fields["titulo"]; ?></p>
						<div class="btn-arrow btn-arrow-right btn-arrow-azul">
							<a href="pnfh">
								<i class="icon i-arrow-large-right"></i>
							</a>
						</div>
					</div>
					<div class="b-height30"></div>
				</div>
				<div class="col-sm-4">
					<div class="prebox">
						<div class="box-circulo">
							<img src="<?php $rssql->Move(6);
										echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid">
						</div>
						<p class="text-cir texnarj"><?php echo $rssql->fields["titulo"]; ?> <br> &nbsp;</p>
						<div class="btn-arrow btn-arrow-right btn-arrow-naranja">
							<a href="recaudo">
								<i class="icon i-arrow-large-right"></i>
							</a>
						</div>
					</div>
					<div class="b-height30"></div>
				</div>
			</div>
		</div>
	</div>
	<div class="container mobil">
		<div class="slidercirculos">
			<div class="prebox">
				<div class="box-circulo">
					<img src="<?php $rssql->Move(4);
								echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid">
				</div>
				<p class="text-cir texnarj"><?php echo $rssql->fields["titulo"]; ?></p>
				<div class="btn-arrow btn-arrow-right btn-arrow-mostaza">
					<a href="#">
						<i class="icon i-arrow-large-right"></i>
					</a>
				</div>
				<div class="b-height30"></div>
			</div>
			<div class="prebox">
				<div class="box-circulo">
					<img src="<?php $rssql->Move(5);
								echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid">
				</div>
				<p class="text-cir tmenta"><?php echo $rssql->fields["titulo"]; ?></p>
				<div class="btn-arrow btn-arrow-right btn-arrow-azul">
					<a href="#">
						<i class="icon i-arrow-large-right"></i>
					</a>
				</div>
				<div class="b-height30"></div>
			</div>
			<div class="prebox">
				<div class="box-circulo">
					<img src="<?php $rssql->Move(6);
								echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid">
				</div>
				<p class="text-cir texnarj"><?php echo $rssql->fields["titulo"]; ?> <br> &nbsp;</p>
				<div class="btn-arrow btn-arrow-right btn-arrow-naranja">
					<a href="#">
						<i class="icon i-arrow-large-right"></i>
					</a>
				</div>
				<div class="b-height30"></div>
			</div>
		</div>
	</div>
</section>-->

<!-- Revista F&H Magazine -->
<section>
	<div class="b-height45"></div>
	<div class="container pc">
		<div class="b-width85 box-center">
			<div class="titulosect trojo ">
				<img src="assets/img/iconh2-4.png" class="img-fluid tmms">
				<h2>Revista F&H <span style="display: block;">F&H Magazine</span></h2>
			</div>
			<div class="height992"></div>
			<div class="sliderRevistaRoja">
				<?php $j = 0;
				while (!$revistas->EOF) { ?>
					<div class="revsect">
						<div class="row align-items-center revista-row">
							<div class="col-lg-5 col-md-6 col-sm-6 d-flex align-items-center">
								<div class="row align-items-start" style="--bs-gutter-x: 0 !important; width: 100%;">
									<div class="col-md-3 sinespa">
										<div class="roja">
											<p class="lugar">EDICIÓN</p>
											<p class="edicion" style="font-size: 45px; margin: 0;"><?php echo $edicion[$j] = $revistas->fields["edicion"]; ?></p>
										</div>
									</div>
									<div class="col-9">
										<div class="roja">
											<p class="lugar rojo"><?php echo $periodo[$j] = $revistas->fields["periodo"]; ?></p>
											<p class="tit2"><?php echo $titulor[$j] = $revistas->fields["titulo"]; ?></p>
											<p class="pt2"><?php echo $textor[$j] = $revistas->fields["texto"]; ?></p>
											<div class="btn-arrow btn-arrow-right btn-arrow-rojo">
												<a href="biblioteca?id=<?php echo $idr[$j] = $revistas->fields["id"]; ?>"><i class="icon i-arrow-large-right"></i></a>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-7 col-md-6 col-sm-6">
								<div class="box-revista-roja" style="overflow: visible;">
									<img src="assets/img/back-rojo.png" class="img-fluid" style="display: block; width: 90%; margin: 0 auto;">
									<img src="<?php echo $imgr[$j] = $revistas->fields["img"]; ?>" title="<?php echo $altev[$j] = $revistas->fields["alt1"]; ?>" alt="<?php echo $altev[$j] = $revistas->fields["alt1"]; ?>" class="imgbr-r" style="margin-top: -350px; position: relative; z-index: 2; width: 50%; margin-left: auto; margin-right: auto;">
								</div>
							</div>
						</div>
					</div>
				<?php $j++;
					$revistas->MoveNext();
				} ?>
			</div>
			<div class="b-height30"></div>
		</div>
	</div>

	<div class="container mobil">
		<div class="b-width85">
			<section>
				<div class="titulosect trojo ">
					<img src="assets/img/iconh2-4.png" class="img-fluid tmms" />
					<h2>Revista F&H<span style="display: block;">/ F&H Magazine</span></h2>
				</div>
			</section>

			<div class="sliderRevistaRoja-mobil">
				<?php for ($jj = 0; $jj < count($edicion); $jj++) { ?>
					<div class="revsect-mobil">
						<div class="roja-mobil">
							<p class="lugar">EDICIÓN</p>
							<p class="edicion"><?php echo $edicion[$jj]; ?></p>
							<p class="lugar rojo"><?php echo $periodo[$jj]; ?></p>
							<p class="tit2"><?php echo $titulor[$jj]; ?></p>
							<p class="pt2"><?php echo $textor[$jj]; ?></p>
							<div class="btn-arrow btn-arrow-right btn-arrow-rojo">
								<a href="biblioteca?id=<?php echo $idr[$jj]; ?>">
									<i class="icon i-arrow-large-right"></i>
								</a>
							</div>
						</div>
						<img src="<?php echo $imgr[$jj]; ?>" title="<?php echo $altev[$jj]; ?>" alt="<?php echo $altev[$jj]; ?>" class="img-fluid" style="width: 100%;">
					</div>
				<?php } ?>
			</div>
		</div>
	</div>
</section>

<script>
	var resizeTimer;

	$(window).on('resize', function() {
		clearTimeout(resizeTimer);

		resizeTimer = setTimeout(function() {
			if ($('.sliderRevistaRoja').hasClass('slick-initialized')) {
				$('.sliderRevistaRoja').slick('refresh');
			}
		}, 250);
	});
</script>

<!-- Banner FrutiSitio -->

<!--<?php $bannershome->MoveNext();
	if ($bannershome->fields["estado"] == 1) { ?>
	<section>
		<div class="bannerP">
			<div class="container-fluid ancwid">
				<div class="row">
					<div class="col-sm-5 offset-sm-1">
						<img src="<?php echo $bannershome->fields["img"]; ?>" title="<?php echo $bannershome->fields["alt1"]; ?>" alt="<?php echo $bannershome->fields["alt1"]; ?>" class="img-fluid" />
					</div>
					<div class="col-md-4 align-self-center">
						<div class="tbaner" style="margin-top: 5px;">
							<span class="cilo"></span>
							<?php echo $bannershome->fields["texto"]; ?>
							<a href="<?php echo $bannershome->fields["vinculo"]; ?>" class="boton1"><img src="assets/img/flechasola.png"> </a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
 <?php } ?>-->


<!-- Estadisticas SECCIÓN ELIMINADA -->


<?php $bannershome->MoveNext();
if ($bannershome->fields["estado"] == 1) { ?>
	<section class="publicidad-2">
		<div class="container">
			<div class="b-width85 box-center">
				<p class="publi"><?php echo $bannershome->fields["titulo"]; ?></p>
				<a target="_blank" href="<?php echo $bannershome->fields["vinculo"]; ?>"><img src="<?php echo $bannershome->fields["img"]; ?>" class="img-fluid bannerpulibicidad"></a>
			</div>
		</div>
	</section>
<?php } ?>
<div class="b-height30"></div>

<!-- Comasano -->
<section>
	<div class="b-height30"></div>
	<div class="container">
		<div class="b-width85 box-center">
			<div class="titulosect magent1">
				<img src="assets/img/iconh2-6.png" class="img-fluid tmms tmotr" />
				<h2>Coma Sano Viva Sano<br><span>/ Eat Healthy Live Healty</span></h2>
			</div>
			<br>
			<div class="row pc d-none d-md-flex">
				<div class="col-4">
					<div class="box-comasano">
						<img src="<?php echo $comasanoimg1 = $comasano->fields["imgh"]; ?>" title="<?php echo $comasanoalt1 = $comasano->fields["alt1"]; ?>" alt="<?php echo $comasanoalt1 = $comasano->fields["alt1"]; ?>" class="img-fluid">
					</div>
					<div class="bolx-mag">
						<p class="time"><img src="assets/img/time.png"> <?php echo $comasanominutos1 = $comasano->fields["minutos"]; ?> mins</p>
						<p class="tgrande"><?php echo $comasanotitulo1 = $comasano->fields["titulo"]; ?></p>
						<div class="btn-arrow btn-arrow-right btn-arrow-limon">
							<a href="interna-receta?id=<?php echo $comasanoid1 = $comasano->fields["id"]; ?>"><i class="icon i-arrow-large-right"></i></a>
						</div>
					</div>
				</div>
				<div class="col-4">
					<div class="bolx-mag">
						<p class="time"><img src="assets/img/time.png"> <?php $comasano->MoveNext();
																		echo $comasanominutos2 = $comasano->fields["minutos"]; ?> mins</p>
						<p class="tgrande"><?php echo $comasanotitulo2 = $comasano->fields["titulo"]; ?></p>
						<div class="btn-arrow btn-arrow-right btn-arrow-limon">
							<a href="interna-receta?id=<?php echo $comasanoid2 = $comasano->fields["id"]; ?>"><i class="icon i-arrow-large-right"></i></a>
						</div>
					</div>
					<div class="box-comasano">
						<img src="<?php echo $comasanoimg2 = $comasano->fields["imgh"]; ?>" title="<?php echo $comasanoalt2 = $comasano->fields["alt1"]; ?>" alt="<?php echo $comasanoalt2 = $comasano->fields["alt1"]; ?>" class="img-fluid">
					</div>
				</div>
				<div class="col-4">
					<div class="box-comasano">
						<img src="<?php $comasano->MoveNext();
									echo $comasanoimg3 = $comasano->fields["imgh"]; ?>" title="<?php echo $comasanoalt3 = $comasano->fields["alt1"]; ?>" alt="<?php echo $comasanoalt3 = $comasano->fields["alt1"]; ?>" class="img-fluid">
					</div>
					<div class="bolx-mag">
						<p class="time"><img src="assets/img/time.png"> <?php echo $comasanominutos3 = $comasano->fields["minutos"]; ?> mins</p>
						<p class="tgrande"><?php echo $comasanotitulo3 = $comasano->fields["titulo"]; ?></p>
						<div class="btn-arrow btn-arrow-right btn-arrow-limon">
							<a href="interna-receta?id=<?php echo $comasanoid3 = $comasano->fields["id"]; ?>"><i class="icon i-arrow-large-right"></i></a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- slider batidos mobil-->
	<div class="sliderbatidos">
		<div class="dp">
			<img src="<?php echo $comasanoimg1; ?>" title="<?php echo $comasanoalt1; ?>" alt="<?php echo $comasanoalt1; ?>" class="img-fluid" />
			<div class="bolx-mag">
				<p class="time"><img src="assets/img/time.png"> <?php echo $comasanominutos1; ?> mins</p>
				<p class="tgrande"><?php echo $comasanotitulo1; ?></p>
				<div class="btn-arrow btn-arrow-right btn-arrow-limon">
					<a href="interna-receta?id=<?php echo $comasanoid1; ?>"><i class="icon i-arrow-large-right"></i></a>
				</div>
			</div>
		</div>
		<div class="dp">
			<img src="<?php echo $comasanoimg2; ?>" title="<?php echo $comasanoalt2; ?>" alt="<?php echo $comasanoalt2; ?>" class="img-fluid" />
			<div class="bolx-mag">
				<p class="time"><img src="assets/img/time.png"> <?php echo $comasanominutos2; ?> mins</p>
				<p class="tgrande"><?php echo $comasanotitulo2; ?></p>
				<div class="btn-arrow btn-arrow-right btn-arrow-limon">
					<a href="interna-receta?id=<?php echo $comasanoid2; ?>"><i class="icon i-arrow-large-right"></i></a>
				</div>
			</div>
		</div>
		<div class="dp">
			<img src="<?php echo $comasanoimg3; ?>" title="<?php echo $comasanoalt3; ?>" alt="<?php echo $comasanoalt3; ?>" class=" img-fluid" />
			<div class="bolx-mag">
				<p class="time"><img src="assets/img/time.png"> <?php echo $comasanominutos3; ?> mins</p>
				<p class="tgrande"><?php echo $comasanotitulo3; ?></p>
				<div class="btn-arrow btn-arrow-right btn-arrow-limon">
					<a href="interna-receta?id=<?php echo $comasanoid3; ?>"><i class="icon i-arrow-large-right"></i></a>
				</div>
			</div>
		</div>
	</div>
	<br>
	<div class="container">
		<div class="b-width85 box-center">
			<div class="row pc">
				<div class="col-sm-4">
					<div class="box-ciurc2"><img src="<?php echo $frutasfaltantes->fields["img"]; ?>" class="img-fluid"></div>
				</div>
				<div class="col-sm-4">
					<div class="box-ciurc2"><img src="<?php $frutasfaltantes->MoveNext();
														echo $frutasfaltantes->fields["img"]; ?>" class="img-fluid" /></div>
				</div>
				<div class="col-sm-4">
					<div class="box-ciurc2"><img src="<?php $frutasfaltantes->MoveNext();
														echo $frutasfaltantes->fields["img"]; ?>" class="img-fluid" /></div>
				</div>
			</div>
		</div>
	</div>
	<!-- slider --frutas-->
	<div class="sliderfrutas">
		<div class="frut">
			<div class="box-ciurc2"><img src="assets/img/Grupo 4602.png" class="img-fluid" /></div>
		</div>
		<div class="frut">
			<div class="box-ciurc2"><img src="assets/img/Grupo 4604.png" class="img-fluid" /></div>
		</div>
		<div class="frut">
			<div class="box-ciurc2"><img src="assets/img/Grupo 5754.png" class="img-fluid" /></div>
		</div>
	</div>
	<div class="b-height30"></div>
</section>

<!-- Niños Mujeres -->
<section>
	<div class="container-fluid">
		<div class="container">
			<div class="row py-4">
				<div class="col-12 col-md-6 mb-sm-3">
					<div class="row px-md-5">
						<div class="col-12 mb-3">
							<div class="titulosect tmorado"><img src="/img/mujer.svg" class="img-fluid" />
								<h2>Mujeres <span>/ Women</span></h2>
							</div>
						</div>
						<div class="col-12 mb-3"><a href="mujeres"><img src="/img/img-home-mujeres.png" class="img-fluid" title="Mujeres" alt="Mujeres" /></a></div>
						<div class="col-9 mb-3 h4 text-black"><?php echo $mujeresninos->fields["texto1"]; ?></div>
						<div class="col-2">
							<div class="btn-arrow btn-arrow-right btn-arrow-limon"><a href="mujeres"><i class="icon i-arrow-large-right"></i></a></div>
						</div>
					</div>
				</div>
				<div class="col-12 col-md-6">
					<div class="row px-md-5">
						<div class="col-12 mb-3">
							<div class="titulosect magent1"><img src="/img/nino.svg" class="img-fluid" />
								<h2>Niños <span>/ Kids</span></h2>
							</div>
						</div>
						<div class="col-12 mb-3"><a href="ninos"><img src="/img/img-home-ninos.png" class="img-fluid" title="Niños" alt="Niños" /></a></div>
						<div class="col-9 mb-3 h4 text-black"><?php $mujeresninos->MoveNext();
																echo $mujeresninos->fields["texto1"]; ?></div>
						<div class="col-2">
							<div class="btn-arrow btn-arrow-right btn-arrow-limon"><a href="ninos"><i class="icon i-arrow-large-right"></i></a></div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Nuestros Aliados -->
<section style="text-align: center;" class="publicidad-2">
	<div class="b-height30"></div>
	<div class="titulosect verde2">
		<h2>Nuestros aliados <span>/ Our Partners</span></h2>
	</div>
	<div class="b-height30"></div>
	<div class="container-fluid">
		<div id="carousellogos" class="carousel slide margenslider" data-ride="carousel" style="height: 80px;">
			<div class="carousel-inner">
				<?php $t = 0;
				while (!$aliados->EOF) { ?>
					<div class="carousel-item <?php if ($t == 0) {
													echo "active";
												} ?>">
						<div class="row">
							<?php if (!$aliados->EOF) { ?>
								<div class="col-sm col-6">
									<div class="logoaliados">
										<a href="<?php echo $aliados->fields["vinculo"]; ?>">
											<img onerror="this.style.display='none'" src="<?php echo $aliados->fields["img"]; ?>" title="<?php echo $aliados->fields["alt1"]; ?>" alt="<?php echo $aliados->fields["alt1"]; ?>" class="img-fluid" onmouseover="this.src='<?php echo $aliados->fields["imgcolor"]; ?>'" onmouseout="this.src='<?php echo $aliados->fields["img"]; ?>'">
										</a>
									</div>
								</div>
							<?php } ?>
							<?php if (!$aliados->EOF) { ?>
								<div class="col-sm col-6">
									<div class="logoaliados">
										<a href="<?php $aliados->MoveNext();
													echo $aliados->fields["vinculo"]; ?>">
											<img onerror="this.style.display='none'" src="<?php echo $aliados->fields["img"]; ?>" title="<?php echo $aliados->fields["alt1"]; ?>" alt="<?php echo $aliados->fields["alt1"]; ?>" class="img-fluid" onmouseover="this.src='<?php echo $aliados->fields["imgcolor"]; ?>'" onmouseout="this.src='<?php echo $aliados->fields["img"]; ?>'">
										</a>
									</div>
								</div>
							<?php } ?>
							<?php if (!$aliados->EOF) { ?>
								<div class="col-sm col-6">
									<div class="logoaliados">
										<a href="<?php $aliados->MoveNext();
													echo $aliados->fields["vinculo"]; ?>">
											<img onerror="this.style.display='none'" src="<?php echo $aliados->fields["img"]; ?>" title="<?php echo $aliados->fields["alt1"]; ?>" alt="<?php echo $aliados->fields["alt1"]; ?>" class="img-fluid" onmouseover="this.src='<?php echo $aliados->fields["imgcolor"]; ?>'" onmouseout="this.src='<?php echo $aliados->fields["img"]; ?>'">
										</a>
									</div>
								</div>
							<?php } ?>
							<?php if (!$aliados->EOF) { ?>
								<div class="col-sm col-6">
									<div class="logoaliados">
										<a href="<?php $aliados->MoveNext();
													echo $aliados->fields["vinculo"]; ?>">
											<img onerror="this.style.display='none'" src="<?php echo $aliados->fields["img"]; ?>" title="<?php echo $aliados->fields["alt1"]; ?>" alt="<?php echo $aliados->fields["alt1"]; ?>" class="img-fluid" onmouseover="this.src='<?php echo $aliados->fields["imgcolor"]; ?>'" onmouseout="this.src='<?php echo $aliados->fields["img"]; ?>'">
										</a>
									</div>
								</div>
							<?php } ?>
							<?php if (!$aliados->EOF) { ?>
								<div class="col-sm col-6">
									<div class="logoaliados">
										<a href="<?php $aliados->MoveNext();
													echo $aliados->fields["vinculo"]; ?>">
											<img onerror="this.style.display='none'" src="<?php echo $aliados->fields["img"]; ?>" title="<?php echo $aliados->fields["alt1"]; ?>" alt="<?php echo $aliados->fields["alt1"]; ?>" class="img-fluid" onmouseover="this.src='<?php echo $aliados->fields["imgcolor"]; ?>'" onmouseout="this.src='<?php echo $aliados->fields["img"]; ?>'">
										</a>
									</div>
								</div>
							<?php } ?>
							<?php if (!$aliados->EOF) { ?>
								<div class="col-sm col-6">
									<div class="logoaliados">
										<a href="<?php $aliados->MoveNext();
													echo $aliados->fields["vinculo"]; ?>">
											<img onerror="this.style.display='none'" src="<?php echo $aliados->fields["img"]; ?>" title="<?php echo $aliados->fields["alt1"]; ?>" alt="<?php echo $aliados->fields["alt1"]; ?>" class="img-fluid" onmouseover="this.src='<?php echo $aliados->fields["imgcolor"]; ?>'" onmouseout="this.src='<?php echo $aliados->fields["img"]; ?>'">
										</a>
									</div>
								</div>
							<?php } ?>
							<?php if (!$aliados->EOF) { ?>
								<div class="col-sm col-6">
									<div class="logoaliados">
										<a href="<?php $aliados->MoveNext();
													echo $aliados->fields["vinculo"]; ?>">
											<img onerror="this.style.display='none'" src="<?php echo $aliados->fields["img"]; ?>" title="<?php echo $aliados->fields["alt1"]; ?>" alt="<?php echo $aliados->fields["alt1"]; ?>" class="img-fluid" onmouseover="this.src='<?php echo $aliados->fields["imgcolor"]; ?>'" onmouseout="this.src='<?php echo $aliados->fields["img"]; ?>'">
										</a>
									</div>
								</div>
							<?php } ?>
							<?php if (!$aliados->EOF) { ?>
								<div class="col-sm col-6">
									<div class="logoaliados">
										<a href="<?php $aliados->MoveNext();
													echo $aliados->fields["vinculo"]; ?>">
											<img onerror="this.style.display='none'" src="<?php echo $aliados->fields["img"]; ?>" title="<?php echo $aliados->fields["alt1"]; ?>" alt="<?php echo $aliados->fields["alt1"]; ?>" class="img-fluid" onmouseover="this.src='<?php echo $aliados->fields["imgcolor"]; ?>'" onmouseout="this.src='<?php echo $aliados->fields["img"]; ?>'">
										</a>
									</div>
								</div>
							<?php } ?>
							<?php if (!$aliados->EOF) { ?>
								<div class="col-sm col-6">
									<div class="logoaliados">
										<a href="<?php $aliados->MoveNext();
													echo $aliados->fields["vinculo"]; ?>">
											<img onerror="this.style.display='none'" src="<?php echo $aliados->fields["img"]; ?>" title="<?php echo $aliados->fields["alt1"]; ?>" alt="<?php echo $aliados->fields["alt1"]; ?>" class="img-fluid" onmouseover="this.src='<?php echo $aliados->fields["imgcolor"]; ?>'" onmouseout="this.src='<?php echo $aliados->fields["img"]; ?>'">
										</a>
									</div>
								</div>
							<?php } ?>
						</div>
					</div>
				<?php $t++;
					$aliados->MoveNext();
				} ?>
			</div>
			<ol class="carousel-indicators" style="position:relative !important;margin-top:10px;">
				<li data-target="#carousellogos" data-slide-to="0" class="active"></li>
				<li data-target="#carousellogos" data-slide-to="1"></li>
				<li data-target="#carousellogos" data-slide-to="2"></li>
			</ol>
		</div>
		<div class="b-height60 mobil"></div>
		<div class="b-height60 mobil"></div>
		<div class="b-height45 mobil"></div>
	</div>
	<div class="b-height30"></div>
</section>

<!-- Redes Sociales -->
<section id="lasredessocialex">
	<br>
	<div class="container">

		<div class="row">
			<div class="col-sm-2 col-6">
				<div class="box-rees br1">
					<a href="<?php echo $redes->fields["vinculo"]; ?>" target="_blank"><img src="assets/img/redesverds1.png" class="img-fluid" /></a>
				</div>
			</div>
			<div class="col-sm-2 col-6">
				<div class="box-rees br2">
					<a href="<?php $redes->MoveNext();
								echo $redes->fields["vinculo"]; ?>" target="_blank"><img src="assets/img/redesverds2.png" class="img-fluid" /></a>
				</div>
			</div>
			<div class="col-sm-2 col-6">
				<div class="box-rees br3">
					<a href="<?php $redes->MoveNext();
								echo $redes->fields["vinculo"]; ?>" target="_blank"><img src="assets/img/redesverds3.png" class="img-fluid" /></a>
				</div>
			</div>
			<div class="col-sm-2 col-6">
				<div class="box-rees br4">
					<a href="<?php $redes->MoveNext();
								echo $redes->fields["vinculo"]; ?>" target="_blank"><img src="assets/img/redesverds4.png" class="img-fluid" /></a>
				</div>
			</div>
			<div class="col-sm-2 col-6">
				<div class="box-rees br5">
					<a href="<?php $redes->MoveNext();
								echo $redes->fields["vinculo"]; ?>" target="_blank"><img src="assets/img/redesverds5.png" class="img-fluid" /></a>
				</div>
			</div>
			<div class="col-sm-2 col-6">
				<div class="box-rees br6">
					<a href="<?php $redes->MoveNext();
								echo $redes->fields["vinculo"]; ?>" target="_blank"><img src="assets/img/redesverds6.png" class="img-fluid" /></a>
				</div>
			</div>
		</div>
	</div>
</section>


<!-- amigos del fondo -->
<section id="amigosdelfondo">
	<div class="b-height30"></div>
	<div class="container">
		<div class="b-width85 box-center">
			<section class="mobil">
				<div class="titulosect tnj2">
					<img src="assets/img/iconh2-7.png" class="img-fluid tmms tmotr">
					<h2><?php echo $datos[7]['titulo']; ?><br><span>/<?php echo $datos[7]['subtitulo']; ?></span></h2>
				</div>
			</section>
		</div>
	</div>
	<div class="container-fluid sinespa">
		<div class="ancwid">
			<div class="row sinespa">
				<div class="col-sm-6 sinespa">
					<img src="<?php echo $datos[7]['img']; ?>" title="<?php echo $datos[7]['alt1']; ?>" alt="<?php echo $datos[7]['alt1']; ?>" class="img-fluid">
				</div>
				<div class="col-sm-6">
					<section class="pc p-mas">
						<div class="titulosect tnj2">
							<img src="assets/img/iconh2-7.png" class="img-fluid tmms tmotr">
							<h2><?php echo $datos[7]['titulo']; ?><br><span><?php echo $datos[7]['subtitulo']; ?></span></h2>
						</div>
					</section>
					<section class="pcmas">
						<div class="titulosect tnj2">
							<img src="assets/img/iconh2-7.png" class="img-fluid tmms tmotr">
							<h2><?php echo $datos[7]['titulo']; ?> <br><span><?php echo $datos[7]['subtitulo']; ?></span></h2>
						</div>
					</section>
					<div class="row">
						<div class="col-md-1 col-lg-2"></div>
						<div class="col-md-10 col-lg-8">
							<div class="box-amigos">
								<p class="pt2 pt2mobil"><?php echo $datos[7]['texto1']; ?></p>
								<br>
								<div class="btn-arrow btn-arrow-right btn-arrow-mostaza" style="margin-left: -10px;">
									<a href="lamigos"><i class="icon i-arrow-large-right"></i></a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="espacInt"></div>
</section>

<!-- Código antiguo amigos del fondo, error en apuntadores -->
<!--<section id="amigosdelfondo">
	<div class="b-height30"></div>
	<div class="container">
		<div class="b-width85 box-center">
			<section class="mobil">
				<div class="titulosect tnj2">
					<img src="assets/img/iconh2-7.png" class="img-fluid tmms tmotr">
					<h2><?php $rssql->Move(7);
						echo $rssql->fields["titulo"]; ?><br><span>/<?php echo $rssql->fields["subtitulo"]; ?></span></h2>
				</div>
			</section>
		</div>
	</div>
	<div class="container-fluid sinespa">
		<div class="ancwid">
			<div class="row sinespa">
				<div class="col-sm-6 sinespa">
					<img src="<?php echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid">
				</div>
				<div class="col-sm-6">
					<section class="pc p-mas">
						<div class="titulosect tnj2">
							<img src="assets/img/iconh2-7.png" class="img-fluid tmms tmotr">
							<h2><?php echo $rssql->fields["titulo"]; ?><br><span><?php echo $rssql->fields["subtitulo"]; ?></span></h2>
						</div>
					</section>
					<section class="pcmas">
						<div class="titulosect tnj2">
							<img src="assets/img/iconh2-7.png" class="img-fluid tmms tmotr">
							<h2><?php echo $rssql->fields["titulo"]; ?> <br><span><?php echo $rssql->fields["subtitulo"]; ?></span></h2>
						</div>
					</section>
					<div class="row">
						<div class="col-md-1 col-lg-2"></div>
						<div class="col-md-10 col-lg-8">
							<div class="box-amigos">
								<p class="pt2 pt2mobil"><?php echo $rssql->fields["texto1"]; ?></p>
								<br>
								<div class="btn-arrow btn-arrow-right btn-arrow-mostaza" style="margin-left: -10px;">
									<a href="lamigos"><i class="icon i-arrow-large-right"></i></a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="espacInt"></div>
</section>-->
<div class="b-height30"></div>

<!-- Certificaciones -->
<section style="text-align: center;" class="publicidad-2">
	<div class="titulosect verde2 alingmobil">
		<h2>Nuestras Certificaciones<span> / Our Certifications</span></h2>
	</div>
	<div class="b-height30"></div>
	<div class="container">
		<div class="b-width85 box-center">
			<div class="b-height15"></div>
			<div class="row justify-content-center">
				<?php while (!$certificaciones->EOF) { ?>
					<div class="col-sm-2 col-4">
						<div class="box-icontec">
							<img src="<?php echo $certificaciones->fields["imghome"]; ?>" title="<?php echo $certificaciones->fields["alt1"]; ?>" alt="<?php echo $certificaciones->fields["alt1"]; ?>" class="img-fluid" />
						</div>
					</div>
				<?php $certificaciones->MoveNext();
				} ?>
			</div>
			<div class="b-height10"></div>
		</div>
	</div>
</section>
<div class="clearfix"></div>

<?php while (!$rssqlnuevo->EOF) { ?>
	<div class="b-height30"></div>
	<section class="cont-int">
		<div class="container">
			<div class="b-width80 box-center">
				<div class="row">
					<div class="col-sm-12">
						<div class="subtInt">
							<h2><?php echo $rssqlnuevo->fields["titulo"]; ?></h2>
							<h3><?php echo $rssqlnuevo->fields["subtitulo"]; ?></h3>
							<span class="lineInt BackintVerde1"></span>
						</div>
						<!-- contenido ingles / español ===-->
						<div class="b-height15"></div>
						<?php if ($rssqlnuevo->fields["texto1en"] != "") { ?>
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
							<?php if ($rssqlnuevo->fields["texto1en"] != "") { ?>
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

	<section id="npi">
		<div class="container">
			<div class="b-width80 box-center">
				<?php if ($rssqlnuevo->fields["img"] != "") { ?><img src="<?php echo $rssqlnuevo->fields["img"]; ?>" title="<?php echo $rssqlnuevo->fields["alt1"]; ?>" alt="<?php echo $rssqlnuevo->fields["alt1"]; ?>" class="img-fluid"> <?php } ?>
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

<section id="bannershomeabajo">
	<div class="b-height45"></div>
	<div class="imgfoot">
		<div class="container">
			<div class="b-width85">
				<div class="box-texto-foot">
					<div class="texto-t">
						<span><?php echo $datos[8]['titulo']; ?></span>
						<p><?php echo $datos[8]['subtitulo']; ?></p>

						<!--<span><?php $rssql->Move(8);
									echo $rssql->fields["titulo"]; ?></span>
						<p><?php echo $rssql->fields["subtitulo"]; ?></p>-->
					</div>
					<a target="_blank" href="<?php $bannershome->MoveNext();
												echo $vinculolafiliece; ?>" class="boton2"> <img src="/assets/img/Grupo 4616.png"></a>
				</div>
			</div>
		</div>
		<?php
		if ($bannershome->fields["estado"] == 1) { ?>
			<img src="<?php echo $bannershome->fields["img"]; ?>" title="<?php echo $bannershome->fields["alt1"]; ?>" alt="<?php echo $bannershome->fields["alt1"]; ?>" class="back-imgboot"> <?php } ?>
	</div>
</section>
<div class="clearfix"></div>

<script>
	var seEjecuto = 0;
	$(window).scroll(function() {
		if ($(this).scrollTop() >= $("#projectFacts").position().top && seEjecuto === 0) {
			seEjecuto = 1;
			$('#number1').jQuerySimpleCounter({
				start: 0,
				end: <?php echo $estadisticas->fields["areasembrada"]; ?>,
				duration: 3000
			});
			$('#number2').jQuerySimpleCounter({
				start: 0,
				end: <?php echo $estadisticas->fields["produccion"]; ?>,
				duration: 3000
			});
			$('#number3').jQuerySimpleCounter({
				start: 0,
				end: <?php echo $estadisticas->fields["exportaciones"]; ?>,
				duration: 2000
			});
			$('#number4').jQuerySimpleCounter({
				start: 0,
				end: <?php echo $estadisticas->fields["valor_produccion"]; ?>,
				duration: 2500
			});
		}
	});
</script>