<?php 

  $bannershome = $db->Execute("SELECT * FROM bannersHome");   
    $sliders = $db->Execute("SELECT * FROM sliders ORDER BY orden ASC");   
?>
<section>
	<div class="container-fluid sinespa">
		<div class="box-titulo">
			<div class="anc85">
				<div class="row ttlo">
					<div class="col-sm-4 align-self-center offset-1" style="text-align: right;">
						<img src="assets/img/home-Icono01.png" class="iconlg img-fluid">
						<img src="<?php echo $rssql->fields["img"]; ?>" class="iconlg img-fluid">
					</div>
					<div class="col-sm-7 sinespa">
						<h1 class="titu tverd1">
							<?php echo $rssql->fields["titulo"]; ?><span class="tgris1"><?php echo $rssql->fields["subtitulo"]; ?></span>
						</h1>
					</div>
				</div>
			</div><!-- fin width 80%-->
		</div>
	</div><!-- fin container-->
</section>
<div class="espacInt3"></div>
<section class="pc">
	<div class="tab-content pillshometab" id="pills-tabContent" >
	<?php
    $z=1;
     while(!$sliders->EOF){ ?>
    	<div class="tab-pane fade <?php if($z==1){ echo "show active"; } ?> ext" id="pills-Invest" role="tabpanel" aria-labelledby="pills-Invest-tab">
			<img src="<?php echo $sliders->fields["img"];  ?>" class="img-fluid">
		</div>
		
        <?php $z++; $sliders->MoveNext(); } ?>
	</div>

	<ul class="row nav pillsHome" id="pills-tab" role="tablist" >
		<li class="nav-item col-sm-4 sinespa" role="presentation">
			<span class="active box-bnnr verde1" id="pills-Invest-tab" data-toggle="pill" href="#pills-Invest" role="tab" aria-controls="pills-Invest" aria-selected="true">
				<img src="assets/img/iconHoja.png" class="hoja img-fluid">
				<h2><?php $rssql->Move(1); echo $rssql->fields["titulo"]; ?></h2>
				<p><?php echo $rssql->fields["subtitulo"]; ?>
					<span class="line"></span>
				</p>
				<div class="btn-arrow btn-arrow-right btn-arrow-blanco">
					<a href="#">
						<i class="icon i-arrow-large-right"></i>
					</a>
				</div>
			</span>
		</li>
		<li class="nav-item col-sm-4 sinespa" role="presentation">
			<a class="box-bnnr mg amarillo1" id="pills-asist-tab" data-toggle="pill" href="#pills-asist" role="tab" aria-controls="pills-asist" aria-selected="false">
				<img src="assets/img/iconHoja.png" class="hoja img-fluid">
				<h2><?php $rssql->move(2); echo $rssql->fields["titulo"]; ?></h2>
				<p><?php echo $rssql->fields["subtitulo"]; ?>
					<span class="line"></span>
				</p>
				<img src="assets/img/flecha-2x.png" class="flecha">
			</a>
		</li>
		<li class="nav-item col-sm-4 sinespa" role="presentation">
			<a class="box-bnnr naranja1" id="pills-transf-tab" data-toggle="pill" href="#pills-transf" role="tab" aria-controls="pills-transf" aria-selected="false">
				<img src="assets/img/iconHoja.png" class="hoja img-fluid">
				<h2><?php $rssql->move(3); echo $rssql->fields["titulo"]; ?></h2>
				<p><?php echo $rssql->fields["subtitulo"]; ?>
				</p>
				<img src="assets/img/flecha-2x.png" class="flecha">
			</a>
		</li>
	</ul>
</section>

<!-- banner mobil==================================-->
<!-- Top content -->
<div class="sliderbanner">
	<div class="sinespa ">
		<img src="<?php  $rssql->move(1); echo $rssql->fields["img"]; ?>" class="img-fluid">
		<div class="box-bnnr verde1">
			<img src="assets/img/iconHoja.png" class="img-fluid">
			<h2><?php echo $rssql->fields["titulo"];?></h2>
			<p><?php echo $rssql->fields["subtitulo"]; ?> <span class="line"></span></p>

			<a href="#">
				<img src="assets/img/flecha-2x.png" class="flecha">
			</a>
		</div>
	</div>
	<div class="sinespa">
		<img src="<?php  $rssql->move(2); echo $rssql->fields["img"]; ?>" class="img-fluid">
		<div class="box-bnnr mg amarillo1">
			<img src="assets/img/iconHoja.png" class="img-fluid">
			<h2><?php  echo $rssql->fields["titulo"]; ?></h2>
			<p><?php echo $rssql->fields["subtitulo"]; ?>  <span class="line"></span></p>
			<a href="#">
				<img src="assets/img/flecha-2x.png" class="flecha">
			</a>
		</div>
	</div>
	<div class="sinespa ">
		<img src="<?php  $rssql->move(3); echo $rssql->fields["img"]; ?>" class="img-fluid">
		<div class="box-bnnr naranja1">
			<img src="assets/img/iconHoja.png" class="img-fluid">
			<h2><?php echo $rssql->fields["titulo"]; ?></h2>
			<p><?php echo $rssql->fields["subtitulo"]; ?><span class="line"></span></p>
			<a href="#">
				<img src="assets/img/flecha-2x.png" class="flecha">
			</a>
		</div>
	</div>
</div>
<!-- FIN productos==================================-->
<div class="espacio"></div>
<div class="container">
	<div class="row afiliese">
		<div class="col-sm-6">
			<div class="box-imagen">
				<img src="<?php echo $bannershome->fields["img"];  ?>" class="img-fluid">
			</div>
		</div>
		<div class="col-sm-6">
			<div class="box-couta">
				<?php
                $bannershome->MoveNext();
                echo $bannershome->fields["texto"];
                 ?>
				<img src="<?php  echo $bannershome->fields["img"];  ?>" class="imgCuota img-fluid">
			</div>
		</div>
	</div>
</div>

