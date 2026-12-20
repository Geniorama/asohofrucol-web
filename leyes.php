<?php
$paginalib = $_GET["paginalib"];
if (!$paginalib) {
  $paginalib = 1;
}

$banners = $db->Execute("SELECT * FROM bannersHome WHERE seccion=6");
$rssql = $db->Execute("SELECT * FROM contenidos WHERE seccion=6");
$archivosgenerales = $db->Execute("SELECT * FROM archivosGenerales WHERE seccion=6");
$directorios = $db->pageExecute("SELECT * FROM directoriocompletos WHERE estado=1 ORDER BY orden ASC", 10, $paginalib);
$totaldirectorios = $db->Execute("SELECT count(*) as total FROM directoriocompletos WHERE estado=1");
$total_paginasdir = ceil($totaldirectorios->fields["total"] / 10);


$rssqlnuevo = $db->Execute("SELECT * FROM contenidos WHERE seccion=6 AND estado=1 AND nuevocontenido=1");

$where = "";
if ($_POST["palabra"] != "") {
  $where .= "AND titulo like '%" . $_POST["palabra"] . "%'";
}
if ($_POST["categoria"] > 1) {
  $contractuals = $db->Execute("SELECT * FROM contractuals WHERE estado=1 AND categoria=" . $_POST["categoria"] . " " . $where . " ORDER BY orden ASC");
} else {
  $contractuals = $db->Execute("SELECT * FROM contractuals WHERE estado=1 AND categoria=1 " . $where . " ORDER BY orden ASC");
}





?>
<meta name="description" content="Ley 1712 de 2014, regula el derecho de acceso a la información pública, los procedimientos para el ejercicio y la garantía del derecho fundamental, así como las excepciones a la publicidad de la información.">
    <meta name="keywords" content="Ley de transparencia,funcionarios y contratistas,Organigrama,Archivos Leyes">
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
          <div class="col-sm-6">
            <div class="row">
              <div class="col-4 col-md-4 align-self-center rectborder">
                <img src="<?php echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid">
              </div>
              <div class="col-8 col-md-8 align-self-center">
                <h2 class="morado"><?php echo $rssql->fields["titulo"]; ?></h2>
              </div>
            </div>
									  <div id="gif-container" style="display:none">
  <img src="Ley-de-transparencia.gif" alt="GIF">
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
    <a target="_blank" href="<?php echo $banners->fields["vinculo"]; ?>"><img src="<?php echo $banners->fields["img"]; ?>" title="<?php echo $banners->fields["alt1"]; ?>" alt="<?php echo $banners->fields["alt1"]; ?>" class="d-block w-100 bley-t"></a>
  <?php } ?>
</section>

<section class="menuInt">
  <div class="container-fluid sinespa">
    <div class="row" style="--bs-gutter-x: 0rem !important;">
      <div class="col-6 col-sm sinespa">
        <a class="submenuint menumorado activeMenumorado" href="#reporte">
        Organigrama
        </a>
      </div>
      <div class="col-6 col-sm sinespa">
        <a class="submenuint menumorado item2" href="#informacion">
          Información contractual:
          manejo de recursos del FNFH
        </a>
      </div>
      <!--<div class="col-6 col-sm sinespa">
        <a class="submenuint menumorado item3" href="#directorio">
          Directorio + Completo
        </a>
      </div>-->
      <div class="col-6 col-sm sinespa">
        <a class="submenuint menumorado item4" href="#manual">
          Manual de funciones FNFH
        </a>
      </div>
    </div>
  </div><!-- fin container =======-->
</section>
<div class="b-height60"></div>

<!--<section>
  <div class="container">
    <div class="b-width80 box-center">
      <a id="reporte"></a>
      <div class="row align-items-center">
        <div class="col-sm-8">
          <div class="intitulo middle">
            <img src="<?php $rssql->MoveNext();
                      echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid">
            <h2 class="morado"><?php echo $rssql->fields["titulo"]; ?></h2>
          </div>
        </div>
        <div class="col-sm-4">
          <p class="textparrafo">
            <?php echo $rssql->fields["subtitulo"]; ?>
          </p>
        </div>
      </div>
      <div class="b-height15"></div>
      <div class="box-center">
        <p class="bloquederecho">Descargue nuestro reporte</p>
        <div class="d-flex justify-content-around">
          <div class="c-btnagrandar d-flex align-items-center">
            <p class="morado">Aquí</p>
            <div class="btn-circulo btn-circulo-morado">
              <a target="_blank" href="<?php echo $archivosgenerales->fields["archivo"]; ?>">
                <i class="icon i-arrow-short-down"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<div class="b-height60"></div>-->


