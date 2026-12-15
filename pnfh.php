<?php include_once(__DIR__ . '/inc/as-plantilla-switch.php');
if (as_pp_reemplazo('pnfh')) { $_GET['p'] = 'pnfh'; include(__DIR__ . '/proyecto-pagina.php'); return; } ?>
<!-- Ajustes medianos 2026 (R07/R10): Chart.js 4 aislado como window.Chart4; window.Chart sigue siendo la v1 del sitio -->
<script>window.__asChart1 = window.Chart;</script>
<script src="assets/js/chart4/chart.umd.min.js"></script>
<script>window.Chart4 = window.Chart; window.Chart = window.__asChart1;</script>
<script src="assets/js/ajustes-graficas.js?v=3"></script>
<?php
$banners = $db->Execute("SELECT * FROM bannersHome WHERE seccion=4");
$rssql = $db->Execute("SELECT * FROM contenidos WHERE seccion=4");
$rssqlnuevo = $db->Execute("SELECT * FROM contenidos WHERE seccion=4 AND estado=1 AND nuevocontenido=1");

?>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-8JE9E6WFTB"></script>
<script>
	window.dataLayer = window.dataLayer || [];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','G-8JE9E6WFTB');
</script>
<meta name="description" content="El Plan Nacional de Fomento Hortifrutícola contribuye a mejorar las condiciones productivas, organizacionales y comerciales de los productores hortifrutícolas, y facilita su acceso a una asistencia técnica integral.">
<meta name="keywords" content="Mapa ECAS y asistencia técnica,Mapa BPA,Componente Técnico,Caracterización de productores,Directorio de Oficinas,Líneas Productivas">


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
                <h2 class="verde2pnfh"><?php echo $rssql->fields["titulo"]; ?></h2>
              </div>
            </div>
			<div id="gif-container" style="display:none"><img src="PNFH.gif" alt="PNFH" /></div>
          </div>
          <div class="col-sm-6 align-self-center">
            <p><?php echo  $rssql->fields["subtitulo"]; ?> </p>
          </div>
        </div>
      </div><!-- 85% =======-->
    </div><!-- fin container =======-->
  </div>
  <div class="b-height30"></div>
  <?php if($banners->fields["estado"] == 1){ ?>
    <a target="_blank" href="<?php echo $banners->fields["vinculo"]; ?>"><img src="<?php echo $banners->fields["img"]; ?>" title="<?php echo $banners->fields["alt1"]; ?>" alt="<?php echo $banners->fields["alt1"]; ?>"  class="d-block w-100 bpnfh"></a>
  <?php } ?>
</section>

<section class="menuInt">
  <div class="container-fluid sinespa">
    <div class="row" style="--bs-gutter-x: 0rem !important;">
      <div class="col-6 col-sm sinespa"><a class="submenuint menuverd2 activeMenuverd2" href="#Mapas_Ecas">Mapas Ecas y<br>asistencia técnica</a></div>
      <div class="col-6 col-sm sinespa"><a class="submenuint menuverd2 item2" href="#Mapas_Ecas">Mapa BPA</a></div>
      <div class="col-6 col-sm sinespa"><a class="submenuint menuverd2 item3" href="#Mapas_Ecas">Mapa componente técnico</a></div>
      <div class="col-6 col-sm sinespa"><a class="submenuint menuverd2 item4" href="#caracterizacion">Caracterización productores</a></div>
      <div class="col-6 col-sm sinespa"><a class="submenuint menuverd2 item5" href="#directorio">Directorio Oficinas</a></div>
      <div class="col-6 col-sm sinespa"><a class="submenuint menuverd2 item6" href="#lineas_p">Líneas Productivas</a></div>
    </div>
  </div><!-- fin container =======-->
</section>

<a id="Mapas_Ecas"></a>
<div class="b-height45"></div>

<section>
  <div class="container-fluid">
    <!--<div class="anchogrande"> -->
	<div>
      <div class="row">
        <div class="col-sm-4">
          <div class="prebox">
            <div class="b-height15 mobil"></div>
            <div class="box-circulo">
              <img src="<?php $rssql->MoveNext();echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid">
            </div>
            <p class="text-cirpnfh colpnfh1"><?php echo $rssql->fields["titulo"]; ?></p>
            <div class="btn-arrow btn-arrow-right btn-arrow-cian2">
              <a href="/visores/ecas/index.html" target="_blank"><i class="icon i-arrow-large-right"></i></a>
            </div>
          </div>
          <div class="b-height15"></div>
          <?php echo $rssql->fields["texto1"]; ?>
        </div>
        <div class="col-sm-4">
          <div class="prebox">
            <div class="b-height15 mobil"></div>
            <div class="box-circulo">
              <img src="<?php $rssql->MoveNext();echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid">
            </div>
            <p class="text-cirpnfh colpnfh2"><?php echo $rssql->fields["titulo"]; ?></p>
            <div class="btn-arrow btn-arrow-right btn-arrow-limon">
              <a href="/visores/bpa/index.html" target="_blank"><i class="icon i-arrow-large-right"></i></a>
            </div>
          </div>
          <div class="b-height15"></div>
          <?php echo $rssql->fields["texto1"]; ?>
        </div>
        <div class="col-sm-4">
          <div class="prebox">
            <div class="b-height15 mobil"></div>
            <div class="box-circulo">
              <img src="<?php $rssql->MoveNext();echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid">
            </div>
            <p class="text-cirpnfh colpnfh3"><?php echo $rssql->fields["titulo"]; ?></p>
            <div class="btn-arrow btn-arrow-right btn-arrow-azulsuave">
              <a href="/visores/ct/index.html" target="_blank"><i class="icon i-arrow-large-right"></i></a>
            </div>
          </div>
          <div class="b-height15"></div>
          <?php echo $rssql->fields["texto1"]; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="b-height60"></div>