<div class="container pc">
	<div class="anc85">
		<div class="espacInt4"></div>
		<div class="titulosect tamarillo">
			<img src="assets/img/iconh2-1.png" class="img-fluid">
			<h2>Noticias <span>/ News</span></h2>
		</div>
		<div class="espacInt3"></div>
		<div class="noti">
			<div class="partNot1" id="textpartNot1">
				<span>ETIQUETA</span>
				<p>La Corporación Autónoma Regional de Cundinamarca – CAR y la Asociación Hortifrutícola de Colombia firman acuerdo de voluntades </p>
				<div class="btn-arrow btn-arrow-right btn-arrow-amarillo">
					<a href="#">
						<i class="icon i-arrow-large-right"></i>
					</a>
				</div>
			</div>
			<div class="partNot2"></div>
			<div class="partNot3"></div>
			<div class="partNot4">
				<div class="boxpartNot4Img"></div>
				<div class="boxpartNot4Text" id="textpartNot2">
					<span>ETIQUETA</span>
					<p>La Asociación Hortifrutícola de Colombia y la Universidad Nacional Abierta y a Distancia firman convenio marco de cooperación interinstitucional</p>
					<div class="btn-arrow btn-arrow-right btn-arrow-amarillo">
						<a href="#">
							<i class="icon i-arrow-large-right"></i>
						</a>
					</div>
				</div>
			</div>
		</div>
		<div class="espacInt6"></div>
		<div class="partNot5">
			<div class="row sinespa">
				<div class="col-sm-5 imgNota sinespa"></div>
				<div class="col-sm-7 sinespa">
					<div class="textNota" >
						<span>ETIQUETA</span>
						<p>La Asociación Hortifrutícola De Colombia y el Fondo para el Financiamiento Agropecuario firman un convenio de cooperación</p>
						<div class="btn-arrow btn-arrow-right btn-arrow-amarillo">
							<a href="#">
								<i class="icon i-arrow-large-right"></i>
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="subpartNot5-1"></div>
		<div class="partNot6">
			<div class="box-2do">
				<span> ETIQUETA</span>
				<p class="t2">La Asociación Hortifrutícola de Colombia y la Universidad Nacional Abierta y a Distancia firman convenio marco de cooperación interinstitucional</p>
				<div class="btn-arrow btn-arrow-right btn-arrow-blanco">
					<a href="#">
						<i class="icon i-arrow-large-right"></i>
					</a>
				</div>
				<div class="clearfix"></div>
			</div>
			<div class="espacInt3"></div>
			<div class="box-2do">
				<span> ETIQUETA</span>
				<p class="t2">La Asociación Hortifrutícola de Colombia y la Universidad Nacional Abierta y a Distancia firman convenio marco de cooperación interinstitucional</p>
				<div class="btn-arrow btn-arrow-right btn-arrow-blanco">
					<a href="#">
						<i class="icon i-arrow-large-right"></i>
					</a>
				</div>
				<div class="clearfix"></div>
			</div>
		</div>
	</div>
</div>

<div class="container mobil">
	<div class="anc85">
		<div class="espacInt3"></div>
		<div class="titulosect tamarillo">
			<img src="assets/img/iconh2-1.png" class="img-fluid">
			<h2>Noticias <span>/ News</span></h2>
		</div>
		<div class="espacInt3"></div>
		<div class="noti-mobil">
			<img src="assets/img/imgNoti.png" class="img-fluid">
		</div>
		<div class="noti-text-mobil">
			<span>PLAN NACIONAL</span>
			<p class="noti-text1">Lorem ipsum dolor ectet uer ips it</p>
			<p class="noti-text2">Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod lorem ipsum dolor sit amet.</p>
			<div class="btn-arrow btn-arrow-right btn-arrow-amarillo">
				<a href="#">
					<i class="icon i-arrow-large-right"></i>
				</a>
			</div>
		</div>
		<div class="espacInt3"></div>
		<div class="noti-mobil">
			<img src="assets/img/imgNoti2.png" class="img-fluid">
		</div>
		<div class="noti-text-mobil">
			<span>RECAUDO</span>
			<p class="noti-text3">Lorem ipsum dolor sit amet,
			consectetuer adipiscing elit</p>
			<div class="btn-arrow btn-arrow-right btn-arrow-amarillo">
				<a href="#">
					<i class="icon i-arrow-large-right"></i>
				</a>
			</div>
		</div>
		<div class="espacInt3"></div>
		<div class="noti-mobil"></div>
		<div class="noti-text-mobil">
			<span>RECAUDO</span>
			<p class="noti-text3">Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh</p>
			<p class="noti-text2">Lorem ipsum dolor sit amet, consectetuer adipiscing elit</p>
			<div class="btn-arrow btn-arrow-right btn-arrow-amarillo">
				<a href="#">
					<i class="icon i-arrow-large-right"></i>
				</a>
			</div>
		</div>
		<div class="espacInt3"></div>
		<div class="box-2do">
			<span> ETIQUETA</span>
			<p class="t2">La Asociación Hortifrutícola de Colombia y la Universidad Nacional Abierta y a Distancia firman convenio marco de cooperación interinstitucional</p>
			<div class="btn-arrow btn-arrow-right btn-arrow-blanco">
				<a href="#">
					<i class="icon i-arrow-large-right"></i>
				</a>
			</div>
			<div class="clearfix"></div>
		</div>
		<div class="espacInt3"></div>
		<div class="box-2do">
			<span> ETIQUETA</span>
			<p class="t2">La Asociación Hortifrutícola de Colombia y la Universidad Nacional Abierta y a Distancia firman convenio marco de cooperación interinstitucional hola</p>
			<div class="btn-arrow btn-arrow-right btn-arrow-blanco">
				<a href="#">
					<i class="icon i-arrow-large-right"></i>
				</a>
			</div>
			<div class="clearfix"></div>
		</div>
	</div>
