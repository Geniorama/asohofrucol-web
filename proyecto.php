<?php include_once(__DIR__ . '/inc/as-plantilla-switch.php');
if (as_pp_reemplazo('proyectos')) { $_GET['p'] = 'proyectos'; include(__DIR__ . '/proyecto-pagina.php'); return; } ?>
<!-- Ajustes medianos 2026 (R07/R10): Chart.js 4 aislado como window.Chart4; window.Chart sigue siendo la v1 del sitio -->
<script>window.__asChart1 = window.Chart;</script>
<script src="assets/js/chart4/chart.umd.min.js"></script>
<script>window.Chart4 = window.Chart; window.Chart = window.__asChart1;</script>
<script src="assets/js/ajustes-graficas.js?v=3"></script>
<?php
$banners = $db->Execute("SELECT * FROM bannersHome WHERE seccion=3");
$rssql = $db->Execute("SELECT * FROM contenidos WHERE seccion=3");
$rssqlnuevo = $db->Execute("SELECT * FROM contenidos WHERE seccion=3 AND estado=1 AND nuevocontenido=1");
?>

<script async src="https://www.googletagmanager.com/gtag/js?id=G-8JE9E6WFTB"></script>
<script>
window.dataLayer = window.dataLayer || [];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','G-8JE9E6WFTB');
</script>
<meta name="description" content="El Fondo Nacional de Fomento Hortifrutícola –FNFH cofinancia planes, programas y proyectos para el mejoramiento y competitividad del subsector hortifrutícola, bajo los lineamientos establecidos en la Ley 118 de 1994">
<meta name="keywords" content="Proyectos,Programas">


<section class="bloq-sup">
  <div class="b-height30"></div>
  <div class="box-titulo">
	<div class="container">
	  <div class="b-width85 box-center">
		<div class="row ttGrand">
		  <div class="col-sm-6">
			<div class="row">
			  <div class="col-4 col-md-4 align-self-center rectborder">
				<img src="<?php echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid">
			  </div>
			  <div class="col-8 col-md-8 align-self-center">
				<h2 class="intMenta"><?php echo $rssql->fields["titulo"]; ?></h2>
			  </div>
			</div>
			<div id="gif-container" style="display:none"><img src="Proyectos.gif" alt="Proyectos" /></div>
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
	<a target="_blank" href="<?php echo $banners->fields["vinculo"]; ?>"> <img src="<?php echo $banners->fields["img"]; ?>" title="<?php echo $banners->fields["alt1"]; ?>" alt="<?php echo $banners->fields["alt1"]; ?>" class="d-block w-100 cabproy"></a>
  <?php } ?>
</section>
<section class="menuInt">
	<div class="container-fluid sinespa">
		<div class="row" style="--bs-gutter-x: 0rem !important;">
			<div class="col sinespa"><a class="itemM1 submenuint menumenta activeMenumenta" href="#programas">Programas</a></div>
			<div class="col sinespa"><a class="itemM2 submenuint menumenta" href="#Seguimiento">Seguimiento y Control</a></div>
		</div>
	</div>
</section>


<!-- Titulo Programas -->
<section class="titulos">
	<a id="programas"></a>
	<div class="b-height45"></div>
	<div class="container">
		<div class="b-width80 box-center">
			<div class="intitulo middle">
				<img src="assets/img/proyectos/iconpy01.png" class="img-fluid" />
				<h2 class="intMenta">Programas</h2>
			</div>
		</div>
	</div>
	<div class="b-height30"></div>
</section>