<section>
  <div class="container">
    <div class="b-width80 box-center">
      <a id="reporte"></a>
      <div class="row align-items-center">
        <div class="col-sm-8">
          <div class="intitulo middle">
            <img src="<?php echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid">
            <h2 class="morado">Organigrama FNFH</h2>
          </div>
        </div>
      </div>
	 	  
     <div class="b-height15"></div>
      <div class="dbcont">
        <?php
        // R13: el organigrama sale del CMS (Contenido > "Organigrama FNFH…", el de id más alto con imagen).
        // Antes la ruta estaba fija en /img/contenido/2175.png y lo que se subía en el CMS no se veía.
        // Si no hay contenido con imagen se usa la ruta anterior. ?v= evita la imagen vieja en caché.
        $asOrgImg = '/img/contenido/2175.png';
        $asOrgRs = $db->Execute("SELECT id, img FROM contenidos WHERE titulo LIKE '%Organigrama%FNFH%' ORDER BY id DESC");
        while ($asOrgRs && !$asOrgRs->EOF) {
          if (trim((string)$asOrgRs->fields["img"]) !== '') { $asOrgImg = trim((string)$asOrgRs->fields["img"]); break; }
          $asOrgRs->MoveNext();
        }
        $asOrgArch = __DIR__ . '/' . ltrim(strtok($asOrgImg, '?'), '/');
        if (is_file($asOrgArch)) $asOrgImg .= (strpos($asOrgImg, '?') === false ? '?' : '&') . 'v=' . filemtime($asOrgArch);
        ?>
        <img src="<?php echo htmlspecialchars($asOrgImg, ENT_QUOTES, 'UTF-8'); ?>" title="Organigrama del Fondo Nacional de Fomento Hortifrutícola, a la cabeza del Presidente Ejecutivo y de la Junta Directiva." alt="Organigrama del Fondo Nacional de Fomento Hortifrutícola, a la cabeza del Presidente Ejecutivo y de la Junta Directiva." class="img-fluid  box-center">
      </div>
    </div>
  </div>
</section>
<div class="b-height60"></div>


<section>
  <div class="container">
    <div class="b-width80 box-center">
      <a id="informacion"></a>
      <div class="row align-items-center">
        <div class="col-sm-12">
          <div class="intitulo middle">
            <img src="assets/img/ley-t/ic.png" class="img-fluid">
            <h2 class="morado"><?php $rssql->MoveNext();echo $rssql->fields["titulo"]; ?><br> <?php echo $rssql->fields["subtitulo"]; ?></h2>
          </div>
        </div>
      </div>
      <div class="b-height15"></div>
    </div>
  </div>
</section>