</div>
<div class="espacInt4"></div>
<div class="container">
	<div class="anc85">
		<section>
			<div class="titulosect trojo">
				<img src="assets/img/iconh2-2.png" class="img-fluid otrot">
				<h2>Biblioteca Virtual <span>/ Virtual Library</span></h2>
			</div>
		</section>
	</div>
</div>
<div class="espacInt3"></div>
<div class="row sinespa  pc">
	<div class="col-sm-3 sinespa ">
		<div class="box-vd">
			<img src="assets/img/iconbtca1bn.png" class="lb1 img-fluid">
			<p>Fotos <span>Photos</span></p>
			<div class="btn-circulo-solido btn-circulo-solido-rojo">
				<button role="button">
					<i class="icon i-ver-mas"></i>
				</button>
			</div>
		</div>
	</div>
	<div class="col-sm-3 sinespa ">
		<div class="box-vd">
			<img src="assets/img/iconbtca2bn.png" class="lb2 img-fluid">
			<p>Videos <span>Videos</span></p>
			<div class="btn-circulo-solido btn-circulo-solido-rojo">
				<button role="button">
					<i class="icon i-ver-mas"></i>
				</button>
			</div>
		</div>
	</div>
	<div class="col-sm-3 sinespa ">
		<div class="box-vd">
			<img src="assets/img/iconbtca3bn.png" class="lb3 img-fluid">
			<p>Podcast <span>Podcast</span></p>
			<div class="btn-circulo-solido btn-circulo-solido-rojo">
				<button role="button">
					<i class="icon i-ver-mas"></i>
				</button>
			</div>
		</div>
	</div>
	<div class="col-sm-3 sinespa ">
		<div class="box-vd">
			<img src="assets/img/iconbtca4bn.png" class="lb4 img-fluid">
			<p>Libros <span>Books</span></p>
			<div class="btn-circulo-solido btn-circulo-solido-rojo">
				<button role="button">
					<i class="icon i-ver-mas"></i>
				</button>
			</div>
		</div>
	</div>
</div>
<!-- slider mobil-->
<div class="sliderverde">
	<div class="box-vd">
		<img src="assets/img/iconbtca1bn.png" class="lb1 img-fluid">
		<p>Fotos <span>Photos</span></p>
		<div class="btn-circulo-solido btn-circulo-solido-rojo">
			<button role="button">
				<i class="icon i-ver-mas"></i>
			</button>
		</div>
	</div>
	<div class="box-vd">
		<img src="assets/img/iconbtca2bn.png" class="lb2 img-fluid">
		<p>Videos <span>Videos</span></p>
		<div class="btn-circulo-solido btn-circulo-solido-rojo">
			<button role="button">
				<i class="icon i-ver-mas"></i>
			</button>
		</div>
	</div>
	<div class="box-vd">
		<img src="assets/img/iconbtca3bn.png" class="lb3 img-fluid">
		<p>Podcast <span>Podcast</span></p>
		<div class="btn-circulo-solido btn-circulo-solido-rojo">
			<button role="button">
				<i class="icon i-ver-mas"></i>
			</button>
		</div>
	</div>
	<div class="box-vd">
		<img src="assets/img/iconbtca4bn.png" class="lb4 img-fluid">
		<p>Libros <span>Books</span></p>
		<div class="btn-circulo-solido btn-circulo-solido-rojo">
			<button role="button">
				<i class="icon i-ver-mas"></i>
			</button>
		</div>
	</div>