<!-- Programas -->
<section class="cont-int">
  <img src=" <?php $rssql->MoveNext();echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid imgfull mobil" />
  <div class="b-height15 mobil"></div>
  <div class="container">
	<div class="b-width80 box-center">
	  <div class="row">
		<div class="col-sm-6">
		  <div class="subtInt">
			<h2 class="tjc1"><?php echo $rssql->fields["titulo"]; ?></h2>
			<h3 class="tjc2"><?php echo $rssql->fields["subtitulo"]; ?></h3>
			<span class="lineInt backmentaint"></span>
		  </div>
		  <!-- contenido ingles / español ===-->
		  <div class="b-height15"></div>
		  <ul class="nav proycidioma" id="pills-tab" role="tablist">
			<li class="nav-item btn-circulo btn-circulo-idioma btn-circulo-idioma-azul" role="presentation">
			  <button role="button" class="inglesEspanol active" id="pills-esp-tab" data-toggle="pill" href="#pills-esp" aria-controls="pills-esp" aria-selected="true" data-targetidioma="esp">
				<i class="icon i-esp"></i>
			  </button>
			</li>
			<li class="btn-circulo btn-circulo-idioma btn-circulo-idioma-azul" role="presentation">
			  <button role="button" class="inglesEspanol" id="pills-eng-tab" data-toggle="pill" href="#pills-eng" aria-controls="pills-eng" aria-selected="false" data-targetidioma="eng">
				<i class="icon i-eng"></i>
			  </button>
			</li>
		  </ul>
		  <div class="b-height10"></div>
		  <div class="tab-content" id="pills-tabContent" style="border: 0;">
			<div class="tab-pane fade show active" id="pills-esp" role="tabpanel" aria-labelledby="pills-esp-tab"><?php echo $rssql->fields["texto1"]; ?></div>
			<div class="tab-pane fade" id="pills-eng" role="tabpanel" aria-labelledby="pills-eng-tab"><?php echo $rssql->fields["texto1en"]; ?></div></div>
		</div>
		<div class="col-sm-6 sinmgMobil">
		  <div class="imgprograma-comercio" style="position: relative;">
			<img src="assets/img/proyectos/imag_fondo_textura_programas2.png" class="img1py">
			<div class="b-width90 box-center">
			  <img src=" <?php echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid imgfull pc" />
			</div>
		  </div>
		</div>
	  </div>
	</div><!-- 80% =======-->
  </div><!-- fin container =======-->
</section>


