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
  <?php

  $banners = $db->Execute("SELECT * FROM bannersHome WHERE seccion=2");
  $rssql = $db->Execute("SELECT * FROM contenidos WHERE seccion=2");
  $certificaciones = $db->Execute("SELECT * FROM certificaciones WHERE certificaciones.titulo!='IQNET' AND estado=1 ORDER BY orden");
  $juntadirectiva_asphpfrucol = $db->Execute("SELECT * FROM juntadirectivanacionals WHERE miembro=1 AND seccion=2 AND estado=1 ORDER BY orden");
  $juntadirectiva_fnfh = $db->Execute("SELECT * FROM juntadirectivanacionals WHERE miembro=2 AND seccion=2 AND estado=1 ORDER BY orden");
  $archivosgenerales = $db->Execute("SELECT * FROM archivosGenerales WHERE seccion=2");
  $departamentos = $db->Execute("SELECT * FROM departamentos WHERE id IN (SELECT DISTINCT departamento_id FROM comitesDepartamentales WHERE estado=1)");
  $rssqlnuevo = $db->Execute("SELECT * FROM contenidos WHERE seccion=2 AND estado=1 AND nuevocontenido=1");
  $rssqlnuevo1 = $db->Execute("SELECT * FROM contenidos WHERE seccion=2 AND estado=1 AND nuevocontenido=1");
  ?>
  <meta name="description" content="Somos una organización gremial y agroempresarial que representa los intereses de los productores hortifrutícolas colombianos.">
  <meta name="keywords" content="Quiénes Somos,Nuestra Organización,Misión,Visión,Objetivos