</div>
<div class="espacInt2"></div>
<section style="position: relative;" class="pc">
	<div class="contaimgback">
		<div class="row">
			<div class="col-xl-6 sinespa img-back">
				<img src="assets/img/back-morado.png" class="img-fluid">
			</div>
		</div>
	</div>
	<div class="container">
		<div class="anc85">
			<div class="titulosect tmorado">
				<img src="assets/img/iconh2-3.png" class="img-fluid">
				<h2>Eventos<span>/ Events</span></h2>
			</div>
		</div>	
		<div class="espacInt3"></div>					
		<div class="slidereventos">
			<div class="event">
				<div class="row">
					<div class="col-6 sinespa">
						<div class="box-img-event"></div>
					</div>
					<div class="col-6 sinespa">
						<div class="baGris">
							<p class="lugar">ARMENIA - QUINDÍO</p>
							<p class="nombre">Seminario Internacional<br> de Aguacate</p>
							<p class="descripcion">Este evento tiene como objetivo socializar y divulgar las últimas tecnologías y conocimientos en la producción y administración del cultivo, de cara al mejoramiento productivo y competitivo de la cadena.</p>
							<ul class="datos">
								<li><img src="assets/img/hoja-morada.png" class="img-fluid"> 25 y 26 de marzo de 2021</li>
								<li><img src="assets/img/hoja-morada.png" class="img-fluid"> 8 a 5 p.m.</li>
							</ul>
							<div class="btn-arrow btn-arrow-right btn-arrow-morado">
								<a href="#">
									<i class="icon i-arrow-large-right"></i>
								</a>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="event">
				<div class="row">
					<div class="col-6 sinespa">
						<div class="box-img-event"></div>
					</div>
					<div class="col-6 sinespa">
						<div class="baGris">
							<p class="lugar">ARMENIA - QUINDÍO</p>
							<p class="nombre">Seminario Internacional<br> de Aguacate</p>
							<p class="descripcion">Este evento tiene como objetivo socializar y divulgar las últimas tecnologías y conocimientos en la producción y administración del cultivo, de cara al mejoramiento productivo y competitivo de la cadena.</p>
							<ul class="datos">
								<li><img src="assets/img/hoja-morada.png" class="img-fluid"> 25 y 26 de marzo de 2021</li>
								<li><img src="assets/img/hoja-morada.png" class="img-fluid"> 8 a 5 p.m.</li>
							</ul>
							<div class="btn-arrow btn-arrow-right btn-arrow-morado">
								<a href="#">
									<i class="icon i-arrow-large-right"></i>
								</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section style="position: relative;" class="mobil">
	<div class="contaimgback">
		<div class="row">
			<div class="col-xl-6 sinespa img-back">
				<img src="assets/img/back-morado.png" class="img-fluid">
			</div>
		</div>
	</div>
	<div class="container">
		<div class="anc85">
			<div class="titulosect tmorado">
				<img src="assets/img/iconh2-3.png" class="img-fluid">
				<h2>Eventos<span>/ Events</span></h2>
			</div>
		</div>
	</div>
	<div class="espacInt3"></div>					
	<div class="slidereventos-mobil">
		<div class="event">
			<div class="row sinespa">
				<div class="col-sm-6 sinespa">
					<div class="box-img-event"></div>
				</div>
				<div class="col-sm-6 sinespa">
					<div class="baGris">
						<p class="lugar">ARMENIA - QUINDÍO</p>
						<p class="nombre">Seminario Internacional<br> de Aguacate</p>
						<p class="descripcion">Este evento tiene como objetivo socializar y divulgar las últimas tecnologías y conocimientos en la producción y administración del cultivo, de cara al mejoramiento productivo y competitivo de la cadena.</p>
						<ul class="datos">
							<li><img src="assets/img/hoja-morada.png" class="img-fluid"> 25 y 26 de marzo de 2021</li>
							<li><img src="assets/img/hoja-morada.png" class="img-fluid"> 8 a 5 p.m.</li>
						</ul>
						<div class="btn-arrow btn-arrow-right btn-arrow-morado">
							<a href="#">
								<i class="icon i-arrow-large-right"></i>
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="event">
			<div class="row">
				<div class="col-sm-6 sinespa">
					<div class="box-img-event"></div>
				</div>
				<div class="col-sm-6 sinespa">
					<div class="baGris">
						<p class="lugar">ARMENIA - QUINDÍO</p>
						<p class="nombre">Seminario Internacional<br> de Aguacate</p>
						<p class="descripcion">Este evento tiene como objetivo socializar y divulgar las últimas tecnologías y conocimientos en la producción y administración del cultivo, de cara al mejoramiento productivo y competitivo de la cadena.</p>
						<ul class="datos">
							<li><img src="assets/img/hoja-morada.png" class="img-fluid"> 25 y 26 de marzo de 2021</li>
							<li><img src="assets/img/hoja-morada.png" class="img-fluid"> 8 a 5 p.m.</li>
						</ul>
						<div class="btn-arrow btn-arrow-right btn-arrow-morado">
							<a href="#">
								<i class="icon i-arrow-large-right"></i>
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<div class="espacInt4"></div>
<div class="espacInt3"></div>
<div class="container-fluid pc">
	<div class="ancwid">
		<div class="row">
			<div class="col-sm-4">
				<div class="prebox">
					<div class="box-circulo">
						<img src="<?php $rssql->Move(4); echo $rssql->fields["img"]; ?>" class="img-fluid">
					</div>
					<p class="text-cir texnarj"><?php echo $rssql->fields["titulo"]; ?></p>
					<div class="btn-arrow btn-arrow-right btn-arrow-mostaza">
						<a href="#">
							<i class="icon i-arrow-large-right"></i>
						</a>
					</div>
				</div>
				<div class="espacio"></div>
			</div>
			<div class="col-sm-4">
				<div class="prebox">
					<div class="box-circulo">
						<img src="<?php $rssql->Move(5); echo $rssql->fields["img"]; ?>" class="img-fluid">
					</div>
					<p class="text-cir tmenta"><?php echo $rssql->fields["titulo"]; ?></p>
					<div class="btn-arrow btn-arrow-right btn-arrow-azul">
						<a href="#">
							<i class="icon i-arrow-large-right"></i>
						</a>
					</div>
				</div>
				<div class="espacio"></div>
			</div>
			<div class="col-sm-4">
				<div class="prebox">
					<div class="box-circulo">
						<img src="<?php $rssql->Move(6); echo $rssql->fields["img"]; ?>" class="img-fluid">
					</div>
					<p class="text-cir texnarj"><?php echo $rssql->fields["titulo"]; ?> <br> &nbsp;</p>
					<div class="btn-arrow btn-arrow-right btn-arrow-naranja">
						<a href="#">
							<i class="icon i-arrow-large-right"></i>
						</a>
					</div>
				</div>
				<div class="espacio"></div>
			</div>
		</div>
	</div>
</div>
<div class="container mobil">
	<div class="slidercirculos">
		<div class="prebox">
			<div class="box-circulo">
				<img src="<?php $rssql->Move(4); echo $rssql->fields["img"]; ?>" class="img-fluid">
			</div>
			<p class="text-cir texnarj"><?php  echo $rssql->fields["titulo"]; ?></p>
			<div class="btn-arrow btn-arrow-right btn-arrow-mostaza">
				<a href="#">
					<i class="icon i-arrow-large-right"></i>
				</a>
			</div>
			<div class="espacio"></div>
		</div>
		<div class="prebox">
			<div class="box-circulo">
				<img src="<?php $rssql->Move(5); echo $rssql->fields["img"]; ?>" class="img-fluid">
			</div>
			<p class="text-cir tmenta"><?php  echo $rssql->fields["titulo"]; ?></p>
			<div class="btn-arrow btn-arrow-right btn-arrow-azul">
				<a href="#">
					<i class="icon i-arrow-large-right"></i>
				</a>
			</div>
			<div class="espacio"></div>
		</div>
		<div class="prebox">
			<div class="box-circulo">
				<img src="<?php $rssql->Move(6); echo $rssql->fields["img"]; ?>" class="img-fluid">
			</div>
			<p class="text-cir texnarj"><?php  echo $rssql->fields["titulo"]; ?> <br> &nbsp;</p>
			<div class="btn-arrow btn-arrow-right btn-arrow-naranja">
				<a href="#">
					<i class="icon i-arrow-large-right"></i>
				</a>
			</div>
			<div class="espacio"></div>
		</div>
	</div>
</div>