<!-- Los 4 perfiles -->
<section class="pc">
  <div class="b-height45"></div>
  <div class="container-fluid sinespa">
	<ul class="row nav ulpillsPY" id="pills-tab" role="tablist">
	  <li class="nav-item col-sm-3 sinespa" role="presentation">
		<a class="active" id="pills-Invest-tab" data-toggle="pill" href="#pills-Invest" role="tab" aria-controls="pills-Invest" aria-selected="true">
		  <div class="box-listpy">
			<img src=" <?php $rssql->MoveNext();echo $img1 = $rssql->fields["img"]; ?>" title="<?php echo $altimg1=$rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid" />
			<p class="col1"> <?php echo $titulo1 = $rssql->fields["titulo"]; ?></p>
			<span><?php echo $subtitulo1 = $rssql->fields["subtitulo"];$texto1 = $rssql->fields["texto1"];$texto1en = $rssql->fields["texto1en"]; ?></span>
			<div class="lnInt bcol1"></div>
		  </div>
		</a>
	  </li>
	  <li class="nav-item col-sm-3 sinespa" role="presentation">
		<a class="" id="pills-asist-tab" data-toggle="pill" href="#pills-asist" role="tab" aria-controls="pills-asist" aria-selected="false">
		  <div class="box-listpy">
			<img src="<?php $rssql->MoveNext();echo $img2 = $rssql->fields["img"]; ?>" title="<?php echo $altimg2=$rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid" />
			<p class="col2"><?php echo $titulo2 = $rssql->fields["titulo"]; ?></p>
			<span><?php echo $subtitulo2 = $rssql->fields["subtitulo"];$texto2 = $rssql->fields["texto1"];$texto2en = $rssql->fields["texto1en"]; ?></span>
			<div class="lnInt bcol2"></div>
		  </div>
		</a>
	  </li>
	  <li class="nav-item col-sm-3 sinespa" role="presentation">
		<a class="" id="pills-transf-tab" data-toggle="pill" href="#pills-transf" role="tab" aria-controls="pills-transf" aria-selected="false">
		  <div class="box-listpy">
			<img src="<?php $rssql->MoveNext();echo $img3 = $rssql->fields["img"]; ?>" title="<?php echo $altimg3=$rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid" />
			<p class="col3"><?php echo $titulo3 = $rssql->fields["titulo"]; ?></p>
			<span><?php echo $subtitulo3 = $rssql->fields["subtitulo"];$texto3 = $rssql->fields["texto1"];$texto3en = $rssql->fields["texto1en"]; ?></span>
			<div class="lnInt bcol3"></div>
		  </div>
		</a>
	  </li>
	  <li class="nav-item col-sm-3 sinespa" role="presentation">
		<a class="" id="pills-capact-tab" data-toggle="pill" href="#pills-capact" role="tab" aria-controls="pills-capact" aria-selected="false">
		  <div class="box-listpy">
			<img src="<?php $rssql->MoveNext();echo $img4 = $rssql->fields["img"]; ?>" title="<?php echo $altimg4=$rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid" />
			<p class="col4"><?php echo $titulo4 = $rssql->fields["titulo"]; ?></p>
			<span><?php echo $subtitulo4 = $rssql->fields["subtitulo"];$texto4 = $rssql->fields["texto1"];$texto4en = $rssql->fields["texto1en"]; ?></span>
			<div class="lnInt bcol4"></div>
		  </div>
		</a>
	  </li>
	</ul>
	<div class="tab-content contepill" id="pills-tabContent">
	  <div class="tab-pane fade show active" id="pills-Invest" role="tabpanel" aria-labelledby="pills-Invest-tab">
		<div class="container">
		  <div class="row">
			<div class="col-sm-6"><?php echo $texto1; ?></div>
			<div class="col-sm-6"><p class="textparrafo intGris1 borderlat3"><?php echo $texto1en; ?></p></div>
		  </div>
		</div>
	  </div>
	  <div class="tab-pane fade" id="pills-asist" role="tabpanel" aria-labelledby="pills-asist-tab">
		<div class="container">
		  <div class="row">
			<div class="col-sm-6"><?php echo $texto2; ?></div>
			<div class="col-sm-6"><?php echo $texto2en; ?></div>
		  </div>
		</div>
	  </div>
	  <div class="tab-pane fade" id="pills-transf" role="tabpanel" aria-labelledby="pills-transf-tab">
		<div class="container">
		  <div class="row">
			<div class="col-sm-6"><?php echo $texto3; ?></div>
			<div class="col-sm-6"><?php echo $texto3en; ?></div>
		  </div>
		</div>
	  </div>
	  <div class="tab-pane fade" id="pills-capact" role="tabpanel" aria-labelledby="pills-capact-tab">
		<div class="container">
		  <div class="row">
			<div class="col-sm-6"><?php echo $texto4; ?></div>
			<div class="col-sm-6"><?php echo $texto4en; ?></div>
		  </div>
		</div>
	  </div>
	</div>
  </div>