<section>
  <div class="b-width80 box-center">
    <form method="post" action="leyes#documentos1" name="form1" id="form1" class="formu">
      <div class="row p-4">
        <div class="col-md-4 col-sm-6 etiquetas"><label>
          <select name="categoria" id="categoria" class="">
            <option value="14" <?php if ($_POST["categoria"] == 14) { ?> selected="selected" <?php } ?>><?php echo ("ACTAS FNFH"); ?></option>
            <option value="6" <?php if ($_POST["categoria"] == 6) { ?> selected="selected" <?php } ?>><?php echo ("CONTRATACIÓN Y COMPRAS"); ?></option>
            <option value="7" <?php if ($_POST["categoria"] == 7) { ?> selected="selected" <?php } ?>><?php echo ("DESCRIPCIÓN DE PROCEDIMIENTOS  Y CRITERIOS  PARA TOMA DE DECISIONES"); ?></option>
            <option value="3" <?php if ($_POST["categoria"] == 3) { ?> selected="selected" <?php } ?>><?php echo ("DIRECTORIO ASOHOFRUCOL"); ?></option>
            <option value="11" <?php if ($_POST["categoria"] == 11) { ?> selected="selected" <?php } ?>><?php echo ("GESTIÓN DOCUMENTAL"); ?></option>
            <!--<option value="13" <?php if ($_POST["categoria"] == 13) { ?> selected="selected" <?php } ?>><?php echo ("INFORMACIÓN CONTRACTUAL"); ?></option>-->
            <option value="1" <?php if ($_POST["categoria"] == 1) { ?> selected="selected" <?php } ?>><?php echo ("INFORMACIÓN GENERAL"); ?></option>
            <option value="10" <?php if ($_POST["categoria"] == 10) { ?> selected="selected" <?php } ?>><?php echo ("INFORMES DE GESTIÓN"); ?></option>
            <option value="4" <?php if ($_POST["categoria"] == 4) { ?> selected="selected" <?php } ?>><?php echo ("MARCO LEGAL"); ?></option>
            <option value="8" <?php if ($_POST["categoria"] == 8) { ?> selected="selected" <?php } ?>><?php echo ("MECANISMOS DE PARTICIPACIÓN"); ?></option>
            <option value="12" <?php if ($_POST["categoria"] == 12) { ?> selected="selected" <?php } ?>><?php echo ("OTROS"); ?></option>
            <option value="9" <?php if ($_POST["categoria"] == 9) { ?> selected="selected" <?php } ?>><?php echo ("PETICIONES, QUEJAS Y RECLAMOS"); ?></option>
            <option value="2" <?php if ($_POST["categoria"] == 2) { ?> selected="selected" <?php } ?>><?php echo ("PRESUPUESTO GENERAL"); ?></option>
            <option value="5" <?php if ($_POST["categoria"] == 5) { ?> selected="selected" <?php } ?>><?php echo ("RESULTADO DE AUDITORIAS"); ?></option>            
          </select>
          <i style="border-left: 4px solid #8c6dff;border-bottom: 4px solid #8c6dff;"></i>
		  </label>
        </div>

        <div class="col-md-8 col-sm-6 mt-2" id="documentos1">

          <input type="search" name="palabra" value="<?php if (isset($_POST["palabra"])  && $_POST["palabra"] != "") {
                                                        echo $_POST["palabra"];
                                                      } ?>" placeholder="Palabra clave">
          <!-- boton ver más/menos amarillo -->
          <div class="btn-rectangulo btn-rectangulo-amarillo absoluto">
            <a href="javascript:{}" onclick="document.getElementById('form1').submit();" style="background-color: #8c6dff !important;color: white; text-decoration: none;">
              <span class="d-none d-md-block">Buscar</span>
              <i class="icon i-arrow-large-right  d-none d-md-block"></i>
              <img src="assets/img/noticiasyEventos/lupa.png" alt="" class="d-md-none d-block">
            </a>
          </div>
          <input type="hidden" id="enviado" name="enviado" value="1">
    </form>
  </div>
  </div>
  </div>
  <div class="b-height15"></div>
  <div class="container">
    <div class="b-width80 box-center">
      <?php

      while (!$contractuals->EOF) {  ?>

        <div class="collTnt morado">
          <div class="row sinespa">
            <div class="col-sm-1 col-2 align-self-center sinespa">
              <div class="middle" style="padding: 0">
                <img src="assets/img/ley-t/flechita-morada.png" class="img-fluid">
                <h2 class="numeroa"><?php echo $contractuals->fields["orden"]; ?></h2>
              </div>
            </div>
            <div class="col-sm-10 col-8 align-self-center sinespa">
              <p><?php echo $contractuals->fields["titulo"]; ?></p>
            </div>
            <div class="col-sm-1 col-2">
              <div class="d-flex justify-content-between">
                <!-- boton descargar azul -->
                <div class="btn-circulo btn-circulo-morado">
                  <a target="_blank" href="<?php if ($contractuals->fields["vinculo"] != "") {
                                              echo $contractuals->fields["vinculo"];
                                            } else {
                                              echo $contractuals->fields["archivo"];
                                            }
                                            ?>">
                    <i class="icon i-arrow-short-down"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      <?php $contractuals->MoveNext();
      }
      ?>

      <!-- <div class="espaciointernotabla">
      <div class="d-flex align-items-center">
        <p class="morado mb-0"><strong>Ver más informes</strong></p>
        <div class="btn-circulo-solido btn-circulo-solido-morado">
          <button role="button">
            <i class="icon i-ver-mas"></i>
          </button>
        </div>
      </div>
    </div> -->
    </div><!-- 80% =======-->
  </div>
</section>
<!--<div class="b-height60"></div>

<section id="directorio1"> ==== Inicio seccion oculta directorio + completo asohofrucol========
  <div class="container">
    <div class="b-width80 box-center">
      <a id="directorio"></a>
      <div class="row align-items-center">
        <div class="col-sm-8">
          <div class="intitulo middle">
            <img src="assets/img/ley-t/rip.png" class="img-fluid">
            <h2 class="morado"><?php $rssql->MoveNext();
                                echo $rssql->fields["titulo"]; ?></h2>
          </div>
        </div>
        <div class="col-sm-4">
          <img src="<?php echo $rssql->fields["img"]; ?>" class="img-fluid box-center">
        </div>
      </div>
      <div class="b-height15"></div>
    </div>
  </div>
</section>
<div class="b-height45"></div>