<section>
  <div class="container">
    <div class="b-width80 box-center">
      <a id="caracterizacion"></a>
      <div class="row align-items-center">
        <div class="col-sm-6">
          <div class="intitulo middle">
            <img src="assets/img/pnfh/cppnfh.png" class="img-fluid">
            <h2 class="verde2pnfh b-width75"><?php $rssql->MoveNext();echo $rssql->fields["titulo"]; ?></h2>
          </div>
        </div>
        <div class="col-sm-6">
          <img src="<?php echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid">
        </div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . "/inc/modulos/pnfh-caracterizacion.php"; ?>

<section>
  <div class="container">
    <div class="b-width80 box-center">
      <a id="directorio"></a>
      <div class="row align-items-center">
        <div class="col-sm-6">
          <div class="intitulo middle">
            <img src="assets/img/pnfh/dopnfh.png" class="img-fluid">
            <h2 class="verde2pnfh b-width75"><?php $rssql->MoveNext();echo $rssql->fields["titulo"]; ?></h2>
          </div>
        </div>
        <div class="col-sm-6">
          <img src="<?php echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid">
        </div>
      </div>
    </div>
  </div>
</section>

<div class="b-height45"></div>

<?php include __DIR__ . "/inc/modulos/pnfh-directorio.php"; ?>

<a id="lineas_p"></a>
<div class="b-height45"></div>

<section class="cont-int">
  <div class="container">
    <div class="b-width80 box-center">
      <div class="row">
        <div class="col-sm-7">
          <div class="intitulo middle">
            <img src="assets/img/pnfh/lppnfh.png" class="img-fluid">
            <h2 class="verde2pnfh"><?php $rssql->MoveNext();echo $rssql->fields["titulo"]; ?></h2>
          </div>
        </div>
        <div class="col-sm-5 sinmgMobil">
          <div class="imgprograma-comercio" style="position: relative;">
            <img src="assets/img/pnfh/backpnfh.png" class="img1pypmfh">
            <div class="b-width90 float-right">
              <img src="<?php echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid imgfull pc">
            </div>
          </div>
        </div>
      </div>
    </div><!-- 80% =======-->
  </div><!-- fin container =======-->
  <div class="b-height15 mobil"></div>
  <img src="<?php echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid imgfull mobil">
</section>


<?php include __DIR__ . "/inc/modulos/pnfh-lineas.php"; ?>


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
        <?php if($rssqlnuevo->fields["img"] != ""){ ?><img src="<?php echo $rssqlnuevo->fields["img"]; ?>" title="<?php echo $rssqlnuevo->fields["alt1"]; ?>" alt="<?php echo $rssqlnuevo->fields["alt1"]; ?>"  class="img-fluid"> <?php } ?>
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
  <div class="container-fluid sinespa">
    <div class="b-height15"></div>
    <div class="imgfoot">
      <div class="container">
        <div class="anc85">
          <div class="box-texto-foot">
            <div class="texto-t">
              <span class="b-width40"><?php $rssql->MoveNext();echo $rssql->fields["titulo"]; ?></span>
              <p class="b-width60"><?php echo $rssql->fields["subtitulo"]; ?></p>
            </div>
            <a href="<?php echo $vinculolafiliece; ?>" class="boton2"> <img src="assets/img/Grupo 4616.png"></a>
          </div>
        </div>
      </div>
      <?php $banners->MoveNext();
      if($banners->fields["estado"] == 1){ ?>
        <a target="_blank" href="<?php echo $banners->fields["vinculo"];  ?>"><img src="<?php echo $banners->fields["img"]; ?>" title="<?php echo $banners->fields["alt1"]; ?>" alt="<?php echo $banners->fields["alt1"]; ?>"  class="back-imgboot"></a>
      <?php } ?>
    </div>
  </div>
</section>

<div class="clearfix"></div>