</section>
<section class="mobil">
	<div class="sliderProyectos">
		<div class="box-slider">
			<div class="box-listpy">
				<img src="<?php echo $img1; ?>" title="<?php echo $altimg1; ?>" alt="<?php echo $altimg1; ?>" class="img-fluid mlpm" />
				<p class="col1"><?php echo $titulo1; ?></p>
				<span><?php echo $subtitulo1; ?></span>
			</div>
			<div class="borderpp bcol1"></div>
			<div class="boxtext-slider"><?php echo $texto1; ?><?php echo $texto1en; ?></div>
		</div>
		<div class="box-slider">
			<div class="box-listpy">
				<img src="<?php echo $img2; ?>" title="<?php echo $altimg2; ?>" alt="<?php echo $altimg2; ?>" class="img-fluid">
				<p class="col2"><?php echo $titulo2; ?></p>
				<span><?php echo $subtitulo2; ?></span>
			</div>
			<div class="borderpp bcol2"></div>
			<div class="boxtext-slider"><?php echo $texto2; ?><?php echo $texto2en; ?></div>
		</div>
		<div class="box-slider">
			<div class="box-listpy">
				<img src="<?php echo $img3; ?>" title="<?php echo $altimg3; ?>" alt="<?php echo $altimg3; ?>" class="img-fluid">
				<p class="col3"><?php echo $titulo3; ?></p>
				<span><?php echo $subtitulo3; ?></span>
			</div>
			<div class="borderpp bcol3"></div>
			<div class="boxtext-slider"><?php echo $texto3; ?><?php echo $texto3en; ?></div>
		</div>
		<div class="box-slider">
			<div class="box-listpy">
				<img src="<?php echo $img4; ?>" title="<?php echo $altimg4; ?>" alt="<?php echo $altimg4; ?>" class="img-fluid">
				<p class="col4"><?php echo $titulo4; ?></p>
				<span><?php echo $subtitulo4; ?></span>
			</div>
			<div class="borderpp bcol4"></div>
			<div class="boxtext-slider"><?php echo $texto4; ?><?php echo $texto4en; ?></div>
		</div>
	</div>
</section>


<!-- Programa de Mercadeo -->
<section class="cont-int">
  <div class="b-height30"></div>
  <img src="<?php $rssql->MoveNext();echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid imgfull mobil" />
  <div class="b-height15 mobil"></div>
  <div class="container">
	<div class="b-width80 box-center">
	  <div class="row">
		<div class="col-sm-6 sinmgMobil">
		  <div class="imgprograma-comercio" style="position: relative;">
			<img src="assets/img/proyectos/imag_fondo_textura_programa_mercadeo.png" class="img1py">
			<div class="b-width85">
			  <img src="<?php echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid imgfull pc" />
			</div>
		  </div>
		</div>
		<div class="col-sm-6">
		  <div class="subtInt">
			<h2><?php echo $rssql->fields["titulo"]; ?></h2>
			<h3><?php echo $rssql->fields["subtitulo"]; ?></h3>
			<span class="lineInt backmentaint"></span>
		  </div>
		  <!-- contenido ingles / español ===-->
		  <div class="b-height15"></div>
		  <ul class="nav proycidioma" id="pills-tab" role="tablist">
			<li class="nav-item btn-circulo btn-circulo-idioma btn-circulo-idioma-azul" role="presentation">
			  <button role="button" class="inglesEspanol active" id="pills-esp-tab2" data-toggle="pill" href="#pills-esp2" aria-controls="pills-esp2" aria-selected="true" data-targetidioma="esp">
				<i class="icon i-esp"></i>
			  </button>
			</li>
			<li class="btn-circulo btn-circulo-idioma btn-circulo-idioma-azul" role="presentation">
			  <button role="button" class="inglesEspanol" id="pills-eng-tab2" data-toggle="pill" href="#pills-eng2" aria-controls="pills-eng2" aria-selected="false" data-targetidioma="eng">
				<i class="icon i-eng"></i>
			  </button>
			</li>
		  </ul>
		  <div class="b-height10"></div>
		  <div class="tab-content" id="pills-tabContent">
			<div class="tab-pane fade show active" id="pills-esp2" role="tabpanel" aria-labelledby="pills-esp2-tab">
			  <?php echo $rssql->fields["texto1"]; ?>
			</div>
			<div class="tab-pane fade" id="pills-eng2" role="tabpanel" aria-labelledby="pills-eng2-tab">
			  <?php echo $rssql->fields["texto1en"]; ?></div>
		  </div>
		</div>
	  </div>
	</div><!-- 80% =======-->
  </div><!-- fin container =======-->