<section>
  <div class="container">
    <div class="b-width80 box-center">
      <div class="copt">


        <?php $w = 0;
        while (!$directorios->EOF) { ?>
          <div class="c-coll collTnt <?php if ($w == 0) {
                                        echo "bordertop";
                                      } else {
                                        echo "collTnt-naranja";
                                      } ?>">
            <div class="row sinespa">
              <div class="col-sm-11 col-10 align-self-center sinespa">
                <span class="textgrandcollp morado t-r">
                  <img src="assets/img/ley-t/flechita-morada.png" class="img-fluid">
                  <?php echo utf8_encode($directorios->fields["nombre"]); ?>
                </span>
              </div>
              <div class="col-1 align-self-center">
                <div class="btn-circulo btn-circulo-masmenos btn-circulo-morado">
                  <button role="button" class="btn-coll" data-targetcoll="btnley-t<?php echo $directorios->fields["id"]; ?>"></button>
                </div>
              </div>
            </div>
            <div id="btnley-t<?php echo $directorios->fields["id"]; ?>" class="contenido mostrarInt" style="visibility: visible;">
              <div class="b-height15"></div>
              <div class="b-width95 mgley-t box-junta">
                <div class="row">
                  <div class="col-sm-5">
                    <p class="teleyt"><strong class="morado">Departamento y ciudad de nacimiento:</strong> <?php echo utf8_encode($directorios->fields["departamento"]); ?></p>
                  </div>
                  <div class="col-sm-7">
                    <p class="teleyt"><strong class="morado">Formación académica:</strong> <?php echo utf8_encode($directorios->fields["formacion"]); ?></p>
                  </div>
                  <div class="col-sm-5">
                    <p class="teleyt"><strong class="morado">Cargo:</strong> <?php echo utf8_encode($directorios->fields["cargo"]); ?></p>
                  </div>
                  <div class="col-sm-7">
                    <p class="teleyt"><strong class="morado">Dependencia:</strong> <?php echo utf8_encode($directorios->fields["dependencia"]); ?></p>
                  </div>
                  <div class="col-sm-5">
                    <p class="teleyt"><strong class="morado">Teléfono:</strong> <?php echo $directorios->fields["telefono"]; ?></p>
                  </div>
                  <div class="col-sm-7">
                    <p class="teleyt"><strong class="morado">Correo:</strong> <?php echo $directorios->fields["email"]; ?></p>
                  </div>
                  <div class="col-sm-5">
                    <p class="teleyt"><strong class="morado">Escala salarial:</strong> <?php echo $directorios->fields["salarial"]; ?></p>
                  </div>
                  <div class="col-sm-12">
                    <div class="row sinespa">
                      <div class="col-sm-3 sinespa">
                        <p class="teleyt"><strong class="morado">Experiencia Laboral y profesional: </strong></p>
                      </div>
                      <div class="col-sm-8 sinespa">
                        <p class="teleyt"> <?php echo utf8_encode($directorios->fields["experiencia"]); ?> </p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

        <?php $directorios->MoveNext();
        } ?>


      </div>
      <br>
      <br>
      <?php if ($total_paginasdir > 1) { ?>


        <nav aria-label="Page navigation example">
          <ul class="pagination justify-content-center pbiblio">
            <li class="pagt">
              <a style="border: 1px solid #8c6dff !important;color: #8c6dff !important;" href="leyes?paginalib=<?php echo $paginalib - 1; ?>#directorio1" aria-label="Previous">
                <span aria-hidden="true">&laquo;</span>
              </a>
            </li>



            <?php
            //muestro los distintos índices de las páginas, si es que hay varias páginas

            for ($i = 1; $i <= $total_paginasdir; $i++) {
              if ($paginalib == $i) {
                //si muestro el índice de la página actual, no coloco enlace
            ?>
                <li class="pagt"><a style="border: 1px solid #8c6dff !important;color: #fff;background-color:#8c6dff;" href="#"><?php echo $i; ?></a></li>
              <?php
              } else {
              ?>
                <li class="pagt"><a style="border: 1px solid #8c6dff !important;color: #8c6dff !important;" href="leyes?paginalib=<?php echo $i; ?>#directorio1"><?php echo $i; ?></a></li>
            <?php
              }
              //si el índice no corresponde con la página mostrada actualmente, coloco el enlace para ir a esa página


            }


            ?>

            <li class="pagt">
              <a style="border: 1px solid #8c6dff !important;color: #8c6dff !important;" href="leyes?paginalib=<?php echo $paginalib + 1; ?>#directorio1" aria-label="Next">
                <span aria-hidden="true">&raquo;</span>
              </a>
            </li>
          </ul>
        </nav>


      <?php }  ?>




      <!-- <div class="espaciointernotabla">
        <div class="d-flex align-items-center">
          <p class="morado mb-0"><strong>Ver más informes</strong></p>
          <div class="btn-circulo-solido btn-circulo-solido-morado">
            <button role="button">
              <i class="icon i-ver-mas"></i>
            </button>
          </div>
        </div>
      </div> -->
    </div>
  </div>