<div class="espacInt4"></div>
<div class="container pc">
	<div class="anc85">
		<section >
			<div class="titulosect trojo ">
				<img src="assets/img/iconh2-4.png" class="img-fluid tmms" >
				<h2>Revista F&H<span style="display: block;">/ F&H Magazine</span></h2>
			</div>
		</section>
		<div class="sliderRevistaRoja">
			<div class="revsect">
				<div class="row">
					<div class="col-lg-5 col-sm-6">
						<div class="espacInt4"></div>
						<div class="espacInt2"></div>
						<div class="row">
							<div class="col-sm-3 sinespa">
								<div class="roja">
									<p class="lugar">EDICIÓN</p>
									<p class="edicion">71</p>
								</div>
							</div>
							<div class="col-sm-9">
								<div class="roja">
									<p class="lugar rojo">NOVIEMBRE - DICIEMBRE</p>
									<p class="tit2">Protocolo de<br> bioseguridad</p>
									<p class="pt2">Para la prevención, contención y mitigación del Coronavirus <br> (COVID-19) en predios<br> hortifrutícolas</p>
									<div class="btn-arrow btn-arrow-right btn-arrow-rojo">
										<a href="#">
											<i class="icon i-arrow-large-right"></i>
										</a>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-7 col-sm-6">
						<div class="box-revista-roja">
							<img src="assets/img/back-rojo.png" class="img-fluid">
							<img src="assets/img/revista.jpg" class="imgbr-r">
						</div>
					</div>
				</div>
			</div>
			<div class="revsect">
				<div class="row">
					<div class="col-lg-5 col-sm-6">
						<div class="espacInt4"></div>
						<div class="espacInt2"></div>
						<div class="row">
							<div class="col-sm-3 sinespa">
								<div class="roja">
									<p class="lugar">EDICIÓN</p>
									<p class="edicion">71</p>
								</div>
							</div>
							<div class="col-sm-9">
								<div class="roja">
									<p class="lugar rojo">NOVIEMBRE - DICIEMBRE</p>
									<p class="tit2">Protocolo de<br> bioseguridad</p>
									<p class="pt2">Para la prevención, contención y mitigación del Coronavirus <br> (COVID-19) en predios<br> hortifrutícolas</p>
									<div class="btn-arrow btn-arrow-right btn-arrow-rojo">
										<a href="#">
											<i class="icon i-arrow-large-right"></i>
										</a>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-7 col-sm-6">
						<div class="box-revista-roja">
							<img src="assets/img/back-rojo.png" class="img-fluid">
							<img src="assets/img/revista.jpg" class="imgbr-r">
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="espacio"></div>
	</div>
</div>

<section>
	<div class="container mobil">
		<div class="anc85">
			<section >
				<div class="titulosect trojo ">
					<img src="assets/img/iconh2-4.png" class="img-fluid tmms">
					<h2>Revista F&H<span style="display: block;">/ F&H Magazine</span></h2>
				</div>
			</section>

			<div class="sliderRevistaRoja-mobil">
				<div class="revsect-mobil">
					<div class="roja-mobil" >
						<p class="lugar">EDICIÓN</p>
						<p class="edicion">72</p>
						<p class="lugar rojo">NOVIEMBRE - DICIEMBRE</p>
						<div class="btn-arrow btn-arrow-right btn-arrow-rojo">
							<a href="#">
								<i class="icon i-arrow-large-right"></i>
							</a>
						</div>
					</div>
					<img src="assets/img/revista.jpg" class="img-fluid" style="width: 100%;">
				</div>
				<div class="revsect-mobil">
					<div class="roja-mobil">
						<p class="lugar">EDICIÓN</p>
						<p class="edicion">72</p>
						<p class="lugar rojo">NOVIEMBRE - DICIEMBRE</p>
						<div class="btn-arrow btn-arrow-right btn-arrow-rojo">
							<a href="#">
								<i class="icon i-arrow-large-right"></i>
							</a>
						</div>
					</div>
					<img src="assets/img/revista.jpg" class="img-fluid" style="width: 100%;">
				</div>
			</div>
		</div>
	</div>
</section>
<section>
	<div class="bannerP">
		<div class="container-fluid ancwid">
			<div class="row">
				<div class="col-sm-5 offset-sm-1">
					<img src="assets/img/imgBPauta.png" class="img-fluid">
				</div>
				<div class="col-md-4 align-self-center">
					<div class="tbaner" style="margin-top: 5px;">
						<span class="cilo"></span>
						<p>Amplíe sus conocimientos<br>
						y administre su información</p>
						<a href="#" class="boton1"><img src="assets/img/flechasola.png"> </a>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<section>
	<div class="espacInt"></div>
	<div class="container-fluid">
		<div class="ancwid">
			<div class="centro">
				<section >
					<div class="titulosect tnj2">
						<img src="assets/img/iconh2-5.png" class="img-fluid">
						<h2>Estadísticas<span>/ Statistics</span></h2>
					</div>
				</section>
				<br>
			</div>
			<div id="projectFacts" class="sectionClass">
				<div class="factswrap" onscroll="myFunction()">
					<div class="row">
						<div class="col-md-3 col-sm-6 col-6">
							<div class="estadist">
								<div class="box-imgEst">
									<img src="assets/img/Grupo 5738.png" >
								</div>
								<div class="animated animated" data-number="1.060.796" style="visibility: visible;">
									<p id="number1">1.060.796</p>
								</div>
								<span>Área sembrada <br>(Ha)</span>
							</div>
						</div>
						<div class="col-md-3 col-sm-6 col-6">
							<div class="estadist">
								<div class="box-imgEst">
									<img src="assets/img/Grupo 5737.png" class="img-fluid">
								</div>
								<div class="animated animated" data-number="11.895.791" style="visibility: visible;">
									<p id="number2">11.895.791</p>
								</div>
								<span>Producción (Ton)</span>
							</div>
						</div>
						<div class="col-md-3 col-sm-6 col-6">
							<div class="estadist">
								<div class="box-imgEst">
									<img src="assets/img/Grupo 5739.png" class="img-fluid">
								</div>
								<div class="animated animated" data-number="409,38" style="visibility: visible;">
									<p id="number3">409,38</p>
								</div>
								<span>Exportaciones capítulo 7 y 8 <br>(Millones de $US)</span>
							</div>
						</div>
						<div class="col-md-3 col-sm-6 col-6">
							<div class="estadist">
								<div class="box-imgEst">
									<img src="assets/img/Grupo 5740.png" class="img-fluid">
								</div>
								<div class="animated animated" data-number="7.740.534" style="visibility: visible;">
									<p id="number4">7.740.534</p>
								</div>
								<span>Valor de la producción (Millones<br>de pesos constantes 2005)</span>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="d-flex align-items-center">
				<p class="txt-mostaza mb-0"><strong>Ver más estadísticas del sector</strong></p>
				<div class="btn-circulo-solido btn-circulo-solido-mostaza">
					<button role="button">
						<i class="icon i-ver-mas"></i>
					</button>
				</div>  
			</div>
			<a href="#" class="plus">Ver más estadísticas del sector <img src="assets/img/Grupo 2436.png"></a>
			<!--<a href="#" class="plus">Ver más estadísticas del sector <img src="assets/img/Grupo 2436.png"></a>-->
		</div>
	</div>