</section>


<section class="pc">
  <div class="b-height45"></div>
  <ul class="row nav ulpillsPY" id="pills-tab" role="tablist">
	<li class="nav-item col-sm-3 sinespa" role="presentation">
	  <a class="active" id="pills-forma-tab" data-toggle="pill" href="#pills-forma" role="tab" aria-controls="pills-forma" aria-selected="true">
		<div class="box-listpy">
		  <img src="<?php $rssql->MoveNext();echo $img1 = $rssql->fields["img"]; ?>" title="<?php echo $altttm1=$rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid" />
		  <p class="col1"><?php echo $titulo1 = $rssql->fields["titulo"]; ?></p>
		  <span class="atlotext1"><?php echo $subtitulo1 = $rssql->fields["subtitulo"];$texto1 = $rssql->fields["texto1"];$texto1en = $rssql->fields["texto1en"]; ?></span>
		  <div class="lnInt bcol1"></div>
		</div>
	  </a>
	</li>
	<li class="nav-item col-sm-3 sinespa" role="presentation">
	  <a class="" id="pills-canal-tab" data-toggle="pill" href="#pills-canal" role="tab" aria-controls="pills-canal" aria-selected="false">
		<div class="box-listpy">
		  <img src="<?php $rssql->MoveNext();echo $img2 = $rssql->fields["img"]; ?>"  title="<?php echo $altttm2=$rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>"  class="img-fluid" />
		  <p class="col2"><?php echo $titulo2 = $rssql->fields["titulo"]; ?></p>
		  <span class="atlotext1"><?php echo $subtitulo2 = $rssql->fields["subtitulo"];$texto2 = $rssql->fields["texto1"];$texto2en = $rssql->fields["texto1en"];	?></span>
		  <div class="lnInt bcol2"></div>
		</div>
	  </a>
	</li>
	<li class="nav-item col-sm-3 sinespa" role="presentation">
	  <a class="" id="pills-apoy-tab" data-toggle="pill" href="#pills-apoy" role="tab" aria-controls="pills-apoy" aria-selected="false">
		<div class="box-listpy">
		  <img src="<?php $rssql->MoveNext();echo $img3 = $rssql->fields["img"]; ?>"  title="<?php echo $altttm3=$rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>"  class="img-fluid" />
		  <p class="col3"><?php echo $titulo3 = $rssql->fields["titulo"]; ?></p>
		  <span class="atlotext1"><?php echo $subtitulo3 = $rssql->fields["subtitulo"];$texto3 = $rssql->fields["texto1"];$texto3en = $rssql->fields["texto1en"];  ?></span>
		  <div class="lnInt bcol3"></div>
		</div>
	  </a>
	</li>
	<li class="nav-item col-sm-3 sinespa" role="presentation">
	  <a class="" id="pills-estab-tab" data-toggle="pill" href="#pills-estab" role="tab" aria-controls="pills-estab" aria-selected="false">
		<div class="box-listpy">
		  <img src="<?php $rssql->MoveNext();echo $img4 = $rssql->fields["img"]; ?>"  title="<?php echo $altttm3=$rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>"  class="img-fluid" />
		  <p class="col4"><?php echo $titulo4 = $rssql->fields["titulo"]; ?></p>
		  <span class="atlotext1"><?php echo $subtitulo4 = $rssql->fields["subtitulo"];$texto4 = $rssql->fields["texto1"];$texto4en = $rssql->fields["texto1en"];  ?> <br> &nbsp;</span>
		  <div class="lnInt bcol4"></div>
		</div>
	  </a>
	</li>
  </ul>
  <div class="tab-content contepill" id="pills-tabContent">
	<div class="tab-pane fade show active" id="pills-forma" role="tabpanel" aria-labelledby="pills-forma-tab">
	  <div class="container">
		<div class="row">
		  <div class="col-sm-6"><?php echo $texto1; ?></div>
		  <div class="col-sm-6"><?php echo $texto1en; ?></div>
		</div>
	  </div>
	</div>
	<div class="tab-pane fade" id="pills-canal" role="tabpanel" aria-labelledby="pills-canal-tab">
	  <div class="container">
		<div class="row">
		  <div class="col-sm-6"><?php echo $texto2; ?></div>
		  <div class="col-sm-6"><?php echo $texto2en; ?></div>
		</div>
	  </div>
	</div>
	<div class="tab-pane fade" id="pills-apoy" role="tabpanel" aria-labelledby="pills-apoy-tab">
	  <div class="container">
		<div class="row">
		  <div class="col-sm-6"><?php echo $texto3; ?></div>
		  <div class="col-sm-6"><?php echo $texto3en; ?></div>
		</div>
	  </div>
	</div>
	<div class="tab-pane fade" id="pills-estab" role="tabpanel" aria-labelledby="pills-estab-tab">
	  <div class="container">
		<div class="row">
		  <div class="col-sm-6"><?php echo $texto4; ?></div>
		  <div class="col-sm-6"><?php echo $texto4en; ?></div>
		</div>
	  </div>
	</div>
  </div>