Estratégicos,Política Organizacional,Nuestras Certificaciones,Alcance,Junta Directiva Nacional,Presidente,Himno de
Asohofrucol,Afiliaciones,Comités
Departamentales">
  <section class="bloq-sup">
    <div class="b-height30"></div>
    <div class="box-titulo">
      <div class="container">
        <div class="b-width85 box-center">
          <div class="row ttGrand">
            <div class="col-sm-6">
              <div class="row">
                <div class="col-4 col-md-4 align-self-center rectborder">
                  <img src="assets/img/quieneSomos/qs1.png" class="img-fluid">
                </div>
                <div class="col-8 col-md-8 align-self-center">
                  <h2 class="intVerde1">Quiénes <br> Somos</h2>
                </div>

              </div>
              <div id="gif-container" style="display:none">
                <img src="Quienes-Somos.gif" alt="GIF">
              </div>
            </div>


            <div class="col-sm-6 align-self-center">
              <p><?php echo $rssql->fields["subtitulo"];  ?></p>
            </div>
          </div>
        </div><!-- 85% =======-->
      </div><!-- fin container =======-->
    </div>
    <div class="b-height30"></div>
    <?php if ($banners->fields["estado"] == 1) { ?>
      <a target="_blank" href="<?php echo $banners->fields["vinculo"];  ?>"> <img src="<?php echo $banners->fields["img"]; ?>" alt="<?php echo $banners->fields["alt1"];  ?>" title="<?php echo $banners->fields["alt1"];  ?>" class="d-block w-100 siderqs"></a>
    <?php } ?>
  </section>

  <section class="menuInt">
    <div class="container-fluid sinespa">
      <div class="row" style="--bs-gutter-x: 0rem !important;">
        <div class="col-6 col-sm sinespa">
          <a class="itemV1 submenuint menuVerd activeMenuVerd" href="#organizacion">
            Nuestra Organización
          </a>
        </div>
        <div class="col-6 col-sm sinespa">
          <a class="itemV2 submenuint menuVerd" href="#mision">
            Misión
          </a>
        </div>
        <div class="col-6 col-sm sinespa">
          <a class="itemV3 submenuint menuVerd" href="#vision">
            Visión
          </a>
        </div>
        <div class="col-6 col-sm sinespa">
          <a class="itemV4 submenuint menuVerd" href="#objetivos">
            Objetivos
          </a>
        </div>
        <div class="col-6 col-sm sinespa">
          <a class="itemV5 submenuint menuVerd " href="#politica">
            Política Organizacional
          </a>
        </div>
        <div class="col-6 col-sm sinespa">
          <a class="itemV6 submenuint menuVerd" href="#alcance">
            Alcance
          </a>
        </div>
      </div>
      <div class="row" style="--bs-gutter-x: 0rem !important;">
        <div class="col-6 col-sm sinespa">
          <a class="itemV7 submenuint menuVerd" href="#valores">
            Valores
          </a>
        </div>
        <div class="col-6 col-sm sinespa">
          <a class="itemV8 submenuint menuVerd" href="#videoE">
            Video de la Entidad
          </a>
        </div>
        <div class="col-6 col-sm sinespa">
          <a class="itemV9 submenuint menuVerd" href="#junta">
            Junta Directiva Nacional
          </a>
        </div>
        <div class="col-6 col-sm sinespa">
          <a class="itemV10 submenuint menuVerd" href="#presidente">
            Presidente
          </a>
        </div>
        <div class="col-6 col-sm sinespa">
          <a class="itemV11 submenuint menuVerd" href="#himno">
            Himno de Asohofrucol
          </a>
        </div>
        <div class="col-6 col-sm sinespa">
          <a class="itemV12 submenuint menuVerd" href="#certifica">
            Certificaciones
          </a>
        </div>
      </div>
      <div class="row" style="--bs-gutter-x: 0rem !important;">
        <div class="col-6 col-sm sinespa">
          <a class="itemV13 submenuint menuVerd" href="#afiliaciones">
            Afiliaciones
          </a>
        </div>
        <div class="col-6 col-sm sinespa">
          <a class="itemV14 submenuint menuVerd" href="#comite">
            Comités Departamentales
          </a>
        </div>
        <div class="col-6 col-sm sinespa">
          <a class="itemV15 submenuint menuVerd" href="#estatutos">
            Estatutos
          </a>
        </div>
        <div class="col-6 col-sm sinespa">
          <a class="itemV16 submenuint menuVerd" href="#normatividad">
            Normatividad
          </a>
        </div>
        <div class="col-12 col-sm sinespa">
          <a class="itemV17 submenuint menuVerd" href="#organigrama">
            Organigrama
          </a>
        </div>
        <div class="col-6 col-sm sinespa pc">
          <a class="submenuint menuVerd" href="#Seguimiento">
            &nbsp;
          </a>
        </div>
      </div>

      <div class="row">
        <?php while (!$rssqlnuevo1->EOF) { ?>
          <div class="col-6 col-sm sinespa">
            <a class="itemV13 submenuint menuVerd" href="#n<?php echo $rssqlnuevo1->fields["id"]; ?>">
              <?php echo $rssqlnuevo1->fields["titulo"]; ?>
            </a>
          </div>
        <?php $rssqlnuevo1->MoveNext();
        }  ?>
      </div>
    </div><!-- fin container =======-->
  </section>
  <br>
  <section class="titulos">
    <div class="b-height30"></div>
    <div class="container">
      <a id="organizacion"></a>
      <div class="b-width80 box-center">
        <div class="intitulo middle">
          <img src="assets/img/quieneSomos/tituInt01.png" class="img-fluid">
          <h2 class="intVerde1">Nuestra Organización</h2>
        </div>
      </div><!-- 80% =======-->
    </div><!-- fin container =======-->
  </section>
  <div class="b-height30"></div>

  <section class="cont-int">
    <div class="container">
      <div class="b-width80 box-center">
        <div class="row">
          <div class="col-sm-6">
            <div class="subtInt">
              <h2><?php $rssql->MoveNext();
                  echo $rssql->fields["titulo"]; ?></h2>
              <h3><?php echo $rssql->fields["subtitulo"]; ?></h3>
              <span class="lineInt BackintVerde1"></span>
            </div>
            <!-- contenido ingles / español ===-->
            <div class="b-height15"></div>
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
            <div class="b-height10"></div>
            <div class="tab-content" id="pills-tabContent" style="border: 0;">
              <div class="tab-pane fade show active" id="pills-qsesp" role="tabpanel" aria-labelledby="pills-qsesp-tab">
                <p class="textparrafo b-width80">
                  <?php echo $rssql->fields["texto1"]; ?>
                </p>
              </div>
              <div class="tab-pane fade" id="pills-qseng" role="tabpanel" aria-labelledby="pills-qseng-tab">
                <p class="textparrafo b-width80 tazul">
                  <?php echo $rssql->fields["texto1en"]; ?>
              </div>
            </div>
          </div>
          <div class="col-sm-6 sinmgMobil">
            <div class="imgprograma-comercio" style="position: relative;">
              <div class="b-width90 box-center">
                <div class="b-height60"></div>

                <?php $banners->MoveNext();
                if ($banners->fields["estado"] == 1) { ?>
                  <a href="<?php echo $banners->fields["vinculo"]; ?>"> <img src="<?php
                                                                                  echo $banners->fields["img"]; ?>" alt="<?php echo $banners->fields["alt1"];  ?>" title="<?php echo $banners->fields["alt1"];  ?>" class="img-fluid imgfull"></a>
                <?php  } ?>
                <div class="b-height60"></div>
                <div class="textparrafo hide-me">
                  <div class="box-center icont-tt" style="text-align: center;">
                    <div class="subtqs">
                      ASOHOFRUCOL
                    </div>
                    <img src="<?php $rssql->MoveNext();
                              echo $rssql->fields["img"]; ?>" alt="<?php echo $rssql->fields["alt1"];  ?>" title="<?php echo $rssql->fields["alt1"];  ?>" class="img-fluid">
                    <?php
                    echo $rssql->fields["texto1"];
                    ?>
                  </div>
                  <div class="b-height30"></div>
                  <div class="box-center icont-tt" style="text-align: center;">
                    <img src="<?php $rssql->MoveNext();
                              echo $rssql->fields["img"]; ?>" alt="<?php echo $rssql->fields["alt1"];  ?>" title="<?php echo $rssql->fields["alt1"];  ?>" class="img-fluid">
                    <?php
                    echo $rssql->fields["texto1"];
                    ?>
                  </div>
                  <div class="b-height60"></div>
                  <div class="box-center icont-tt" style="text-align: center;">
                    <div class="subtqs">
                      Portafolio de productos
                    </div>
                  </div>
                  <div class="box-center icont-tt" style="text-align: center;">
                    <img src="<?php $rssql->MoveNext();
                              echo $rssql->fields["img"]; ?>" alt="<?php echo $rssql->fields["alt1"];  ?>" title="<?php echo $rssql->fields["alt1"];  ?>" class="img-fluid">
                    <?php
                    echo $rssql->fields["texto1"];
                    ?>
                  </div>
                  <div class="b-height30"></div>
                  <div class="box-center icont-tt" style="text-align: center;">
                    <img src="<?php $rssql->MoveNext();
                              echo $rssql->fields["img"]; ?>" alt="<?php echo $rssql->fields["alt1"];  ?>" title="<?php echo $rssql->fields["alt1"];  ?>" class="img-fluid">
                    <?php
                    echo $rssql->fields["texto1"];
                    ?>
                  </div>
                  <div class="b-height30"></div>
                  <div class="box-center icont-tt" style="text-align: center;">
                    <img src="<?php $rssql->MoveNext();
                              echo $rssql->fields["img"]; ?>" alt="<?php echo $rssql->fields["alt1"];  ?>" title="<?php echo $rssql->fields["alt1"];  ?>" class="img-fluid">
                    <?php
                    echo $rssql->fields["texto1"];
                    ?>
                  </div>

                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="d-flex justify-content-around">
          <!-- boton ver completo verde -->
          <div class="c-btnagrandar d-flex align-items-center">
            <p class="txt-verde">Ver</p>
            <div class="btn-circulo btn-circulo-masmenos btn-circulo-verde">
              <button id="displayNone" class="verMasMenos" role="button"></button>
            </div>
          </div>
        </div>
      </div><!-- 80% =======-->
    </div><!-- fin container =======-->
  </section>

  <div class="b-height30"></div>

  <section>
    <div class="container">
      <div class="b-width80 box-center">
        <?php $banners->MoveNext();
        if ($banners->fields["estado"] == 1) { ?>
          <a target="_blank" href="<?php echo $banners->fields["vinculo"]; ?>"> <img src="<?php
                                                                                          echo $banners->fields["img"]; ?>" alt="<?php echo $banners->fields["alt1"];  ?>" title="<?php echo $banners->fields["alt1"];  ?>" class="img-fluid"></a>

        <?php } ?>
        <div class="row">
          <div class="col-sm-6">
            <a id="mision"></a>
            <div class="b-height45"></div>
            <div class="intitulo middle">
              <img src=" <?php $rssql->MoveNext();
                          echo $rssql->fields["img"]; ?>" alt="<?php echo $rssql->fields["alt1"];  ?>" title="<?php echo $rssql->fields["alt1"];  ?>" class="img-fluid">
              <h2 class="intVerde1"><?php echo $rssql->fields["titulo"]; ?></h2>
            </div>
            <div class="b-height15"></div>
            <ul class="nav proycidioma" id="pills-tab" role="tablist">
              <li class="nav-item btn-circulo btn-circulo-idioma btn-circulo-idioma-verde" role="presentation">
                <button role="button" class="inglesEspanol active" id="pills-qsesp-tab" data-toggle="pill" href="#pills-qsesp2" role="tab" aria-controls="pills-qsesp" aria-selected="true" data-targetidioma="esp">
                  <i class="icon i-esp"></i>
                </button>
              </li>
              <li class="btn-circulo btn-circulo-idioma btn-circulo-idioma-verde" role="presentation">
                <button role="button" class="inglesEspanol" id="pills-qseng-tab" data-toggle="pill" href="#pills-qseng2" role="tab" aria-controls="pills-qseng" aria-selected="false" data-targetidioma="eng">
                  <i class="icon i-eng"></i>
                </button>
              </li>
            </ul>
            <div class="b-height10"></div>
            <div class="tab-content" id="pills-tabContent" style="border: 0;">
              <div class="tab-pane fade show active" id="pills-qsesp2" role="tabpanel" aria-labelledby="pills-qsesp2-tab">
                <p class="textparrafo b-width80">
                  <?php echo $rssql->fields["texto1"]; ?> </p>
              </div>
              <div class="tab-pane fade" id="pills-qseng2" role="tabpanel" aria-labelledby="pills-qseng2-tab">
                <p class="textparrafo b-width80 tazul">
                  <?php echo $rssql->fields["texto1en"]; ?> </p>
              </div>
            </div>
            <div class="b-height30"></div>
          </div>
          <div class="col-sm-6">
            <a id="vision"></a>
            <div class="b-height45"></div>
            <div class="intitulo middle">
              <img src=" <?php $rssql->MoveNext();
                          echo $rssql->fields["img"]; ?> " alt="<?php echo $rssql->fields["alt1"];  ?>" title="<?php echo $rssql->fields["alt1"];  ?>" class="img-fluid">
              <h2 class="intVerde1"> <?php echo $rssql->fields["titulo"]; ?> </h2>
            </div>
            <div class="b-height15"></div>
            <ul class="nav proycidioma" id="pills-tab" role="tablist">
              <li class="nav-item btn-circulo btn-circulo-idioma btn-circulo-idioma-verde" role="presentation">
                <button role="button" class="inglesEspanol active" id="pills-qsesp-tab" data-toggle="pill" href="#pills-qsesp3" role="tab" aria-controls="pills-qsesp" aria-selected="true" data-targetidioma="esp">
                  <i class="icon i-esp"></i>
                </button>
              </li>
              <li class="btn-circulo btn-circulo-idioma btn-circulo-idioma-verde" role="presentation">
                <button role="button" class="inglesEspanol" id="pills-qseng-tab" data-toggle="pill" href="#pills-qseng3" role="tab" aria-controls="pills-qseng" aria-selected="false" data-targetidioma="eng">
                  <i class="icon i-eng"></i>
                </button>
              </li>
            </ul>
            <div class="b-height10"></div>
            <div class="tab-content" id="pills-tabContent" style="border: 0;">
              <div class="tab-pane fade show active" id="pills-qsesp3" role="tabpanel" aria-labelledby="pills-qsesp3-tab">
                <p class="textparrafo b-width80">
                  <?php echo $rssql->fields["texto1"]; ?> </p>
              </div>
              <div class="tab-pane fade" id="pills-qseng3" role="tabpanel" aria-labelledby="pills-qseng3-tab">
                <p class="textparrafo b-width80 tazul">
                  <?php echo $rssql->fields["texto1en"]; ?> </p>
              </div>
            </div>
            <div class="b-height30"></div>
          </div>
        </div>
      </div><!-- 80% =======-->
    </div><!-- fin container =======-->
  </section>

  <div class="b-height30"></div>
  <section>
    <div class="container">
      <div class="b-width80 box-center">
        <a id="objetivos"></a>
        <div class="row align-items-center">
          <div class="col-sm-6">
            <div class="intitulo middle">
              <img src="assets/img/quieneSomos/tituInt01.png" class="img-fluid">
              <h2 class="intVerde1">Objetivos<br>
                Estratégicos</h2>
            </div>
          </div>
          <div class="col-sm-6">
            <?php $banners->MoveNext();
            if ($banners->fields["estado"] == 1) { ?>
              <a targer="_blank" href="<?php echo $banners->fields["vinculo"]; ?>"><img src="<?php
                                                                                              echo $banners->fields["img"]; ?>" alt="<?php echo $banners->fields["alt1"];  ?>" title="<?php echo $banners->fields["alt1"];  ?>" class="img-fluid"></a>

            <?php } ?>
          </div>
        </div>
        <div class="b-height45"></div>
      </div>
    </div>
  </section>
  <section class="pc">
    <div class="container">
      <div class="b-width80 box-center" style="position: relative;">
        <div class="row pc">
          <div class="col-sm-3 sinespa align-self-center">
            <ul class="nav proycidioma pcentro" id="pills-tab" role="tablist">
              <li class="nav-item btn-circulo btn-circulo-idioma btn-circulo-idioma-verde" role="presentation">
                <button role="button" class="inglesEspanol active" id="pills-tbcoESp-tab" data-toggle="pill" href="#pills-tbcoESp" role="tab" aria-controls="pills-tbcoESp" aria-selected="true" data-targetidioma="esp">
                  <i class="icon i-esp"></i>
                </button>
              </li>
              <li class="btn-circulo btn-circulo-idioma btn-circulo-idioma-verde" role="presentation">
                <button role="button" class="inglesEspanol" id="pills-tbcoEng-tab" data-toggle="pill" href="#pills-tbcoEng" role="tab" aria-controls="pills-tbcoEng" aria-selected="false" data-targetidioma="eng">
                  <i class="icon i-eng"></i>
                </button>
              </li>
            </ul>
          </div>
        </div>
        <div class="tab-content" id="pills-tabContent">
          <div class="tab-pane fade show active" id="pills-tbcoESp" role="tabpanel" aria-labelledby="pills-tbcoESp-tab">
            <div class="row pc" style="border-bottom: 1px solid #000">
              <div class="col-sm-3 sinespa align-self-center"></div>
              <div class="col-sm-3 sinespa align-self-center">
                <div class="box-ttab">
                  <img src="<?php $rssql->MoveNext();
                            echo $rssql->fields["img"]; ?>" alt="<?php echo $rssql->fields["alt1"];  ?>" title="<?php echo $rssql->fields["alt1"];  ?>" class="img-fluid">
                  <p>
                    <?php echo $rssql->fields["titulo"];
                    $ingles1 = $rssql->fields["subtitulo"];
                    $imagen1 = $rssql->fields["img"];
                    $alt1img = $rssql->fields["alt1"];
                    $titulo1 = $rssql->fields["titulo"]; ?>
                  </p>
                </div>
              </div>
              <div class="col-sm-3 sinespa align-self-center">
                <div class="box-ttab">
                  <img src="<?php $rssql->MoveNext();
                            echo $rssql->fields["img"]; ?>" alt="<?php echo $rssql->fields["alt1"];  ?>" title="<?php echo $rssql->fields["alt1"];  ?>" class="img-fluid">
                  <p>
                    <?php echo $rssql->fields["titulo"];
                    $ingles2 = $rssql->fields["subtitulo"];
                    $imagen2 = $rssql->fields["img"];
                    $alt2img = $rssql->fields["alt1"];
                    $titulo2 = $rssql->fields["titulo"]; ?>
                  </p>
                </div>
              </div>
              <div class="col-sm-3 sinespa align-self-center">
                <div class="box-ttab">
                  <img src="<?php $rssql->MoveNext();
                            echo $rssql->fields["img"]; ?>" alt="<?php echo $rssql->fields["alt1"];  ?>" title="<?php echo $rssql->fields["alt1"];  ?>" class="img-fluid">
                  <p>
                    <?php echo $rssql->fields["titulo"];
                    $ingles3 = $rssql->fields["subtitulo"];
                    $imagen3 = $rssql->fields["img"];
                    $alt3img = $rssql->fields["alt1"];
                    $titulo3 = $rssql->fields["titulo"]; ?>
                  </p>
                </div>
              </div>
            </div>
            <?php $rssql->MoveNext();
            echo $rssql->fields["texto1"]; ?>
          </div>
          <div class="tab-pane fade" id="pills-tbcoEng" role="tabpanel" aria-labelledby="pills-tbcoEng-tab">
            <div class="row pc" style="border-bottom: 1px solid #000">
              <div class="col-sm-3 sinespa align-self-center"></div>
              <div class="col-sm-3 sinespa align-self-center">
                <div class="box-ttab">
                  <img src="<?php echo $imagen1;  ?>" alt="<?php echo $alt1img;  ?>" title="<?php echo $alt1img;  ?>" class="img-fluid">
                  <p>
                    <?php echo $ingles1; ?>
                  </p>
                </div>
              </div>
              <div class="col-sm-3 sinespa align-self-center">
                <div class="box-ttab">
                  <img src="<?php echo $imagen2;  ?>" alt="<?php echo $alt2img;  ?>" title="<?php echo $alt2img;  ?>" class="img-fluid">
                  <p>
                    <?php echo $ingles2; ?>
                  </p>
                </div>
              </div>
              <div class="col-sm-3 sinespa align-self-center">
                <div class="box-ttab">
                  <img src="<?php echo $imagen3;  ?>" alt="<?php echo $alt3img;  ?>" title="<?php echo $alt3img;  ?>" class="img-fluid">
                  <p>
                    <?php echo $ingles3; ?>
                  </p>
                </div>
              </div>
            </div>
            <?php echo $rssql->fields["texto1en"]; ?>
          </div>
        </div>
      </div>
    </div>
  </section>
  <div class="b-height15"></div>
  <section class="mobil">
    <div class="container">
      <ul class="nav proycidioma" id="pills-tab" role="tablist">
        <li class="nav-item btn-circulo btn-circulo-idioma btn-circulo-idioma-verde" role="presentation">
          <button role="button" class="inglesEspanol active" id="pills-tbcoESpMb-tab" data-toggle="pill" href="#pills-tbcoESpMb" role="tab" aria-controls="pills-tbcoESpMb" aria-selected="true" data-targetidioma="esp">
            <i class="icon i-esp"></i>
          </button>
        </li>
        <li class="btn-circulo btn-circulo-idioma btn-circulo-idioma-verde" role="presentation">
          <button role="button" class="inglesEspanol" id="pills-tbcoEngMb-tab" data-toggle="pill" href="#pills-tbcoEngMb" role="tab" aria-controls="pills-tbcoEngMb" aria-selected="false" data-targetidioma="eng">
            <i class="icon i-eng"></i>
          </button>
        </li>
      </ul>
      <div class="tab-content" id="pills-tabContent">
        <div class="tab-pane fade show active" id="pills-tbcoESpMb" role="tabpanel" aria-labelledby="pills-tbcoESpMb-tab">
          <div id="carruseltdc" class="carousel slide" data-ride="carousel">
            <ol class="carousel-indicators indicadores">
              <li data-target="#carruseltdc" data-slide-to="0" class="active"></li>
              <li data-target="#carruseltdc" data-slide-to="1"></li>
              <li data-target="#carruseltdc" data-slide-to="2"></li>
            </ol>
            <div class="carousel-inner">
              <div class="carousel-item active">
                <div class="box-tbc">
                  <div class="box-ttab">
                    <img src="<?php echo $imagen1;  ?>" alt="<?php echo $alt1img;  ?>" title="<?php echo $alt1img;  ?>" class="img-fluid">
                    <p>
                      <?php echo $titulo1;  ?>
                    </p>
                  </div>
                  <span class="vrd borTop">
                    ECONÓMICO
                  </span>
                  <div class="b-height10"></div>
                  <p class="textparrafo tlf">
                    Cumplir la meta de recaudo proyectada para el periodo.
                  </p>
                  <div class="b-height10"></div>
                  <span class="amll">
                    SOCIAL
                  </span>
                  <div class="b-height10"></div>
                  <p class="textparrafo tlf">
                    Aumento de los comités que generan consecución de recursos.
                  </p>
                  <div class="b-height10"></div>
                  <span class="amll2">
                    AMBIENTAL
                  </span>
                  <div class="b-height10"></div>
                  <p class="textparrafo tlf">
                    Disminuir los consumos innecesarios en la Organización.
                  </p>
                  <div class="b-height10"></div>
                </div>
              </div>
              <div class="carousel-item">
                <div class="box-tbc">
                  <div class="box-ttab">
                    <img src="<?php echo $imagen2;  ?>" alt="<?php echo $alt2img;  ?>" title="<?php echo $alt2img;  ?>" class="img-fluid">
                    <p>
                      <?php echo $titulo2;  ?>
                    </p>
                  </div>
                  <span class="vrd borTop">
                    ECONÓMICO
                  </span>
                  <div class="b-height10"></div>
                  <p class="textparrafo tlf">
                    Optimizar los recursos y procesos de la Organización.
                  </p>
                  <div class="b-height10"></div>
                  <span class="amll">
                    SOCIAL
                  </span>
                  <div class="b-height10"></div>
                  <p class="textparrafo tlf">
                    Mantenernos como el gremio hortifrutícola más representativo de Colombia.
                  </p>
                  <div class="b-height10"></div>
                  <span class="amll2">
                    AMBIENTAL
                  </span>
                  <div class="b-height10"></div>
                  <p class="textparrafo tlf">
                    Mantener un sistema integrado de gestión certificado
                  </p>
                  <div class="b-height10"></div>
                </div>
              </div>
              <div class="carousel-item">
                <div class="box-tbc">
                  <div class="box-ttab">
                    <img src="<?php echo $imagen3;  ?>" alt="<?php echo $alt3img;  ?>" title="<?php echo $alt3img;  ?>" class="img-fluid">
                    <p>
                      <?php echo $titulo3;  ?>
                    </p>
                  </div>
                  <span class="vrd borTop">
                    ECONÓMICO
                  </span>
                  <div class="b-height10"></div>
                  <p class="textparrafo tlf">
                    Realizar la consecución de recursos por un valor hasta de 20 mil millones de pesos para el año 2020.
                  </p>
                  <div class="b-height10"></div>
                  <span class="amll">
                    SOCIAL
                  </span>
                  <div class="b-height10"></div>
                  <p class="textparrafo tlf">
                    Construcción de base de datos real de asociaciones activas y número de asociados.
                  </p>
                  <div class="b-height10"></div>
                  <span class="amll2">
                    AMBIENTAL
                  </span>
                  <div class="b-height10"></div>
                  <p class="textparrafo tlf">
                    Aumento de impactos positivos al medio ambiente derivados de nuestras actividades administrativas.
                  </p>
                  <div class="b-height10"></div>
                </div>
              </div>
            </div>
          </div>
        </div><!-- Fin primer tab ===============-->
        <div class="tab-pane fade" id="pills-tbcoEngMb" role="tabpanel" aria-labelledby="pills-tbcoEngMb-tab">
          <div id="carruseltdc2" class="carousel slide" data-ride="carousel">
            <ol class="carousel-indicators indicadores">
              <li data-target="#carruseltdc2" data-slide-to="0" class="active"></li>
              <li data-target="#carruseltdc2" data-slide-to="1"></li>
              <li data-target="#carruseltdc2" data-slide-to="2"></li>
            </ol>
            <div class="carousel-inner">
              <div class="carousel-item active">
                <div class="box-tbc">
                  <div class="box-ttab">
                    <img src="<?php echo $imagen1;  ?>" alt="<?php echo $alt1img;  ?>" title="<?php echo $alt1img;  ?>" class="img-fluid">
                    <p>
                      <?php echo $ingles1;  ?>
                    </p>
                  </div>
                  <span class="vrd borTop">
                    Economic
                  </span>
                  <div class="b-height10"></div>
                  <p class="textparrafo tlf">
                    Meet the collection goal for the period.
                  </p>
                  <div class="b-height10"></div>
                  <span class="amll">
                    Social
                  </span>
                  <div class="b-height10"></div>
                  <p class="textparrafo tlf">
                    Increase in committees the generate resources procurement.
                  </p>
                  <div class="b-height10"></div>
                  <span class="amll2">
                    Environmental
                  </span>
                  <div class="b-height10"></div>
                  <p class="textparrafo tlf">
                    Disminuir los consumos innecesarios en la Organización.
                  </p>
                  <div class="b-height10"></div>
                </div>
              </div>
              <div class="carousel-item">
                <div class="box-tbc">
                  <div class="box-ttab">
                    <img src="<?php echo $imagen2;  ?>" alt="<?php echo $alt2img;  ?>" title="<?php echo $alt2img;  ?>" class="img-fluid">
                    <p>
                      <?php echo $ingles2;  ?>
                    </p>
                  </div>
                  <span class="vrd borTop">
                    Economic
                  </span>
                  <div class="b-height10"></div>
                  <p class="textparrafo tlf">
                    Optimize the organization’s resources and processes.
                  </p>
                  <div class="b-height10"></div>
                  <span class="amll">
                    Social
                  </span>
                  <div class="b-height10"></div>
                  <p class="textparrafo tlf">
                    Maintain ourselves as the most representative horticultural union in Colombia.
                  </p>
                  <div class="b-height10"></div>
                  <span class="amll2">
                    Environmental
                  </span>
                  <div class="b-height10"></div>
                  <p class="textparrafo tlf">
                    Maintain an integrated certified management system.
                  </p>
                  <div class="b-height10"></div>
                </div>
              </div>
              <div class="carousel-item">
                <div class="box-tbc">
                  <div class="box-ttab">
                    <img src="<?php echo $imagen3;  ?>" alt="<?php echo $alt3img;  ?>" title="<?php echo $alt3img;  ?>" class="img-fluid">
                    <p>
                      <?php echo $ingles3;  ?>
                    </p>
                  </div>
                  <span class="vrd borTop">
                    Economic
                  </span>
                  <div class="b-height10"></div>
                  <p class="textparrafo tlf">
                    Carry out the acquisition of resource for a value of up to twenty million pesos by the year 2020.
                  </p>
                  <div class="b-height10"></div>
                  <span class="amll">
                    Social
                  </span>
                  <div class="b-height10"></div>
                  <p class="textparrafo tlf">
                    Construction of a real database of active association and number of associates.
                  </p>
                  <div class="b-height10"></div>
                  <span class="amll2">
                    Environmental
                  </span>
                  <div class="b-height10"></div>
                  <p class="textparrafo tlf">
                    Increased positive impact on the environment derived from our administrative activities.
                  </p>
                  <div class="b-height10"></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <div class="b-height60"></div>
  <div class="b-height45 mobil"></div>

  <section>
    <div class="row">
      <div class="col-sm-4 inthj sinespa" style="background-image: url(<?php $banners->MoveNext();
                                                                        echo $banners->fields["img"]; ?>) !important;background-size: cover;" title="<?php echo $banners->fields["alt1"];  ?>"></div>
      <div class="col-sm-8 inthj BackintVerde1">
        <div class="b-height15"></div>
        <a id="politica"></a>
        <div class="b-width90 box-center">
          <div class="intitulo middle">
            <img src="assets/img/quieneSomos/tituInt04.png" class="img-fluid">
            <h2 class="txtbn"><?php $rssql->MoveNext();
                              echo $rssql->fields["titulo"]; ?></h2>
          </div>

        </div>
        <div class="b-height15"></div>
        <div class="b-width75 box-center">
          <div class="b-height15"></div>
          <ul class="nav proycidioma" id="pills-tab" role="tablist">
            <li class="nav-item btn-circulo btn-circulo-idiomabn btn-circulo-idioma-blanco" role="presentation">
              <button role="button" class="inglesEspanol active" id="pills-qsesp4-tab" data-toggle="pill" href="#pills-qsesp4" role="tab" aria-controls="pills-qsesp4" aria-selected="true" data-targetidioma="esp">
                <i class="icon i-esp"></i>
              </button>
            </li>
            <li class="btn-circulo btn-circulo-idiomabn btn-circulo-idioma-blanco" role="presentation">
              <button role="button" class="inglesEspanol" id="pills-qseng4-tab" data-toggle="pill" href="#pills-qseng4" role="tab" aria-controls="pills-qseng4" aria-selected="false" data-targetidioma="eng">
                <i class="icon i-eng"></i>
              </button>
            </li>
          </ul>

          <div class="b-height10"></div>
          <div class="tab-content" id="pills-tabContent" style="border: 0;">
            <div class="tab-pane fade show active" id="pills-qsesp4" role="tabpanel" aria-labelledby="pills-qsesp4-tab">
              <?php echo $rssql->fields["texto1"]; ?>
            </div>
            <div class="tab-pane fade" id="pills-qseng4" role="tabpanel" aria-labelledby="pills-qseng4-tab">
              <?php echo $rssql->fields["texto1en"]; ?>
            </div>
          </div>
          <div class="b-height15"></div>
        </div>
      </div>
    </div>
  </section>

  <section class="titulos">
    <a id="certifica"></a>
    <div class="b-height45"></div>
    <div class="container">
      <div class="b-width80 box-center">
        <div class="intitulo middle">
          <img src="assets/img/quieneSomos/tituInt01.png" class="img-fluid">
          <h2 class="intVerde1">Nuestras<span> Certificaciones</span></h2>
        </div>
      </div><!-- 80% =======-->
    </div><!-- fin container =======-->
    <div class="b-height15"></div>
  </section>
  <section>
    <div class="container">
      <div class="b-width80 box-center">
        <div class="b-height15"></div>
        <ul class="nav proycidioma" id="pills-tab" role="tablist">
          <li class="nav-item btn-circulo btn-circulo-idioma btn-circulo-idioma-verde" role="presentation">
            <button role="button" class="inglesEspanol active" id="pills-qsesp5-tab" data-toggle="pill" href="#pills-qsesp5" role="tab" aria-controls="pills-qsesp5" aria-selected="true" data-targetidioma="esp">
              <i class="icon i-esp"></i>
            </button>
          </li>
          <li class="btn-circulo btn-circulo-idioma btn-circulo-idioma-verde" role="presentation">
            <button role="button" class="inglesEspanol" id="pills-qseng5-tab" data-toggle="pill" href="#pills-qseng5" role="tab" aria-controls="pills-qseng5" aria-selected="false" data-targetidioma="eng">
              <i class="icon i-eng"></i>
            </button>
          </li>
        </ul>
        <div class="b-height10"></div>
        <div class="tab-content" id="pills-tabContent" style="border: 0;">
          <div class="tab-pane fade show active" id="pills-qsesp5" role="tabpanel" aria-labelledby="pills-qsesp5-tab">
            <div class="row">
              <div class="col-sm-5">
                <p class="textparrafo">
                  La asociación Hortifrutícola de Colombia – Asohofrucol ha estado certificada desde el año 2011 en sistema de gestión de calidad (ISO 9001), y actualmente es la única entidad del subsector en Colombia que cuenta con tres certificaciones de estándar internacional y una evaluación aprobada del sistema de gestión ambiental y de seguridad y salud ocupacional como son:
                </p>
              </div>
              <div class="col-sm-7">
                <p class="textparrafo">
                  ISO 9001 versión 2015 (Sistema de Gestión de Calidad), ISO 14001 versión 2015 (Sistema de Gestión Ambiental SGA) e ISO 45001 versión 2018 (Sistema de Gestión de Seguridad y Salud en el trabajo- SG-SST) y la evaluación Norsok S-006. Por otro lado, es de resaltar que a la fecha Asohofrucol es el único gremio que cuenta con la certificación, aprobación y convalidación de sus instrumentos archivísticos ante el Archivo General del país, permitiendo a la organización hacer parte de la memoria histórica de la Nación.
                </p>
              </div>
            </div>
          </div>
          <div class="tab-pane fade" id="pills-qseng5" role="tabpanel" aria-labelledby="pills-qseng5-tab">
            <div class="row">
              <div class="col-sm-5">
                <p class="textparrafo tazul">
                  The horticultural association of Colombia – Asohofrucol has been certified since 2011 in quality management system (ISO 9001), and is currently the entity of the subsector in Colombia that has three international standard certifications and an approved evaluation of the environmental management system and occupational safety and health such as:
                </p>
              </div>
              <div class="col-sm-7">
                <p class="textparrafo tazul">
                  ISO 9001 version 2015 (Quality Management System), ISO 14001 version 2015 (SGA Environmental Management System) and ISO 45001 version 2018 (Occupational Safety and Health Management System- SG-SST) and norsok S-006 evaluation. On the other hand, it should be noted that to date Asohofrucol is the only guild that has the certification, approval and validatement of its archival instruments before the General Archive of thecountry, forthe organization to be part of the historical memory of the Nation.
                </p>
              </div>
            </div>
          </div>
        </div>
        <div class="b-height30"></div>
      </div>
    </div>
  </section>

  <div class="container">
    <div class="b-width80 box-center">
      <div class="copt">

        <?php $w = 0;
        while (!$certificaciones->EOF) { ?>
          <div class="c-coll collTnt intVerde1 <?php if ($w == 0) { ?>bordertop <?php } ?>">
            <div class="row sinespa">
              <div class="col-1 align-self-center sinespa">
                <span class="textgrandcollp">
                  <img src="assets/img/quieneSomos/flechita.png" class="img-fluid">
                  <?php echo  $certificaciones->fields["orden"];   ?>
                </span>
              </div>
              <div class="col-9 col-sm-10 align-self-center">
                <p class="Pgrandcollp"><?php echo  $certificaciones->fields["titulo"];   ?></p>
              </div>
              <div class="col-1 align-self-center">
                <div class="btn-circulo btn-circulo-masmenos btn-circulo-verde">
                  <button role="button" class="btn-coll" data-targetcoll="btnQsomos<?php echo  $certificaciones->fields["orden"];   ?>"></button>
                </div>
              </div>
            </div>

            <div id="btnQsomos<?php echo  $certificaciones->fields["orden"];   ?>" class="contenido mostrarInt" style="visibility: visible;">
              <div class="b-height15"></div>
              <div class="b-height15"></div>
              <img src="<?php echo  $certificaciones->fields["img"];   ?>" title="<?php echo $certificaciones->fields["alt1"];  ?>" alt="<?php echo $certificaciones->fields["alt1"];  ?>" class="img-fluid">
            </div>
          </div>
        <?php $w++;
          $certificaciones->MoveNext();
        } ?>




      </div>

    </div>
  </div>
  <div class="b-height30"></div>

  <section class="cont-int">
    <div class="b-height60"></div>
    <img src="<?php $rssql->MoveNext();
              echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"];  ?>" alt="<?php echo $rssql->fields["alt1"];  ?>" class="img-fluid imgfull mobil">
    <div class="container">
      <div class="b-height15 mobil"></div>
      <div class="b-width80 box-center">
        <a id="alcance"></a>
        <div class="row">
          <div class="col-sm-6">
            <div class="intitulo middle">
              <img src="assets/img/quieneSomos/tituInt03.png" class="img-fluid">
              <h2 class="intVerde1"><?php echo $rssql->fields["titulo"]; ?></h2>
            </div>
            <!-- contenido ingles / español ===-->
            <div class="b-height15"></div>
            <ul class="nav proycidioma" id="pills-tab" role="tablist">
              <li class="nav-item btn-circulo btn-circulo-idioma btn-circulo-idioma-verde" role="presentation">
                <button role="button" class="inglesEspanol active" id="pills-qsesp6-tab" data-toggle="pill" href="#pills-qsesp6" role="tab" aria-controls="pills-qsesp6" aria-selected="true" data-targetidioma="esp">
                  <i class="icon i-esp"></i>
                </button>
              </li>
              <li class="btn-circulo btn-circulo-idioma btn-circulo-idioma-verde" role="presentation">
                <button role="button" class="inglesEspanol" id="pills-qseng6-tab" data-toggle="pill" href="#pills-qseng6" role="tab" aria-controls="pills-qseng6" aria-selected="false" data-targetidioma="eng">
                  <i class="icon i-eng"></i>
                </button>
              </li>
            </ul>
            <div class="b-height10"></div>
            <div class="tab-content" id="pills-tabContent" style="border: 0;">
              <div class="tab-pane fade show active" id="pills-qsesp6" role="tabpanel" aria-labelledby="pills-qsesp-tab6">

                <?php
                echo $rssql->fields["texto1"];
                ?>

              </div>
              <div class="tab-pane fade" id="pills-qseng6" role="tabpanel" aria-labelledby="pills-qseng-tab6">

                <?php
                echo $rssql->fields["texto1en"];
                ?> </div>
            </div>
          </div>
          <div class="col-sm-6 sinmgMobil">
            <div class="imgprograma-comercio" style="position: relative;">
              <img src="assets/img/quieneSomos/backint03.png" class="imgqsback pc">
              <div class="b-width90 box-center">
                <img src="<?php echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"];  ?>" alt="<?php echo $rssql->fields["alt1"];  ?>" class="img-fluid imgfull pc">
              </div>
            </div>
          </div>
        </div>
      </div><!-- 80% =======-->
    </div><!-- fin container =======-->
  </section>
  <div class="b-height30"></div>


  <section>
    <div class="BackintVerde1">
      <div class="container">
        <div class="b-width80 box-center">
          <a id="valores"></a>
          <div class="b-height45"></div>
          <div class="intitulo middle">
            <img src="assets/img/quieneSomos/tituInt05.png" class="img-fluid">
            <h2 class="txtbn">Valores<br>Organizacionales</h2>
          </div>
        </div><!-- 80% =======-->
      </div><!-- fin container =======-->
      <div class="b-height30"></div>
      <div class="container-fluid">
        <div class="b-width95 box-center anchogrande">
          <div class="b-height30"></div>

          <div class="row">
            <div class="col-sm-4">
              <div class="box-img-verde">
                <img src="<?php $rssql->MoveNext();
                          echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"];  ?>" alt="<?php echo $rssql->fields["alt1"];  ?>" class="img-fluid">
                <h2 class="txtbn"><?php echo $rssql->fields["titulo"]; ?></h2>
                <span></span>
                <p class="b-width90" style="text-align: center;"><?php echo $rssql->fields["subtitulo"]; ?></p>

              </div>

            </div>

            <div class="col-sm-4">

              <div class="box-img-verde">

                <img src="<?php $rssql->MoveNext();
                          echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"];  ?>" alt="<?php echo $rssql->fields["alt1"];  ?>" class="img-fluid">

                <h2 class="txtbn"><?php echo $rssql->fields["titulo"]; ?></h2>

                <span></span>

                <p class="b-width90" style="text-align: center;"><?php echo $rssql->fields["subtitulo"]; ?></p>

              </div>

            </div>

            <div class="col-sm-4">

              <div class="box-img-verde">

                <img src="<?php $rssql->MoveNext();
                          echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"];  ?>" alt="<?php echo $rssql->fields["alt1"];  ?>" class="img-fluid">

                <h2 class="txtbn"><?php echo $rssql->fields["titulo"]; ?></h2>

                <span></span>

                <p class="b-width90" style="text-align: center;"><?php echo $rssql->fields["subtitulo"]; ?></p>

              </div>

            </div>

          </div>

          <div class="b-height15"></div>

          <div class="row">

            <div class="col-sm-1">

            </div>

            <div class="col-sm-5">

              <div class="box-img-verde t-tw90">

                <img src="<?php $rssql->MoveNext();
                          echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"];  ?>" alt="<?php echo $rssql->fields["alt1"];  ?>" class="img-fluid">

                <h2 class="txtbn"><?php echo $rssql->fields["titulo"]; ?></h2>

                <span></span>

                <p class="b-width80" style="text-align: center;"><?php echo $rssql->fields["subtitulo"]; ?></p>

              </div>

            </div>

            <div class="col-sm-5">

              <div class="box-img-verde t-tw90">

                <img src="<?php $rssql->MoveNext();
                          echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"];  ?>" alt="<?php echo $rssql->fields["alt1"];  ?>" class="img-fluid">

                <h2 class="txtbn"><?php echo $rssql->fields["titulo"]; ?></h2>

                <span></span>

                <p class="b-width80"><?php echo $rssql->fields["subtitulo"]; ?></p>

              </div>

            </div>

            <div class="col-sm-1">

            </div>

          </div>

        </div>

        <div class="b-height30"></div>

      </div>

    </div>
  </section>

  <section>
    <div class="container">
      <div class="b-height45"></div>
      <div class="b-width80 box-center">
        <div class="b-height15"></div>
        <a id="videoE"></a>
        <div class="intitulo middle">
          <img src="assets/img/quieneSomos/tituInt06.png" class="img-fluid">
          <h2 class="intVerde1">Video de la Entidad</h2>
        </div>
        <div class="b-height15"></div>

        <div class="box-videoInt">
          <?php $rssql->MoveNext();
          echo $rssql->fields["texto1"]; ?> </div>
      </div>
    </div>
  </section>

  <section class="titulos">
    <a id="programas"></a>
    <div class="b-height45"></div>
    <a id="junta"></a>
    <div class="container">
      <div class="b-width80 box-center">
        <div class="intitulo middle">
          <img src="assets/img/quieneSomos/tituInt07.png" class="img-fluid">
          <h2 class="intVerde1">Junta Directiva Nacional</h2>
        </div>
      </div><!-- 80% =======-->
    </div><!-- fin container =======-->
    <div class="b-height15"></div>
  </section>

  <section>
    <div class="b-height10"></div>
    <div class="container">
      <div class="b-width80 box-center">
        <ul class="nav tblpills" id="myTab" role="tablist">
          <li class="nav-item" role="presentation">
            <a class="active" id="mbr-p-tab" data-toggle="tab" href="#mbr-p" role="tab" aria-controls="mbr-p" aria-selected="true">
              Miembros ASOHOFRUCOL
            </a>
          </li>
          <li class="nav-item" role="presentation">
            <a class="" id="mbr-f-tab" data-toggle="tab" href="#mbr-f" role="tab" aria-controls="mbr-f" aria-selected="false">
              Miembros F.N.F.H.</a>
          </li>
        </ul>
        <div class="tab-content" id="myTabContent">
          <div class="tab-pane fade show active" id="mbr-p" role="tabpanel" aria-labelledby="mbr-p-tab">

            <?php $numcont = 0;
            while (!$juntadirectiva_asphpfrucol->EOF) {

              if ($numcont == 3) {
                echo ' <div class="hide-3">';
              }

            ?>
              <div class="dmienb">
                <div class="row">
                  <div class="col-sm-4">
                    <div class="bqimg">
                      <img src="assets/img/quieneSomos/hojita.png" class="img-fluid">
                      <p><?php echo $juntadirectiva_asphpfrucol->fields["nombre"]; ?><br><?php if ($juntadirectiva_asphpfrucol->fields["persona_tipo"] == 1) {
                                                                                            echo "Persona Natural";
                                                                                          }
                                                                                          if ($juntadirectiva_asphpfrucol->fields["persona_tipo"] == 2) {
                                                                                            echo "Persona Jurídica";
                                                                                          } ?></p>
                    </div>
                  </div>
                  <div class="col-sm-2 col-6">
                    <div class="bqimg">
                      <img src="assets/img/quieneSomos/flechita.png" class="img-fluid">
                      <p class="pchca"><?php echo $juntadirectiva_asphpfrucol->fields["departamento"]; ?></p>
                    </div>
                  </div>
                  <div class="col-sm-2 col-6">
                    <div class="bqimg">
                      <img src="assets/img/quieneSomos/flechita.png" class="img-fluid">
                      <p class="pchca"><?php echo $juntadirectiva_asphpfrucol->fields["tipo_miembro"]; ?></p>
                    </div>
                  </div>
                  <div class="col-sm-4">
                    <div class="bqimg">
                      <img src="assets/img/quieneSomos/flechita.png" class="img-fluid">
                      <p class="bqmail">Email:<a href="mailto:<?php echo $juntadirectiva_asphpfrucol->fields["email"]; ?>"> <?php echo $juntadirectiva_asphpfrucol->fields["email"]; ?></a></p>
                    </div>
                  </div>
                </div>
              </div>
            <?php $numcont++;
              $juntadirectiva_asphpfrucol->MoveNext();
            } ?>

          </div>

          <div class="b-height15"></div>
          <div class="d-flex justify-content-around">
            <!-- boton ver completo verde -->
            <div class="c-btnagrandar d-flex align-items-center">
              <p class="txt-verde">Ver</p>
              <div class="btn-circulo btn-circulo-masmenos btn-circulo-verde">
                <button id="displayNone3" class="verMasMenos" role="button"></button>
              </div>
            </div>
          </div>
        </div>
        <div class="tab-pane fade" id="mbr-f" role="tabpanel" aria-labelledby="mbr-f-tab">
          <?php $bandera1 = 0;
          $numcont = 0;
          while (!$juntadirectiva_fnfh->EOF) {

            if ($numcont == 3) {
              echo ' <div class="hide-4">';
              $bandera1 = 1;
            }

          ?>
            <div class="dmienb">
              <div class="row">
                <div class="col-sm-4">
                  <div class="bqimg">
                    <img src="assets/img/quieneSomos/hojita.png" class="img-fluid">
                    <p><?php echo $juntadirectiva_fnfh->fields["nombre"]; ?><br><?php if ($juntadirectiva_fnfh->fields["persona_tipo"] == 1) {
                                                                                  echo "Persona Natural";
                                                                                }
                                                                                if ($juntadirectiva_fnfh->fields["persona_tipo"] == 2) {
                                                                                  echo "Persona Jurídica";
                                                                                } ?></p>
                  </div>
                </div>
                <div class="col-sm-2 col-6">
                  <div class="bqimg">
                    <img src="assets/img/quieneSomos/flechita.png" class="img-fluid">
                    <p class="pchca"><?php echo $juntadirectiva_fnfh->fields["departamento"]; ?></p>
                  </div>
                </div>
                <div class="col-sm-2 col-6">
                  <div class="bqimg">
                    <img src="assets/img/quieneSomos/flechita.png" class="img-fluid">
                    <p class="pchca"><?php echo $juntadirectiva_fnfh->fields["tipo_miembro"]; ?></p>
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="bqimg">
                    <img src="assets/img/quieneSomos/flechita.png" class="img-fluid">
                    <p class="bqmail">Email:<a href="mailto:<?php echo $juntadirectiva_fnfh->fields["email"]; ?>"> <?php echo $juntadirectiva_fnfh->fields["email"]; ?></a></p>
                  </div>
                </div>
              </div>
            </div>
          <?php $numcont++;
            $juntadirectiva_fnfh->MoveNext();
          }
          if ($bandera1 == 1) {
            echo "</div>";
          }

          ?>

          <div class="b-height15"></div>
          <div class="d-flex justify-content-around">
            <!-- boton ver completo verde -->
            <div class="c-btnagrandar d-flex align-items-center">
              <p class="txt-verde">Ver</p>
              <div class="btn-circulo btn-circulo-masmenos btn-circulo-verde">
                <button id="displayNone4" class="verMasMenos" role="button"></button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    </div>
  </section>


  <section class="cont-int">
    <div class="b-height60"></div>
    <div class="container">
      <a id="presidente"></a>
      <div class="b-width80 box-center">
        <div class="intitulo middle">
          <img src="assets/img/quieneSomos/tituInt08.png" class="img-fluid">
          <h2 class="intVerde1"><?php $rssql->MoveNext();
                                echo $rssql->fields["titulo"]; ?></h2>
        </div>
      </div>
    </div>
    <div class="b-height15 mobil"></div>
    <img src="<?php echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"];  ?>" alt="<?php echo $rssql->fields["alt1"];  ?>" class="img-fluid imgfull mobil">
    <div class="container">
      <div class="b-width80 box-center">
        <div class="b-height15"></div>
        <div class="row">
          <div class="col-sm-6">
            <div class="subtInt">
              <h2><?php echo $rssql->fields["subtitulo"]; ?></h2>
              <span class="lineInt BackintVerde1"></span>
            </div>
            <!-- contenido ingles / español ===-->
            <div class="b-height15"></div>
            <ul class="nav proycidioma" id="pills-tab" role="tablist">
              <li class="nav-item btn-circulo btn-circulo-idioma btn-circulo-idioma-verde" role="presentation">
                <button role="button" class="inglesEspanol active" id="pills-qsesp7-tab" data-toggle="pill" href="#pills-qsesp7" aria-controls="pills-qsesp7" aria-selected="true" data-targetidioma="esp">
                  <i class="icon i-esp"></i>
                </button>
              </li>
              <li class="btn-circulo btn-circulo-idioma btn-circulo-idioma-verde" role="presentation">
                <button role="button" class="inglesEspanol" id="pills-qseng7-tab" data-toggle="pill" href="#pills-qseng7" aria-controls="pills-qseng7" aria-selected="false" data-targetidioma="eng">
                  <i class="icon i-eng"></i>
                </button>
              </li>
            </ul>

            <div class="b-height10"></div>
            <div class="tab-content" id="pills-tabContent" style="border: 0;">
              <div class="tab-pane fade show active" id="pills-qsesp7" role="tabpanel" aria-labelledby="pills-qsesp7-tab">
                <p class="textparrafo b-width80">
                  <?php echo $rssql->fields["texto1"]; ?></p>
              </div>
              <div class="tab-pane fade" id="pills-qseng7" role="tabpanel" aria-labelledby="pills-qseng7-tab">
                <p class="textparrafo b-width80 tazul">
                  <?php echo $rssql->fields["texto1en"]; ?>
              </div>
            </div>
          </div>
          <div class="col-sm-6 sinmgMobil">
            <div class="imgprograma-comercio" style="position: relative;">
              <img src="assets/img/quieneSomos/backint04.png" class="imgqsback2">
              <div class="b-width90 box-center">
                <img src="<?php echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"];  ?>" alt="<?php echo $rssql->fields["alt1"];  ?>" class="img-fluid imgfull pc">
              </div>
            </div>
          </div>
        </div>
      </div><!-- 80% =======-->
    </div><!-- fin container =======-->
  </section>

  <section class="cont-int">
    <div class="b-height45"></div>
    <div class="container">
      <a id="himno"></a>
      <div class="b-width80 box-center">
        <div class="intitulo middle">
          <img src="assets/img/quieneSomos/tituInt09.png" class="img-fluid">
          <h2 class="intVerde1">Himno de<br>
            Asohofrucol</h2>
        </div>
        <div class="b-height15"></div>
        <ul class="nav tblpills" id="myTab" role="tablist">
          <li class="nav-item" role="presentation">
            <a class="active" id="video-tab" data-toggle="tab" href="#video" role="tab" aria-controls="video" aria-selected="true">
              Video
            </a>
          </li>
          <li class="nav-item" role="presentation">
            <a class="" id="letra-tab" data-toggle="tab" href="#letra" role="tab" aria-controls="letra" aria-selected="false">
              Letra</a>
          </li>
        </ul>
        <div class="tab-content" id="myTabContent">
          <div class="tab-pane fade show active" id="video" role="tabpanel" aria-labelledby="video-tab">
            <div class="box-videoInt">
              <?php $rssql->MoveNext();
              echo $rssql->fields["texto1"]; ?> </div>
          </div>
          <div class="tab-pane fade" id="letra" role="tabpanel" aria-labelledby="letra-tab">
            <?php echo $rssql->fields["texto2"]; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="b-width80 box-center">
        <div class="b-height45"></div>
        <a id="afiliaciones"></a>
        <div class="intitulo middle">
          <img src="assets/img/quieneSomos/tituInt10.png" class="img-fluid">
          <h2 class="intVerde1"> <?php $rssql->MoveNext();
                                  echo $rssql->fields["titulo"]; ?></h2>
        </div>
        <div class="row align-items-center">
          <div class="col-sm-6 sinespa">
            <?php echo $rssql->fields["texto1"]; ?>
          </div>
          <div class="col-sm-6 sinespa">
            <div class="b-width80 box-center">
              <img src="<?php echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"];  ?>" alt="<?php echo $rssql->fields["alt1"];  ?>" class="img-fluid">
            </div>

          </div>
        </div>
      </div>
    </div>
    <div class="b-height30"></div>
  </section>

  <section>
    <div class="container">
      <div class="b-width80 box-center">
        <div class="row">
          <div class="col-sm-4">
            <div class="b-height15"></div>
            <div class="subtInt">
              <h2><?php $rssql->MoveNext();
                  echo $rssql->fields["titulo"]; ?></h2>
              <span class="lineInt BackintVerde1"></span>
            </div>
            <div class="b-height15"></div>
            <p class="textparrafo esteanc">
              <?php echo $rssql->fields["texto1"]; ?>
            </p>
          </div>

          <div class="col-sm-8">
            <div class="b-height15"></div>

            <div class="subtInt">
              <h2><?php $rssql->MoveNext();
                  echo $rssql->fields["titulo"]; ?></h2>
              <span class="lineInt BackintVerde1"></span>
            </div>
            <div class="b-height15"></div>
            <p class="textparrafo esteanc">
              <?php echo $rssql->fields["texto1"]; ?>
            </p>
          </div>
        </div>
        <div class="b-height30"></div>
        <div class="table-responsive">
          <table class="table tablejunta">
            <thead style="border-top: 1px solid #000;"></thead>
            <tbody>
              <tr>
                <td>
                  <img src="assets/img/quieneSomos/hojita.png" class="img-fluid">
                  <p><?php $archivosgenerales->MoveNext();
                      echo $archivosgenerales->fields["nombre"]; ?></p>
                </td>
                <td style="text-align: right;">
                  <div style="display: inline-block;">
                    <div class="btn-circulo btn-circulo-verde">
                      <a target="_blank" href="<?php echo $archivosgenerales->fields["archivo"]; ?>">
                        <i class="icon i-arrow-short-down"></i>
                      </a>
                    </div>
                  </div>
                </td>
              </tr>
              <tr>
                <td>
                  <img src="assets/img/quieneSomos/hojita.png" class="img-fluid">
                  <p><?php $archivosgenerales->MoveNext();
                      echo $archivosgenerales->fields["nombre"]; ?>
                  </p>
                </td>
                <td style="text-align: right;">
                  <div style="display: inline-block;">
                    <div class="btn-circulo btn-circulo-verde">
                      <a target="_blank" href="<?php echo $archivosgenerales->fields["archivo"]; ?>">
                        <i class="icon i-arrow-short-down"></i>
                      </a>
                    </div>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="b-height15"></div>
        <div class="d-flex justify-content-around">
          <div class="d-flex align-items-center">
            <p class="intVerde1 mb-0"><strong>Contáctenos</strong></p>
            <div class="btn-arrow btn-arrow-right btn-arrow-verde">
              <a href="#">
                <i class="icon i-arrow-large-right"></i>
              </a>
            </div>
          </div>
        </div>
        <div class="b-height30"></div>
      </div><!-- 80% =======-->
    </div>
  </section>

  <section>
    <?php $banners->MoveNext();
    if ($banners->fields["estado"] == 1) { ?>
      <a target="_blank" href="<?php echo $banners->fields["vinculo"]; ?>"> <img src="<?php
                                                                                      echo $banners->fields["img"]; ?>" title="<?php echo $banners->fields["alt1"];  ?>" alt="<?php echo $banners->fields["alt1"];  ?>" class="d-block w-100"></a> <?php } ?>
    <div class="b-height60"></div>
    <div class="container">
      <a id="comite"></a>
      <div class="b-width80 box-center">
        <div class="intitulo middle">
          <img src="assets/img/quieneSomos/tituInt11.png" class="img-fluid">
          <h2 class="intVerde1">Comités <br>Departamentales</h2>
        </div>
        <div class="b-height45"></div>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="b-width80 box-center">
        <div class="copt">


          <?php while (!$departamentos->EOF) { ?>
            <div class="c-coll collTnt intVerde1 bordertop">
              <div class="row sinespa">
                <div class="col-sm-11 col-10 align-self-center sinespa">
                  <span class="textgrandcollp intVerde1 t-r">
                    <img src="assets/img/quieneSomos/flechita.png" class="img-fluid">
                    <?php echo $departamentos->fields["departamento"]; ?>
                  </span>
                </div>
                <div class="col-1 align-self-center">
                  <div class="btn-circulo btn-circulo-masmenos btn-circulo-verde">
                    <button role="button" class="btn-coll" data-targetcoll="btnQsomos2-1<?php echo $departamentos->fields["id"]; ?>"></button>
                  </div>
                </div>
              </div>

              <div id="btnQsomos2-1<?php echo $departamentos->fields["id"]; ?>" class="contenido mostrarInt" style="visibility: visible;">
                <div class="b-height15"></div>
                <?php
                $comitesdep = $db->Execute("SELECT * FROM comitesDepartamentales WHERE departamento_id=" . $departamentos->fields["id"]);
                while (!$comitesdep->EOF) { ?>
                  <div class="b-width98 mgjdn box-junta">
                    <div class="row">
                      <div class="col-sm-3">
                        <p><?php echo $comitesdep->fields["nombre"]; ?></p>
                      </div>
                      <div class="col-sm-3">
                        <p><span>Cargo:</span> <?php echo $comitesdep->fields["cargo"]; ?></p>
                      </div>
                      <div class="col-sm-6">
                        <p><span>Mail:</span> <?php echo $comitesdep->fields["email"]; ?></p>
                      </div>
                    </div>
                  </div>
                <?php $comitesdep->MoveNext();
                } ?>
              </div>
            </div>

          <?php $departamentos->MoveNext();
          } ?>






        </div>
        <div class="b-height15"></div>
        <div class="d-flex justify-content-around">
          <!-- boton ver completo verde -->
          <div class="c-btnagrandar d-flex align-items-center">
            <p class="txt-verde">Ver</p>
            <div class="btn-circulo btn-circulo-masmenos btn-circulo-verde">
              <button id="displayNone5" class="verMasMenos" role="button"></button>
            </div>
          </div>
        </div>
      </div>
    </div>
    </div>
  </section>


  <div class="b-height45"></div>

  <section>
    <div class="container">
      <div class="b-width80 box-center">
        <div class="row">
          <div class="col-sm-6">
            <a id="estatutos"></a>
            <div class="intitulo middle">
              <img src="assets/img/quieneSomos/tituInt12.png" class="img-fluid">
              <h2 class="intVerde1">Estatutos</h2>
            </div>
            <div class="b-height30"></div>
            <div class="text-center">
              <div class="box-imgbbloque">
                <img src="<?php $archivosgenerales->MoveNext();
                          echo $archivosgenerales->fields["img"]; ?>" class="imgbbloque">
              </div>
              <p class="bloquederecho">
                <?php echo $archivosgenerales->fields["nombre"]; ?>
              </p>
              <div class="d-flex justify-content-around">
                <div class="c-btnagrandar d-flex align-items-center">
                  <p class="txt-verde">Aquí</p>
                  <div class="btn-circulo btn-circulo-verde">
                    <a target="_blank" href="<?php echo $archivosgenerales->fields["archivo"]; ?>">
                      <i class="icon i-arrow-short-down"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-sm-6">
            <a id="normatividad"></a>
            <div class="intitulo middle">
              <img src="assets/img/quieneSomos/tituInt01.png" class="img-fluid">
              <h2 class="intVerde1">Normatividad</h2>
            </div>
            <div class="b-height30"></div>
            <div class="row">
              <div class="col sinespa">
                <div class="text-center">
                  <div class="box-imgbbloque">
                    <img src="<?php $archivosgenerales->MoveNext();
                              echo $archivosgenerales->fields["img"]; ?>" class="imgbbloque">
                  </div>
                  <p class="bloquederecho">
                    <?php echo $archivosgenerales->fields["nombre"]; ?>
                  </p>
                  <div class="d-flex justify-content-around">
                    <div class="c-btnagrandar d-flex align-items-center">
                      <p class="txt-verde">Aquí</p>
                      <div class="btn-circulo btn-circulo-verde">
                        <a target="_blank" href="<?php echo $archivosgenerales->fields["archivo"]; ?>">
                          <i class="icon i-arrow-short-down"></i>
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col sinespa">
                <div class="text-center">
                  <div class="box-imgbbloque">
                    <img src="<?php $archivosgenerales->MoveNext();
                              echo $archivosgenerales->fields["img"]; ?>" class="imgbbloque">
                  </div>
                  <p class="bloquederecho">
                    <?php echo $archivosgenerales->fields["nombre"]; ?>
                  </p>
                  <div class="d-flex justify-content-around">
                    <div class="c-btnagrandar d-flex align-items-center">
                      <p class="txt-verde">Aquí</p>
                      <div class="btn-circulo btn-circulo-verde">
                        <a target="_blank" href="<?php echo $archivosgenerales->fields["archivo"]; ?>">
                          <i class="icon i-arrow-short-down"></i>
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section>
    <div class="b-height30"></div>
    <div class="container">
      <a id="organigrama"></a>
      <div class="b-width80 box-center">
        <div class="intitulo middle">
          <img src="assets/img/quieneSomos/tituInt13.png" class="img-fluid">
          <h2 class="intVerde1">Organigrama ASOHOFRUCOL</h2>
        </div>

      </div>
    </div>
  </section>


  <section>
    <div class="container">
      <div class="b-width80 box-center">
        <!--   <ul class="nav tblpills" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
          <a class="active" id="mapa1-tab" data-toggle="tab" href="#mapa1" role="tab" aria-controls="mapa1" aria-selected="true">
            ASOHOFRUCOL
          </a>
        </li>
          <li class="nav-item" role="presentation">
          <a class="" id="mapa2-tab" data-toggle="tab" href="#mapa2" role="tab" aria-controls="mapa2" aria-selected="false">

            ASOHOFRUCOL
            F.N.F.H.</a>
        </li> 
       </ul>-->
        <div class="tab-content" id="myTabContent">
          <div class="tab-pane fade show active" id="mapa1" role="tabpanel" aria-labelledby="mapa1-tab">
            <img src="assets/img/quieneSomos/icon_mano.png" class="img-fluid mobil box-center">
            <div class="dbcont" style="overflow-y: visible !important;">
              <img src="<?php $rssql->MoveNext();
                        echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"];  ?>" alt="<?php echo $rssql->fields["alt1"];  ?>">
            </div>

          </div>
          <!--     <div class="tab-pane fade" id="mapa2" role="tabpanel" aria-labelledby="mapa2-tab">
          <div class="b-height15"></div>
          <img src="assets/img/quieneSomos/icon_mano.png" class="img-fluid mobil box-center">
          <div class="dbcont">
            <img src="<?php $rssql->MoveNext();
                      echo $rssql->fields["img"]; ?>">
          </div>
          <div class="b-height15"></div>
        </div>-->
        </div>
      </div>
    </div>
  </section>


  <?php while (!$rssqlnuevo->EOF) { ?>
    <div id="n<?php echo $rssqlnuevo->fields["id"]; ?>" class="b-height30"></div>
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
                <p><?php echo $rssql->fields["subtitulo"]; ?></p>
              </div>
              <a href="<?php echo $vinculolafiliece; ?>" class="boton2"> <img src="assets/img/Grupo 4616.png"></a>
            </div>
          </div>
        </div>
        <?php $banners->MoveNext();
        if ($banners->fields["estado"] == 1) { ?>
          <a href="<?php echo $banners->fields["vinculo"] ?>"><img src="<?php
                                                                        echo $banners->fields["img"]; ?>" title="<?php echo $banners->fields["alt1"]; ?>" alt="<?php echo $banners->fields["alt1"]; ?>" class="back-imgboot"></a>

        <?php } ?>
      </div>
    </div>
  </section>
  <div class="clearfix"></div>