</div>
</section>
<section class="publicidad-2">
	<div class="container">
		<div class="anc85">
			<p class="publi">Publicidad</p>
			<img src="assets/img/banner_pauta_home_afiliese_asohofrucol-desktop2.png" class="img-fluid bannerpulibicidad">
		</div>
	</div>
</section>
<div class="espacInt"></div>
<div class="container">
	<div class="anc85">
		<div class="titulosect magent1">
			<img src="assets/img/iconh2-6.png" class="img-fluid tmms tmotr">
			<h2>Coma Sano Viva Sano<br><span>/ Eat Healthy Live Healty</span></h2>
		</div>
		<br>
		<div class="row pc">
			<div class="col-sm-4">
				<img src="assets/img/01-Drinks+JM-16-622.png" class="img-fluid">
				<div class="bolx-mag">
					<p class="time"><img src="assets/img/time.png"> 30 mins</p>
					<p class="tgrande">
						Granizado <br>refrescante de lulo
					</p>
					<div class="btn-arrow btn-arrow-right btn-arrow-limon">
						<a href="#">
							<i class="icon i-arrow-large-right"></i>
						</a>
					</div>
				</div>
			</div>
			<div class="col-sm-4">
				<div class="bolx-mag">
					<p class="time"><img src="assets/img/time.png"> 15 mins</p>
					<p class="tgrande">
						Batido de frutos rojos
					</p>
					<div class="btn-arrow btn-arrow-right btn-arrow-limon">
						<a href="#">
							<i class="icon i-arrow-large-right"></i>
						</a>
					</div>
				</div>
				<img src="assets/img/Grupo 5741.png" class="img-fluid">
			</div>
			<div class="col-sm-4">
				<img src="assets/img/04-Drinks+JM-72-774-OK.png" class="img-fluid">
				<div class="bolx-mag">
					<p class="time"><img src="assets/img/time.png"> 10 mins</p>
					<p class="tgrande">
						Batido vitamínico de<br> fresa
					</p>
					<div class="btn-arrow btn-arrow-right btn-arrow-limon">
						<a href="#">
							<i class="icon i-arrow-large-right"></i>
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<section>
	<!-- slider batidos -->
	<div class="sliderbatidos">
		<div class="dp">
			<img src="assets/img/01-Drinks+JM-16-622.png" class="img-fluid">
			<div class="bolx-mag">
				<p class="time"><img src="assets/img/time.png"> 30 mins</p>
				<p class="tgrande">
					Granizado <br>refrescante de lulo
				</p>
				<div class="btn-arrow btn-arrow-right btn-arrow-limon">
					<a href="#">
						<i class="icon i-arrow-large-right"></i>
					</a>
				</div>
			</div>
		</div>

		<div class="dp">
			<div class="bolx-mag">
				<p class="time"><img src="assets/img/time.png"> 15 mins</p>
				<p class="tgrande">
					Batido de frutos rojos
				</p>
				<div class="btn-arrow btn-arrow-right btn-arrow-limon">
					<a href="#">
						<i class="icon i-arrow-large-right"></i>
					</a>
				</div>
			</div>
			<img src="assets/img/Grupo 5741.png" class="img-fluid">
		</div>

		<div class="dp">
			<img src="assets/img/04-Drinks+JM-72-774-OK.png" class="img-fluid">
			<div class="bolx-mag">
				<p class="time"><img src="assets/img/time.png"> 10 mins</p>
				<p class="tgrande">
					Batido vitamínico de<br> fresa
				</p>
				<div class="btn-arrow btn-arrow-right btn-arrow-limon">
					<a href="#">
						<i class="icon i-arrow-large-right"></i>
					</a>
				</div>
			</div>
		</div>
	</div>
	<br>
	<div class="container">
		<div class="anc85">
			<div class="row pc">
				<div class="col-sm-4">
					<div class="box-ciurc2">
						<img src="assets/img/Grupo 4602.png" class="img-fluid">
					</div>
				</div>
				<div class="col-sm-4">
					<div class="box-ciurc2">
						<img src="assets/img/Grupo 4604.png" class="img-fluid">
					</div>
				</div>
				<div class="col-sm-4">
					<div class="box-ciurc2">
						<img src="assets/img/Grupo 5754.png" class="img-fluid">
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- slider --frutas-->
	<div class="sliderfrutas">
		<div class="frut">
			<div class="box-ciurc2">
				<img src="assets/img/Grupo 4602.png" class="img-fluid">
			</div>
		</div>
		<div class="frut">
			<div class="box-ciurc2">
				<img src="assets/img/Grupo 4604.png" class="img-fluid">
			</div>
		</div>
		<div class="frut">
			<div class="box-ciurc2">
				<img src="assets/img/Grupo 5754.png" class="img-fluid">
			</div>
		</div>
	</div>
