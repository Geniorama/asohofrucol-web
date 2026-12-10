<?php
$banners = $db->Execute("SELECT * FROM bannersHome WHERE seccion=11");
$rssql = $db->Execute("SELECT * FROM contenidos WHERE seccion=11");
$archivosgenerales = $db->Execute("SELECT * FROM archivosGenerales WHERE seccion=11");
$configuraciones = $db->Execute("SELECT * FROM configuraciones WHERE id=14");
$rssqlnuevo = $db->Execute("SELECT * FROM contenidos WHERE seccion=11 AND estado=1 AND nuevocontenido=1");
?>
<!-- fnfh -->
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-8JE9E6WFTB"></script>
<script>
  window.dataLayer = window.dataLayer || [];

  function gtag() {
    dataLayer.push(arguments);
  }
  gtag('js', new Date());

  gtag('config', 'G-8JE9E6WFTB');
</script>
<section class="bloq-sup">
  <div class="b-height30"></div>
  <div class="box-titulo">
    <div class="container">
      <div class="b-width85 box-center">
        <div class="row ttGrand">
          <div class="col-sm-7">
            <div class="row">
              <div class="col-4 col-md-4 align-self-center rectborder">
                <img src="<?php echo $rssql->fields["img"]; ?>" class="img-fluid">
              </div>
              <div class="col-8 col-md-8 align-self-center">
                <h2 class="txt-azul"><?php echo $rssql->fields["titulo"]; ?></h2>
              </div>
            </div>
          </div>
          <div class="col-sm-5 align-self-center">
            <p><?php echo $rssql->fields["subtitulo"]; ?></p>
          </div>
        </div>
      </div><!-- 85% =======-->
    </div><!-- fin container =======-->
  </div>
  <div class="b-height30"></div>

  <?php if ($banners->fields["estado"] == 1) { ?>
    <a href="<?php echo $banners->fields["vinculo"]; ?>"><img src="<?php echo $banners->fields["img"]; ?>" class="d-none d-md-block w-100"></a>
    <a href="<?php echo $banners->fields["vinculo"]; ?>"><img src="<?php echo $banners->fields["img"]; ?>" class="d-md-none w-100"></a>
  <?php } ?>
</section>
<!-- menu -->
<section class="menuInt">
  <div class="container-fluid p-0">
    <div class="row m-0">
      <div class="col-6 p-0">
        <a class="submenuint azul item1" href="#contables">Contables</a>
      </div>
      <div class="col-6 p-0">
        <a class="submenuint azul item2" href="#balance">Balances</a>
      </div>
    </div>
  </div><!-- fin container =======-->
</section>
<!-- formulario -->
<section class="titulos">
  <a id="contables"></a>
  <div class="b-height60"></div>
  <div class="container">
    <div class="b-width80 box-center">
      <div class="row align-items-center">
        <div class="col-sm-6">
          <div class="intitulo middle">
            <img src="assets/img/contabilidad/titulo01.png" class="img-fluid">
            <div class="texto pt-mb-4">
              <h2 class="txt-azul pt-cont"><?php $rssql->MoveNext();
                                            echo $rssql->fields["titulo"]; ?></h2>
            </div>
          </div>
          <div class="c-texto-secund">
            <p class="textparrafo pl-2 mt-3">
              <?php
              echo $rssql->fields["subtitulo"]; ?>
            </p>
            <div class="d-flex flex-column align-items-center w-170 mt-3">
              <h4 class="txt-azul"><strong>Más información</strong></h4>
              <!-- -->
              <div class="btn-arrow btn-arrow-right btn-arrow-azulcielo">
				<a href="http://sigeca.asohofrucol.com.co:9020/Certificados/GenerarCertificados.aspx">			  
                <!--<a target="_blank" href="<?php echo $configuraciones->fields["vinculo"]; ?>">--><!--no permite editar vinculo desde el administrador-->
                  <i class="icon i-arrow-large-right"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="col-sm-6 mt-4 mt-md-0">
          <img src="<?php
                    echo $rssql->fields["img"]; ?>" class="img-fluid">
        </div>
      </div>
    </div><!-- 80% =======-->
  </div><!-- fin container =======-->
  <div class="b-height60"></div>