</section>


<section class="mobil">
  <div class="b-height45"></div>
  <div class="sliderProyectos2">
	<div class="box-slider">
	  <div class="box-listpy">
		<img src="<?php echo $img1; ?>"  title="<?php echo $altttm1; ?>" alt="<?php echo $altttm1; ?>"  class="img-fluid" />
		<p class="col1"><?php echo $titulo1; ?></p>
		<span><?php echo $subtitulo1; ?></span>
	  </div>
	  <div class="borderpp bcol1"></div>
	  <br>
	  <div class="boxtext-slider"><?php echo $texto1; ?><?php echo $texto1en; ?></div>
	</div>
	<div class="box-slider">
	  <div class="box-listpy">
		<img src="<?php echo $img2; ?>" title="<?php echo $altttm2; ?>" alt="<?php echo $altttm2; ?>" class="img-fluid" />
		<p class="col2"><?php echo $titulo2; ?></p>
		<span><?php echo $subtitulo2; ?></span>
	  </div>
	  <div class="borderpp bcol2"></div>
	  <br>
	  <div class="boxtext-slider"><?php echo $texto2; ?><?php echo $texto2en; ?></div>
	</div>
	<div class="box-slider">
	  <div class="box-listpy">
		<img src="<?php echo $img3; ?>" title="<?php echo $altttm3; ?>" alt="<?php echo $altttm3; ?>" class="img-fluid" />
		<p class="col3"><?php echo $titulo3; ?></p>
		<span><?php echo $subtitulo3; ?><br> &nbsp;</span>
	  </div>
	  <div class="borderpp bcol3"></div>
	  <br>
	  <div class="boxtext-slider"><?php echo $texto3; ?><?php echo $texto3en; ?></div>
	</div>
	<div class="box-slider">
	  <div class="box-listpy">
		<img src="<?php echo $img4; ?>" title="<?php echo $altttm4; ?>" alt="<?php echo $altttm4; ?>" class="img-fluid" />
		<p class="col4"><?php echo $titulo4; ?></p>
		<span><?php echo $subtitulo4; ?> <br> &nbsp;</span>
	  </div>
	  <div class="borderpp bcol4"></div>
	  <br>
	  <div class="boxtext-slider"><?php echo $texto3; ?><?php echo $texto3en; ?></div>
	</div>
  </div>
</section>