</section>
<div class="espacio"></div>
<section style="text-align: center;" class="publicidad-2">
	<div class="espacInt6"></div>
	<div class="titulosect verde2">
		<h2>Nuestros aliados <span>/ Our Partners</span></h2>
	</div>
	<div class="espacInt"></div>
	<div class="container-fluid">
		<div id="carousellogos" class="carousel slide" data-ride="carousel">
			<ol class="carousel-indicators">
				<li data-target="#carousellogos" data-slide-to="0" class="active"></li>
				<li data-target="#carousellogos" data-slide-to="1"></li>
				<li data-target="#carousellogos" data-slide-to="2"></li>
			</ol>
			<div class="carousel-inner">
				<div class="carousel-item active">
					<div class="row">
						<div class="col-sm col-6">
							<div class="logoaliados">
								<a href="#">
									<img src="assets/img/logos_grupo_1/logo_aliados_1_fondo_adaptacion_gris.png" class="img-fluid">
								</a>
							</div>
						</div>
						<div class="col-sm col-6">
							<div class="logoaliados2">
								<a href="#">
									<img src="assets/img/logos_grupo_1/logo_aliados_2_pnud_gris.png" class="img-fluid">
								</a>
							</div>
						</div>
						<div class="col-sm col-6">
							<div class="logoaliados3">
								<a href="#">
									<img src="assets/img/logos_grupo_1/logo_aliados_3_Ciat_gris.png" class="img-fluid">
								</a>
							</div>
						</div>
						<div class="col-sm col-6">
							<div class="logoaliados4">
								<a href="#">
									<img src="assets/img/logos_grupo_1/logo_aliados_4_colombia_responde_gris.png" class="img-fluid">
								</a>
							</div>
						</div>
						<div class="col-sm col-6">
							<div class="logoaliados5">
								<a href="#">
									<img src="assets/img/logos_grupo_1/logo_aliados_5_consolidacion_territorial_gris.png" class="img-fluid">
								</a>
							</div>
						</div>
						<div class="col-sm col-6">
							<div class="logoaliados6">
								<a href="#">
									<img src="assets/img/logos/logo_aliados_6_corpoica_gris.png" class="img-fluid">
								</a>
							</div>
						</div>
						<div class="col-sm col-6">
							<div class="logoaliados7">
								<a href="#">
									<img src="assets/img/logos_grupo_1/logo_aliados_7_minagricultura_gris.png" class="img-fluid">
								</a>
							</div>
						</div>
						<div class="col-sm col-6">
							<div class="logoaliados8">
								<a href="#">
									<img src="assets/img/logos_grupo_1/logo_aliados_8_minambiente_gris.png" class="img-fluid">
								</a>
							</div>
						</div>
				<!--<div class="col-sm col-6">
					<div class="logoaliados9">
						<a href="#">
							<img src="assets/img/logos/logo_aliados_9_mincit_gris.png" class="img-fluid">
						</a>
					</div>
				</div>-->
				<div class="col-sm col-6">
					<div class="logoaliados10">
						<a href="#">
							<img src="assets/img/logos_grupo_1/logo_aliados_10_minsalud_gris.png" class="img-fluid">
						</a>
					</div>
				</div>
			</div>
		</div>
		<div class="carousel-item">
			<div class="row">
				<div class="col-sm col-6">
					<div class="grupo2-1">
						<a href="#">
							<img src="assets/img/logos_grupo_2/logo_aliados_11_finagro_gris.png" class="img-fluid">
						</a>
					</div>
				</div>
				<div class="col-sm col-6">
					<div class="grupo2-2">
						<a href="#">
							<img src="assets/img/logos_grupo_2/logo_aliados_12_fao_gris.png" class="img-fluid">
						</a>
					</div>
				</div>
				<div class="col-sm col-6">
					<div class="grupo2">
						<a href="#">
							<img src="assets/img/logos_grupo_2/logo_aliados_13_bancoldex_gris.png" class="img-fluid">
						</a>
					</div>
				</div>
				<div class="col-sm col-6">
					<div class="grupo2">
						<a href="#">
							<img src="assets/img/logos_grupo_2/logo_aliados_14_antioquia_gris.png" class="img-fluid">
						</a>
					</div>
				</div><div class="col-sm col-6">
					<div class="grupo2">
						<a href="#">
							<img src="assets/img/logos_grupo_2/logo_aliados_15_gobernacion_caldas_gris.png" class="img-fluid">
						</a>
					</div>
				</div>
				<div class="col-sm col-6">
					<div class="grupo2">
						<a href="#">
							<img src="assets/img/logos_grupo_2/logo_aliados_16_unodc_gris.png" class="img-fluid">
						</a>
					</div>
				</div><div class="col-sm col-6">
					<div class="grupo2">
						<a href="#">
							<img src="assets/img/logos_grupo_2/logo_aliados_17_unad_gris.png" class="img-fluid">
						</a>
					</div>
				</div>
				<div class="col-sm col-6">
					<div class="grupo2">
						<a href="#">
							<img src="assets/img/logos_grupo_2/logo_aliados_18_universidad_nacional_gris.png" class="img-fluid">
						</a>
					</div>
				</div><div class="col-sm col-6">
					<div class="grupo2">
						<a href="#">
							<img src="assets/img/logos_grupo_2/logo_aliados_19_programa_transformacion_productiva_gris.png" class="img-fluid">
						</a>
					</div>
				</div>
				<div class="col-sm col-6">
					<div class="grupo2">
						<a href="#">
							<img src="assets/img/logos_grupo_2/logo_aliados_20_procolombia_gris.png" class="img-fluid">
						</a>
					</div>
				</div>
			</div>
		</div>
		<div class="carousel-item">
			<div class="row">
				<div class="col-sm col-6">
					<div class="grupo3">
						<a href="#">
							<img src="assets/img/logos_grupo_3/logo_aliados_22_gobernación_atlantico_gris.png" class="img-fluid">
						</a>
					</div>
				</div>
				<div class="col-sm col-6">
					<div class="grupo3">
						<a href="#">
							<img src="assets/img/logos_grupo_3/logo_aliados_23_ica_gris.png" class="img-fluid">
						</a>
					</div>
				</div>
				<div class="col-sm col-6">
					<div class="grupo3">
						<a href="#">
							<img src="assets/img/logos_grupo_3/logo_aliados_24_banco_agrario_gris.png" class="img-fluid">
						</a>
					</div>
				</div>
				<div class="col-sm col-6">
					<div class="grupo3">
						<a href="#">
							<img src="assets/img/logos_grupo_3/logo_aliados_25_bienestar_familiar_gris.png" class="img-fluid">
						</a>
					</div>
				</div>
				<div class="col-sm col-6">
					<div class="grupo3">
						<a href="#">
							<img src="assets/img/logos_grupo_3/logo_aliados_26_cundinamarca_gris.png" class="img-fluid">
						</a>
					</div>
				</div>
				<div class="col-sm col-6">
					<div class="grupo3">
						<a href="#">
							<img src="assets/img/logos_grupo_3/logo_aliados_28_sena_gris.png" class="img-fluid">
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
</div>
<div class="clearfix"></div>
<div class="espacInt"></div>
</section>
<div class="espacInt4"></div>
<section>
	<div class="container">
		<div class="anc85">
			<section class="mobil">
				<div class="titulosect tnj2">
					<img src="assets/img/iconh2-7.png" class="img-fluid tmms tmotr">
					<h2><?php $rssql->Move(7); echo $rssql->fields["titulo"]; ?><br><span><?php echo $rssql->fields["subtitulo"]; ?></span></h2>
				</div>
			</section>
		</div>
	</div>
	<div class="container-fluid sinespa">
		<div class="ancwid">
			<div class="row sinespa">
				<div class="col-sm-6 sinespa">
					<img src="<?php echo $rssql->fields["img"]; ?>" class="img-fluid">
				</div>
				<div class="col-sm-6">
					<section class="pc p-mas">
						<div class="titulosect tnj2">
							<img src="assets/img/iconh2-7.png" class="img-fluid tmms tmotr">
							<h2><?php  echo $rssql->fields["titulo"]; ?><br><span><?php echo $rssql->fields["subtitulo"]; ?></span></h2>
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
								<p class="pt2 pt2mobil"><?php echo $rssql->fields["texto1"];  ?> </p>
								<br>
								<div class="btn-arrow btn-arrow-right btn-arrow-mostaza">
									<a href="#">
										<i class="icon i-arrow-large-right"></i>
									</a>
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
<section>
	<br>
	<div class="container">
		<div class="row">
			<div class="col-sm-3 col-6">
				<div class="box-rees br1" >
					<a href="#"><img src="assets/img/redesverds1.png" class="img-fluid"></a>
				</div>
			</div>
			<div class="col-sm-3 col-6">
				<div class="box-rees br2">
					<a href="#"><img src="assets/img/redesverds2.png" class="img-fluid"></a>
				</div>
			</div>
			<div class="col-sm-3 col-6">
				<div class="box-rees br3">
					<a href="#"><img src="assets/img/redesverds3.png" class="img-fluid"></a>
				</div>
			</div>
			<div class="col-sm-3 col-6">
				<div class="box-rees br4">
					<a href="#"><img src="assets/img/redesverds4.png" class="img-fluid"></a>
				</div>
			</div>
		</div>
	</section>
	<div class="espacio"></div>
	<section style="text-align: center;" class="publicidad-2">
		<div class="titulosect verde2">
			<h2>Nuestras Certificaciones<span> / Our Certifications</span></h2>
		</div>
		<div class="espacInt"></div>
		<div class="container">
			<div class="anc85">
				<div class="espacInt3"></div>
				<div class="row justify-content-center">
					<div class="col-sm-2 col-4">
						<div class="box-icontec">
							<img src="assets/img/icontec1.png" class="img-fluid">
						</div>
					</div>
					<div class="col-sm-2 col-4">
						<div class="box-icontec">
							<img src="assets/img/icontec2.png" class="img-fluid">
						</div>
					</div>
					<div class="col-sm-2 col-4">
						<div class="box-icontec">
							<img src="assets/img/icontec3.png" class="img-fluid">
						</div>
					</div>
					<div class="col-sm-2 col-4">
						<div class="box-icontec">
							<img src="assets/img/icontec4.png" class="img-fluid">
						</div>
					</div>
					<div class="col-sm-2 col-4">
						<div class="box-icontec">
							<img src="assets/img/icontec5.png" class="img-fluid">
						</div>
					</div>
				</div>
				<div class="espacInt6"></div>
			</div>
		</div>
	</section>
	<div class="clearfix"></div>
<!--<section>
	<div class="imgfoot">
		<div class="container">
			<div class="anc85">
				<div class="texto-t">
					<span>Con su recaudo se fomenta <br>
					la productividad de</span>
					<p>Los frutos del<br>
					Campo colombiano</p>
				</div>
				<img src="assets/img/Grupo 5668.png" class="mobil img-fluid img-fot">
				<a href="#" class="boton2"> <img src="assets/img/Grupo 4616.png"></a>
			</div>
			<div class="espacio-foot"></div>
		</div>
	</div>
</section>-->
<section>
	<div class="espacInt5"></div>
	<div class="imgfoot">
		<div class="container">
			<div class="anc85">
				<div class="box-texto-foot">
					<div class="texto-t">
						<span><?php $rssql->Move(8); echo $rssql->fields["titulo"]; ?></span>
						<p><?php  echo $rssql->fields["subtitulo"]; ?></p>
					</div>
					<a href="#" class="boton2"> <img src="assets/img/Grupo 4616.png"></a>
				</div>
			</div>
		</div>
		<img src="assets/img/banner2.jpg"  class="back-imgboot">
	</div>
</section>
<div class="clearfix"></div>