</section>
<!-- certificados -->
<section>
  <a id="balance"></a>
  <div class="container">
    <div class="b-width80 box-center">
      <div class="row align-items-center">
        <div class="col-sm-6">
          <div class="intitulo middle">
            <img src="assets/img/contabilidad/titulo02.png" class="img-fluid">
            <div class="texto pt-mb-4">
              <h2 class="txt-azul pt-cont"><?php $rssql->MoveNext();
                                            echo $rssql->fields["titulo"]; ?></h2>
            </div>
          </div>
        </div>
        <div class="col-sm-6">
          <div class="b-height10"></div>
          <p class="textparrafo">
            <?php echo $rssql->fields["texto1"]; ?>
          </p>
        </div>
      </div>
      <!-- -->
      <div class="row mt-5">
        <!--<div class="col-sm-6 b-height60">-->
          <div class="text-center">
            <img src="<?php
                      echo $archivosgenerales->fields["img"]; ?>" alt="icon-fn">
          </div>
          <div class="prebox">
            <h4 class="txt-negro"><strong><?php echo $archivosgenerales->fields["nombre"]; ?></strong></h4>
            <!-- -->
            <div class="c-btnagrandar d-flex align-items-center justify-content-center">
              <p class="txt-azulcielo">Aquí</p>
              <div class="btn-circulo btn-circulo-azulcielo">
                <a target="_blank" href="<?php echo $archivosgenerales->fields["archivo"]; ?>">
                  <i class="icon i-arrow-short-down"></i>
                </a>
              </div>
            </div>
          <!--</div>-->
        </div>
        <!--<div class="col-sm-6 b-height60">
          <div class="text-center">
            <img src="<?php $archivosgenerales->MoveNext();
                      echo $archivosgenerales->fields["img"]; ?>" alt="icon-af">
          </div>
          <div class="prebox">
            <h4 class="txt-negro"><strong><?php echo $archivosgenerales->fields["nombre"]; ?></strong></h4>
            <!-- 
            <div class="c-btnagrandar d-flex align-items-center justify-content-center">
              <p class="txt-azulcielo">Aquí</p>
              <div class="btn-circulo btn-circulo-azulcielo">
                <a target="_blank" href="<?php
                                          echo $archivosgenerales->fields["archivo"]; ?>">
                  <i class="icon i-arrow-short-down"></i>
                </a>
              </div>
            </div>
          </div>-->
        </div>
      </div>
    </div>
    <div class="b-height30"></div>
    <!-- contacto -->
    <div class="c-box-double c-box-double-azul">
      <div class="row">
        <div class="col-12 col-md-6 sinespa">
          <div class="imagen">
            <img src="assets/img/contabilidad/contacto.jpg" class="img-fluid">
          </div>
        </div>
        <div class="col-12 col-md-6">
          <div class="texto d-flex flex-column justify-content-center align-items-center h-100">
            <h3 class="txt-blanco mb-4 mb-md-0"><strong>Si tiene alguna duda por favor</strong></h3>
            <div class="btn-rectangulo btn-rectangulo-invertido-azul2">
              <a href="contacto">
                <span>Contáctenos</span>
                <i class="icon i-arrow-large-right"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="b-height30"></div>
  </div><!-- 80% =======-->
  </div><!-- fin container =======-->
  <div class="b-height60"></div>
</section>


<?php while (!$rssqlnuevo->EOF) { ?>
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
  <section>
    <div class="container">
      <div class="b-width80 box-center">
        <?php if ($rssqlnuevo->fields["img"] != "") { ?><img src="<?php echo $rssqlnuevo->fields["img"]; ?>" class="img-fluid"> <?php } ?>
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
          <div class="box-texto-foot">
            <div class="texto-t">
              <span class="b-width40"><?php $rssql->MoveNext();
                                      echo $rssql->fields["titulo"]; ?></span>
              <p class="b-width60"><?php echo $rssql->fields["subtitulo"]; ?></p>
            </div>
            <a href="<?php echo $vinculolafiliece; ?>" class="boton2"> <img src="assets/img/Grupo 4616.png"></a>
          </div>
        </div>
      </div>
      <?php $banners->MoveNext();
      if ($banners->fields["estado"] == 1) { ?>
        <a target="_blank" href="<?php echo $banners->fields["vinculo"];  ?>"><img src="<?php
                                                                                        echo $banners->fields["img"]; ?>" class="back-imgboot"></a>
      <?php } ?>
    </div>
  </div>
</section>  
<div class="clearfix"></div>