<section>
  <div class="b-height30"></div>
  <div class="container-fluid sinespa backmentaint">
	<div class="b-height45"></div>
	<div class="container">
	  <div class="b-width80 box-center">
		<div class="row">
		  <div class="col-sm-6 sinespa mobil">
			<div class="box-center">
			  <div class="b-height60"></div>
			  <img src="<?php $rssql->MoveNext();echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid" />
			</div>
		  </div>
		  <div class="col-sm-6 sinespa intborder">
			<div class="subtInt">
			  <h2><?php echo $rssql->fields["titulo"]; ?></h2>
			  <h3><?php echo $rssql->fields["subtitulo"]; ?></h3>
			  <span class="lineInt backblanco"></span>
			</div>
			<div class="b-height15"></div>
			<ul class="nav proycidioma" id="pills-tab" role="tablist">
			  <li class="nav-item btn-circulo btn-circulo-idiomabn btn-circulo-idioma-blanco2" role="presentation">
				<button role="button" class="inglesEspanol active" id="pills-esp3-tab" data-toggle="pill" href="#pills-esp3" aria-controls="pills-esp3" aria-selected="true" data-targetidioma="esp">
				  <i class="icon i-esp"></i>
				</button>
			  </li>
			  <li class="btn-circulo btn-circulo-idiomabn btn-circulo-idioma-blanco2" role="presentation">
				<button role="button" class="inglesEspanol" id="pills-eng3-tab" data-toggle="pill" href="#pills-eng3" aria-controls="pills-eng3" aria-selected="false" data-targetidioma="eng">
				  <i class="icon i-eng"></i>
				</button>
			  </li>
			</ul>
			<div class="b-height10"></div>
			<div class="tab-content" id="pills-tabContent">
			  <div class="espacInt3"></div>
			  <div class="tab-pane fade show active" id="pills-esp3" role="tabpanel" aria-labelledby="pills-esp3-tab"><?php echo $rssql->fields["texto1"]; ?></div>
			  <div class="tab-pane fade" id="pills-eng3" role="tabpanel" aria-labelledby="pills-eng3-tab"><?php echo $rssql->fields["texto1en"]; ?></div>
			</div>
		  </div>
		   <div class="col-sm-6 sinespa pc">
			  <div class="box-center">
				<div class="b-height60"></div>
				<img src="assets/img/proyectos/imgpy04.png" class="img-fluid">
			  </div>
			</div>
		  </div>
		  <div class="b-height30"></div>
		  <div class="row">
			<div class="col-sm-5 sinespa">
			  <img src="<?php $rssql->MoveNext();echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid" />
			</div>
			<div class="col-sm-7 sinespa margentop">
			  <div class="row">
				<div class="col-sm-3 col-3">
				  <img src="assets/img/proyectos/iconpy10.png" class="img-fluid iconoimg">
				</div>
				<div class="col-sm-9 col-9">
				  <div class="subtitu2">
					<p><?php echo $rssql->fields["titulo"]; ?></p>
					<span> <?php echo $rssql->fields["subtitulo"]; ?></span>
				  </div>
				</div>
			  </div>
			  <div class="espacio-azul">
				<div class="b-height10"></div>
				<ul class="nav proycidioma" id="pills-tab" role="tablist">
				  <li class="nav-item btn-circulo btn-circulo-idiomabn btn-circulo-idioma-blanco2" role="presentation">
					<button role="button" class="inglesEspanol active" id="pills-esp4-tab" data-toggle="pill" href="#pills-esp4" aria-controls="pills-esp4" aria-selected="true" data-targetidioma="esp">
					  <i class="icon i-esp"></i>
					</button>
				  </li>
				  <li class="btn-circulo btn-circulo-idiomabn btn-circulo-idioma-blanco2" role="presentation">
					<button role="button" class="inglesEspanol" id="pills-eng4-tab" data-toggle="pill" href="#pills-eng4" aria-controls="pills-eng4" aria-selected="false" data-targetidioma="eng">
					  <i class="icon i-eng"></i>
					</button>
				  </li>
				</ul>
				<div class="b-height10"></div>
				<div class="tab-content" id="pills-tabContent" style="border: 0;">
				  <div class="espacInt3"></div>
				  <div class="tab-pane fade show active" id="pills-esp4" role="tabpanel" aria-labelledby="pills-esp4-tab"><?php echo $rssql->fields["texto1"]; ?></div>
				  <div class="tab-pane fade" id="pills-eng4" role="tabpanel" aria-labelledby="pills-eng4-tab"><?php echo $rssql->fields["texto1en"]; ?></div>
				</div>
				<div class="b-height15"></div>
			  </div>
			</div>
		  </div>