</section><!--===Fin seccion oculta directorio + completo asohofrucol===-->

<section class="cont-int">
  <div class="b-height60"></div>
  <a id="manual"></a>
  <div class="b-height15 mobil"></div>
  <img src="<?php $rssql->MoveNext();
            echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid imgfull mobil">
  <div class="container">
    <div class="b-width80 box-center">
      <div class="b-height45"></div>
      <div class="row">
        <div class="col-sm-7">
          <div class="intitulo middle">
            <img src="assets/img/ley-t/mfa.png" class="img-fluid">
            <h2 class="morado"><?php echo $rssql->fields["titulo"]; ?></h2>
          </div>
          <div class="b-height15"></div>
          <div class="margen-ley-t b-width60">
            <p class="textparrafo">
              <?php echo $rssql->fields["subtitulo"]; ?>
            </p>
            <br>
            <div class="box-center">
              <p class="bloquederecho">Descargue nuestro reporte</p>
              <div class="d-flex justify-content-around">
                <div class="c-btnagrandar d-flex align-items-center">
                  <p class="morado">Aquí</p>
                  <div class="btn-circulo btn-circulo-morado">
                    <a target="_blank" href="<?php $archivosgenerales->MoveNext();
                                              echo $archivosgenerales->fields["archivo"]; ?>">
                      <i class="icon i-arrow-short-down"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-sm-5 sinmgMobil">
          <div class="imgprograma-comercio" style="position: relative;">
            <img src="assets/img/ley-t/GrupB.png" class="imgqsback3">
            <div class="b-width90 box-center">
              <img src="<?php echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid imgfull pc">
            </div>
          </div>
        </div>
      </div>
    </div><!-- 80% =======-->
  </div><!-- fin container =======-->
</section>
<div class="b-height60"></div>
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
  <div class="b-height60"></div><?php // antes este espaciador quedaba sin cerrar y envolvía el banner de Afíliese: 30-60 px de margen alrededor (ajuste Ekon 7 footer 5) ?>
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
        <a target="_blank" href="<?php echo $banners->fields["vinculo"];  ?>"> <img src="<?php echo $banners->fields["img"]; ?>" title="<?php echo $banners->fields["alt1"]; ?>" alt="<?php echo $banners->fields["alt1"]; ?>" class="back-imgboot"></a>
      <?php } ?>
    </div>
  </div>
</section>
<div class="clearfix"></div>
<script>
(function(){
  var tabs=document.querySelectorAll('.menuInt .menumorado');
  if(!tabs.length) return;
  function activar(id){
    tabs.forEach(function(t){
      t.classList.toggle('activeMenumorado', t.getAttribute('href')==='#'+id);
    });
  }
  tabs.forEach(function(t){
    t.addEventListener('click', function(){ activar(t.getAttribute('href').slice(1)); });
  });
  var secs=['reporte','informacion','manual'].map(function(id){return document.getElementById(id);}).filter(Boolean);
  function alScroll(){
    var linea=window.innerHeight*0.35;
    var actual=secs[0]&&secs[0].id;
    secs.forEach(function(s){
      if(s.getBoundingClientRect().top<=linea) actual=s.id;
    });
    if(actual) activar(actual);
  }
  window.addEventListener('scroll', alScroll, {passive:true});
  alScroll();
  var barra=document.querySelector('.menuInt');
  if(barra){
    var ancla=document.createElement('div');
    barra.parentNode.insertBefore(ancla, barra);
    var ALTO_HEADER=window.innerWidth<1200?118:96;
    function fijar(){
      if(ancla.getBoundingClientRect().top<=ALTO_HEADER){
        barra.style.position='fixed';
        barra.style.top=ALTO_HEADER+'px';
        barra.style.left='0';
        barra.style.right='0';
        barra.style.zIndex='100';
        barra.style.background='#fff';
        ancla.style.height=barra.offsetHeight+'px';
      } else {
        barra.style.position='';
        barra.style.top='';
        ancla.style.height='0';
      }
    }
    window.addEventListener('scroll', fijar, {passive:true});
    fijar();
  }
})();
</script>