</section>


<?php $asModAccion = "proyecto?reporte=1"; include __DIR__ . "/inc/modulos/proyectos-estadisticas.php"; ?>


<a id="Seguimiento"></a>
<section class="titulos">
  <a id="programas"></a>
  <div class="b-height60"></div>
  <div class="container">
	<div class="b-width80 box-center">
	  <div class="intitulo middle">
		<img src="assets/img/proyectos/iconpy01.png" class="img-fluid">
		<h2 class="intMenta"><?php $rssql->MoveNext();echo $rssql->fields["titulo"]; ?></h2>
	  </div>
	</div><!-- 80% =======-->
  </div><!-- fin container =======-->
  <div class="b-height30"></div>
</section>


<section>
  <div class="b-height15"></div>
  <div class="container-fluid sinespa">
	<div class="row sinespa">
	  <div class="col-12 mobil sinespa">
		<img src="<?php echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid d-block w-100">
	  </div>
	  <div class="col-sm-5 sinespa box-yellow">
		<div class="b-width60 frit">
		  <div class="b-height45"></div>
		  <?php echo $rssql->fields["texto1"]; ?>
		  <div class="b-height45"></div>
		</div>
	  </div>
	  <div class="col-sm-1 sinespa box-yellow"></div>
	  <div class="col-sm-6 sinespa backproy"> </div>
	</div>
  </div>
  <div class="b-height15"></div>
</section>


<?php include __DIR__ . "/inc/modulos/proyectos-informes.php"; ?>
<div class="b-height15"></div>


<?php while (!$rssqlnuevo->EOF){ ?>
  <div class="b-height30"></div>
  <section class="cont-int">
	<div class="container">
	  <div class="b-width80 box-center">
		<div class="row">
		  <div class="col-sm-12">
			<div class="subtInt">
			  <h2><?php echo $rssqlnuevo->fields["titulo"];  ?></h2>
			  <h3><?php echo $rssqlnuevo->fields["subtitulo"];  ?></h3>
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
		<?php if($rssqlnuevo->fields["img"] != ""){ ?><img src="<?php echo $rssqlnuevo->fields["img"]; ?>" title="<?php echo $rssqlnuevo->fields["alt1"]; ?>" alt="<?php echo $rssqlnuevo->fields["alt1"]; ?>" class="img-fluid"> <?php } ?>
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
<div class="b-height30"></div>
<div class="b-height30"></div>
<section>
  <div class="container-fluid sinespa" >
	<div class="b-height15"></div>
	<div class="imgfoot">
	  <div class="container">
		<div class="anc85">
		  <div class="box-texto-foot">
			<div class="texto-t">
			  <span><?php $rssql->MoveNext();
					echo $rssql->fields["titulo"]; ?></span>
			  <p><?php echo $rssql->fields["subtitulo"]; ?></p>
			</div>
			<!-- <a href="#" class="boton2"> <img src="assets/img/Grupo 4616.png"></a>-->
		  </div>
		</div>
	  </div>
	  <?php $banners->MoveNext();
	  if($banners->fields["estado"] == 1){ ?>
		<a target="_blank" href="<?php echo $banners->fields["vinculo"]; ?>"> <img src="<?php
																						echo $banners->fields["img"]; ?>"  title="<?php echo $banners->fields["alt1"]; ?>" alt="<?php echo $banners->fields["alt1"]; ?>" class="back-imgboot"></a>
	  <?php } ?>
	</div>
  </div>
</section>