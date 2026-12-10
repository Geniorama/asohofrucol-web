<?php
$banners = $db->Execute("SELECT * FROM bannersHome WHERE seccion=5");
$rssql = $db->Execute("SELECT * FROM contenidos WHERE seccion=5");
$rssqlnuevo = $db->Execute("SELECT * FROM contenidos WHERE seccion=5 AND estado=1 AND nuevocontenido=1");
$marcolegals = $db->Execute("SELECT * FROM marcolegals WHERE estado=1 ORDER BY orden ASC");
$juntadirecta = $db->Execute("SELECT * FROM juntadirectivanacionals WHERE seccion=5 AND estado=1 ORDER BY orden ASC");
$formatos = $db->Execute("SELECT * FROM formatos WHERE estado=1 ORDER BY orden ASC");
$estadisticas = $db->Execute("SELECT * FROM estadisticas ORDER BY ano DESC");
$where="WHERE 1=1 ";
if(isset($_POST["anocurso"]) && $_POST["anocurso"]>0){
$where.=" AND ano=".$_POST["anocurso"];	
	
}
$inversiones = $db->Execute("SELECT * FROM inversiones ".$where." ORDER BY ano DESC");
$inversionesf = $db->Execute("SELECT id,ano FROM inversiones ORDER BY ano DESC");
?>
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
<meta name="description" content="El Fondo Nacional de Fomento Hortifrutícola –FNFH cofinancia planes, programas y proyectos para el mejoramiento y competitividad del subsector hortifrutícola, bajo los lineamientos establecidos en la Ley 118 de 1994.">
    <meta name="keywords" content="FNFH,Fomento Hortifrutícola,Marco Legal,Junta Directiva,Inversión,Estadísticas del Sector">

<!-- fnfh -->
<section class="bloq-sup">
  <div class="b-height30"></div>
  <div class="box-titulo">
    <div class="container">
      <div class="b-width85 box-center">
        <div class="row ttGrand">
          <div class="col-sm-6">
            <div class="row">
              <div class="col-4 col-md-4 align-self-center rectborder">
                <img src="<?php echo $rssql->fields["img"]; ?>"  title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>"  class="img-fluid">
              </div>
              <div class="col-8 col-md-8 align-self-center">
                <h2 class="col3"><?php echo $rssql->fields["titulo"]; ?></h2>
              </div>
            </div>
			  <div id="gif-container" style="display:none">
  <img src="FNFH.gif" alt="GIF">
</div>
          </div>
          <div class="col-sm-6 align-self-center">
            <p><?php echo $rssql->fields["subtitulo"]; ?></p>
          </div>
        </div>
      </div><!-- 85% =======-->
    </div><!-- fin container =======-->
  </div>
  <div class="b-height30"></div>
  <?php if ($banners->fields["estado"] == 1) { ?>
    <a target="_blank" href="<?php echo $banners->fields["vinculo"];  ?>"><img src="<?php echo $banners->fields["img"]; ?>"  title="<?php echo $banners->fields["alt1"]; ?>" alt="<?php echo $banners->fields["alt1"]; ?>"  class="d-none d-md-block w-100"></a>
    <a target="_blank" href="<?php echo $banners->fields["vinculo"];  ?>"><img src="<?php echo $banners->fields["img"]; ?>" title="<?php echo $banners->fields["alt1"]; ?>" alt="<?php echo $banners->fields["alt1"]; ?>"  class="d-md-none w-100"></a>
  <?php } ?>
</section>
<!-- menu -->
<section class="menuInt menuInt-nar">
  <div class="container-fluid sinespa">
    <div class="row" style="--bs-gutter-x: 0rem !important;">
      <div class="col-6 col-sm sinespa">
        <a class="submenuint nar item1 activeMenuItem" href="#quees">
          Qué es FNFH
        </a>
      </div>
      <div class="col-6 col-sm sinespa">
        <a class="submenuint nar item2" href="#marcolegal">
          Marco Legal
        </a>
      </div>
      <div class="col-6 col-sm sinespa">
        <a class="submenuint nar item3" href="#juntadirectiva">
          Junta Directiva del Fondo Nacional
        </a>
      </div>
      <div class="col-6 col-sm sinespa">
        <a class="submenuint nar item4" href="#porque">
          ¿Por qué Asohofrucol Administra el FNFH?
        </a>
      </div>
      <div class="col-6 col-sm sinespa">
        <a class="submenuint nar item5 " href="#formatos">
          Formatos de solicitudes al FNFH
        </a>
      </div>
      <div class="col-6 col-sm sinespa">
        <a class="submenuint nar item6" href="#inversion">
          Inversión
        </a>
      </div>
      <div class="col-6 col-sm sinespa">
        <a class="submenuint nar item6" href="#estadisticas">
          Estadísticas del Sector
        </a>
      </div>
    </div>
  </div><!-- fin container =======-->
</section>
<!-- titulo -->
<section class="titulos">
  <a id="quees"></a>
  <div class="b-height60"></div>
  <div class="container">
    <div class="b-width80 box-center">
      <!-- titulo -->
      <div class="intitulo middle">
        <img src="assets/img/fnfh/tituIo01.png" class="img-fluid">
        <div class="texto">
          <h2 class="col3"><?php $rssql->MoveNext();
                            echo $rssql->fields["titulo"]; ?></h2>
          <h3 class="mt-4"><?php echo $rssql->fields["subtitulo"]; ?></h3>
        </div>
        <div class="row">
          <div class="col-12 col-sm-6">
            <!-- que es el fondo -->
            <div>
              <div class="b-height10"></div>
              <!-- boton ingles/español mostaza -->
              <ul class="c-idioma d-flex nav proycidioma esp" id="fnfh-tab" role="tablist">
                <li class="nav-item btn-circulo btn-circulo-idioma btn-circulo-idioma-mostaza" role="presentation">
                  <button role="button" class="inglesEspanol active" id="fnfh-01-esp-tab" data-toggle="pill" href="#fnfh-01-esp" aria-controls="fnfh-01-esp" aria-selected="true" data-targetidioma="esp">
                    <i class="icon i-esp"></i>
                  </button>
                </li>
                <li class="btn-circulo btn-circulo-idioma btn-circulo-idioma-mostaza" role="presentation">
                  <button role="button" class="inglesEspanol" id="fnfh-01-eng-tab" data-toggle="pill" href="#fnfh-01-eng" aria-controls="fnfh-01-eng" aria-selected="false" data-targetidioma="eng">
                    <i class="icon i-eng"></i>
                  </button>
                </li>
              </ul>
              <div class="b-height10"></div>
              <!-- texto ingles/español -->
              <div class="tab-content" id="fnfh-tabContent" style="border: 0;">
                <div class="tab-pane fade active show" id="fnfh-01-esp" role="tabpanel" aria-labelledby="fnfh-01-esp-tab">
                  <?php echo $rssql->fields["texto1"]; ?>
                </div>
                <div class="tab-pane fade" id="fnfh-01-eng" role="tabpanel" aria-labelledby="fnfh-01-eng-tab">
                  <?php echo $rssql->fields["texto1en"]; ?>
                </div>
              </div>
            </div>
            <div class="b-height30"></div>
            <!-- que es la cuota -->
            <div>
              <div class="subtInt">
                <h2 class="ml-0"><?php $rssql->MoveNext();
                                  echo $rssql->fields["titulo"]; ?></h2>
                <div class="b-height10"></div>
                <h3 class="pl-0"><?php echo $rssql->fields["subtitulo"]; ?></h3>
                <span class="lineInt naranja1"></span>
              </div>
              <div class="b-height10"></div>
              <!-- boton ingles/español mostaza -->
              <ul class="c-idioma d-flex nav proycidioma esp" id="fnfh-tab" role="tablist">
                <li class="nav-item btn-circulo btn-circulo-idioma btn-circulo-idioma-mostaza" role="presentation">
                  <button role="button" class="inglesEspanol active" id="fnfh-02-esp-tab" data-toggle="pill" href="#fnfh-02-esp" aria-controls="fnfh-02-esp" aria-selected="true" data-targetidioma="esp">
                    <i class="icon i-esp"></i>
                  </button>
                </li>
                <li class="btn-circulo btn-circulo-idioma btn-circulo-idioma-mostaza" role="presentation">
                  <button role="button" class="inglesEspanol" id="fnfh-02-eng-tab" data-toggle="pill" href="#fnfh-02-eng" aria-controls="fnfh-02-eng" aria-selected="false" data-targetidioma="eng">
                    <i class="icon i-eng"></i>
                  </button>
                </li>
              </ul>
              <div class="b-height10"></div>
              <!-- texto ingles/español -->
              <div class="tab-content" id="fnfh-tabContent" style="border: 0;">
                <div class="tab-pane fade active show" id="fnfh-02-esp" role="tabpanel" aria-labelledby="fnfh-02-esp-tab">
                  <?php echo $rssql->fields["texto1"]; ?> </div>
                <div class="tab-pane fade" id="fnfh-02-eng" role="tabpanel" aria-labelledby="fnfh-02-eng-tab">
                  <?php echo $rssql->fields["texto1en"]; ?> </div>
              </div>
            </div>
          </div>
          <div class="col-12 col-sm-6">
            <!-- imagen -->
            <div class="c-image d-flex justify-content-center align-items-center h-100">
              <img src="<?php echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid">
              <img src="assets/img/fnfh/decoration01.png" class="img-fluid decoration decoration-bottom">
            </div>
          </div>
        </div>
      </div>
    </div><!-- 80% =======-->
  </div><!-- fin container =======-->
  <div class="b-height60"></div>
</section>
<!-- contribucion --->
<section class="cont-int">
  <div class="container">
    <div class="b-width80 box-center">
      <div class="row">
        <div class="col-sm-6">
          <div class="subtInt">
            <h2><?php $rssql->MoveNext();
                echo $rssql->fields["titulo"]; ?></h2>
            <div class="b-height10"></div>
            <span class="lineInt naranja1"></span>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-sm-6">
          <div class="b-height10"></div>
          <?php echo $rssql->fields["texto1"]; ?>
        </div>
        <div class="col-sm-6">
          <div class="b-height10"></div>
          <?php echo $rssql->fields["texto2"]; ?>
        </div>
      </div>
    </div><!-- 80% =======-->
  </div><!-- fin container =======-->
  <div class="b-height60"></div>
</section>
<!-- marco legal -->
<section>
  <a id="marcolegal"></a>
  <div class="container">
    <div class="b-width80 box-center">
      <div class="intitulo middle">
        <img src="assets/img/fnfh/titulo02.png" class="img-fluid">
        <div class="texto pt-md-3">
          <!-- -->
          <div class="row">
            <div class="col-sm-6">
              <div class="b-height10"></div>
              <h2 class="col3"><?php $rssql->MoveNext();
                                echo $rssql->fields["titulo"]; ?></h2>
            </div>
            <div class="col-sm-6">
              <div class="b-height10"></div>
              <p class="textparrafo">
                <?php echo $rssql->fields["subtitulo"]; ?>
              </p>
            </div>
          </div>
        </div>
      </div>
      <div class="b-height30"></div>
      <!-- colapsables -->
      <div>

        <?php $s = 0;
        while (!$marcolegals->EOF) { ?>

          <div class="c-coll collTnt collTnt-naranja <?php if ($s == 0) {
                                                        echo "bordertop";
                                                      } ?>">
            <div class="row align-items-center sinespa">
              <div class="col-2 col-sm-1 sinespa">
                <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid mb-2">
                <span><?php echo $marcolegals->fields["orden"]; ?></span>
              </div>
              <div class="col-8 col-sm-10 sinespa">
                <p><strong><?php echo $marcolegals->fields["titulo"]; ?></strong></p>
              </div>
              <div class="col-2 col-sm-1 sinespa">
                <div class="btn-circulo btn-circulo-mostaza">
                  <a target="_blank" href="<?php if ($marcolegals->fields["vinculo"] != "") {
                                              echo $marcolegals->fields["vinculo"];
                                            } else {
                                              echo $marcolegals->fields["archivo"];
                                            } ?>" download>
                    <i class="icon i-arrow-short-down"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        <?php $s++;
          $marcolegals->MoveNext();
        } ?>
      </div>
    </div><!-- 80% =======-->
  </div><!-- fin container =======-->
  <div class="b-height60"></div>
</section>
<!-- junta directiva -->
<section>
  <a id="juntadirectiva"></a>
  <div class="container">
    <div class="b-width80 box-center">
      <div class="row align-items-center">
        <div class="col-sm-6">
          <div class="intitulo middle">
            <img src="assets/img/fnfh/titulo03.png" class="img-fluid">
            <div class="texto">
              <h2 class="col3">Junta Directiva</h2>
            </div>
          </div>
        </div>
        <div class="col-sm-6">
          <img src="assets/img/fnfh/junta-directiva.png" class="img-fluid">
        </div>
      </div>
      <div class="b-height45"></div>
      <div class="c-tabla table-responsive-sm">
        <table>
          <tbody>

            <?php while (!$juntadirecta->EOF) { ?>
              <tr>
                <td class="">
                  <div class="">
                    <h5>
                      <img src="assets/img/fnfh/bullet.png" class="img-fluid">
                      <strong><?php echo $juntadirecta->fields["nombre"]; ?></strong>
                    </h5>
                  </div>
                </td>
                <td>
                  <p class="mb-0">
                    <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid">
                    <strong class="pl-1"><?php echo $juntadirecta->fields["cargo"]; ?></strong>
                  </p>
                  <!--  <p class="pl-4"> <span> Min. Agricultura y Desarrollo Rural </span></p> -->
                </td>
                <td>
                  <div class="mb-0 c-email">
                    <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid">
                    <p>
                      <strong class="col3 pl-1">Email: </strong>
                      <span><?php echo $juntadirecta->fields["email"]; ?></span>
                    </p>
                  </div>
                  <p class="mb-0 pl-4"><strong class="col3">Ciudad: </strong><span><?php echo $juntadirecta->fields["ciudad"]; ?></span></p>
                  <p class="mb-0 pl-4"><strong class="col3">Departamento: </strong><span><?php echo $juntadirecta->fields["departamento"]; ?></span></p>
                </td>
              </tr>
            <?php $juntadirecta->MoveNext();
            } ?>

          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="b-height60"></div>
</section>
<!-- por que -->
<section class="titulos">
  <a id="porque"></a>
  <div class="container">
    <div class="b-width80 box-center">
      <!-- titulo -->
      <div class="intitulo middle">
        <img src="assets/img/fnfh/titulo04.png" class="img-fluid">
        <div class="texto">
          <h2 class="col3"><?php $rssql->MoveNext();
                            echo $rssql->fields["titulo"]; ?> </h2>
          <h3 class="mt-4"><?php echo $rssql->fields["subtitulo"]; ?></h3>
        </div>
        <div class="b-height30"></div>
      </div>
      <!-- -->
      <div class="row">
        <div class="col-12 col-sm-5 sinespa">
          <!-- boton ingles/español mostaza -->
          <ul class="c-idioma d-flex nav proycidioma esp" id="fnfh-tab" role="tablist">
            <li class="nav-item btn-circulo btn-circulo-idioma btn-circulo-idioma-mostaza" role="presentation">
              <button role="button" class="inglesEspanol active" id="fnfh-03-esp-tab" data-toggle="pill" href="#fnfh-03-esp" aria-controls="fnfh-03-esp" aria-selected="true" data-targetidioma="esp">
                <i class="icon i-esp"></i>
              </button>
            </li>
            <li class="btn-circulo btn-circulo-idioma btn-circulo-idioma-mostaza" role="presentation">
              <button role="button" class="inglesEspanol" id="fnfh-03-eng-tab" data-toggle="pill" href="#fnfh-03-eng" aria-controls="fnfh-03-eng" aria-selected="false" data-targetidioma="eng">
                <i class="icon i-eng"></i>
              </button>
            </li>
          </ul>
          <div class="b-height10"></div>
          <!-- texto ingles/español -->
          <div class="tab-content" id="fnfh-tabContent" style="border: 0;">
            <div class="tab-pane fade active show" id="fnfh-03-esp" role="tabpanel" aria-labelledby="fnfh-03-esp-tab">
              <?php echo $rssql->fields["texto1"]; ?> </div>
            <div class="tab-pane fade" id="fnfh-03-eng" role="tabpanel" aria-labelledby="fnfh-03-eng-tab">
              <?php echo $rssql->fields["texto1en"]; ?> </div>
          </div>
        </div>
        <div class="col-12 col-sm-7">
          <div class="c-image">
            <img src="assets/img/fnfh/mujer-flores.jpg" class="img-fluid">
            <img src="assets/img/fnfh/decoration02.png" class="img-fluid decoration decoration-top">
          </div>
        </div>
      </div>
    </div><!-- 80% =======-->
  </div><!-- fin container =======-->
  <div class="b-height60"></div>
</section>
<!-- formatos -->
<section class="bg-light-blue">
  <a id="formatos"></a>
  <div class="b-height60"></div>
  <div class="container">
    <div class="b-width80 box-center">
      <div class="intitulo middle">
        <img src="assets/img/fnfh/titulo05.png" class="img-fluid">
        <div class="texto pt-md-3">
          <!-- -->
          <div class="row">
            <div class="col-sm-6">
              <h2 class="col3"><?php $rssql->MoveNext();
                                echo $rssql->fields["titulo"]; ?></h2>
            </div>
            <div class="col-sm-6">
              <div class="b-height10"></div>
              <p class="textparrafo">
                <?php echo $rssql->fields["subtitulo"]; ?> </p>
            </div>
          </div>
        </div>
      </div>
      <div class="b-height30"></div>
      <!-- colapsables -->
      <div>


        <?php $w = 0;
        while (!$formatos->EOF) {


          if ($formatos->fields["tipo"] == 0) {
        ?>
            <div class="c-coll collTnt collTnt-naranja <?php if ($w == 0) {
                                                          echo "bordertop";
                                                        } ?>">
              <div class="row align-items-center sinespa">
                <div class="col-2 col-sm-1 align-self-center sinespa">
                  <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid mb-2">
                  <span>1</span>
                </div>
                <div class="col-8 col-sm-10 align-self-center sinespa">
                  <p><strong><?php echo $formatos->fields["titulo"]; ?></strong></p>
                </div>
                <div class="col-2 col-sm-1 align-self-center sinespa">
                  <div class="btn-circulo btn-circulo-masmenos btn-circulo-mostaza">
                    <button role="button" class="btn-coll" data-targetcoll="botonplus1"></button>
                  </div>
                </div>
              </div>
              <div id="botonplus1" class="contenido mostrarInt" style="visibility: visible;">
                <div class="b-height15"></div>
                <div class="ml-4">

                  <?php for ($i = 1; $i < 11; $i++) {

                    if ($formatos->fields["archivo" . $i] != "") {
                      $nombre1 = explode("/", $formatos->fields["archivo" . $i]);
                  ?>

                      <div class="row align-items-center sinespa">
                        <div class="col-10 col-sm-10 align-self-center sinespa">
                          <p><strong> <?php echo $nombre1[3]; ?></strong></p>
                        </div>
                        <div class="col-2 col-sm-1 align-self-center sinespa">
                          <div class="btn-circulo btn-circulo-mostaza">
                            <a target="_blank" href="<?php echo $formatos->fields["archivo" . $i]; ?>" download>
                              <i class="icon i-arrow-short-down"></i>
                            </a>
                          </div>
                        </div>
                      </div>

                  <?php }
                  } ?>
                </div>
              </div>
            </div>

          <?php }

          if ($formatos->fields["tipo"] == 1) {
          ?>
            <div class="c-coll collTnt collTnt-naranja">
              <div class="row align-items-center sinespa">
                <div class="col-2 col-sm-1 align-self-center sinespa">
                  <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid mb-2">
                  <span>1</span>
                </div>
                <div class="col-8 col-sm-10 align-self-center sinespa">
                  <p><strong><?php echo $formatos->fields["titulo"]; ?></strong></p>
                </div>
                <div class="col-2 col-sm-1 align-self-center sinespa">
                  <div class="btn-circulo btn-circulo-mostaza">
                    <a target="_blank" href="<?php echo $formatos->fields["archivo"]; ?>" download>
                      <i class="icon i-arrow-short-down"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
        <?php }
          $w++;
          $formatos->MoveNext();
        } ?>
      </div>
    </div><!-- 80% =======-->
  </div><!-- fin container =======-->
  <div class="b-height60"></div>
</section>
<div class="b-height30"></div>
<!-- inversion -->
<section>
  <a id="inversion"></a>
  <div class="container">
    <div class="b-width80 box-center">
      <div class="row align-items-center">
        <div class="col-sm-6">
          <div class="intitulo middle">
            <img src="assets/img/fnfh/titulo06.png" class="img-fluid">
            <h2 class="col3"><?php $rssql->MoveNext();
                              echo $rssql->fields["titulo"]; ?></h2>
          </div>
        </div>
        <div class="col-sm-6">
          <img src="<?php echo $rssql->fields["img"]; ?>" title="<?php echo $rssql->fields["alt1"]; ?>" alt="<?php echo $rssql->fields["alt1"]; ?>" class="img-fluid">
        </div>
      </div>
      <!-- -->
      <div class="row">
        <div class="col-12 col-sm-6 col-md-4">
		<form name="formulario1" id="form1" method="POST" action="fnfh#form1"> 
		<H1>Proyectos <select name="anocurso" onchange="this.form.submit()"><?php while (!$inversionesf->EOF) { ?><option <?php if($inversionesf->fields["ano"]==$_POST["anocurso"]){ echo "selected";} ?> value="<?php echo $inversionesf->fields["ano"]; ?>"><?php echo $inversionesf->fields["ano"]; ?></option><?php $inversionesf->MoveNext(); } ?></select></H1>
          <!--<img src="assets/img/fnfh/proyectos-2019.svg" class="img-fluid">-->
		  </form>
        </div>
      </div>
    </div>
  </div>
  <div class="b-height30"></div>
</section>
<!-- tap -->
<section>
  <div class="">
    <div class="l-tap">
      <div class="container">
        <ul class="nav datos-inversion datos-infograficos" id="myTab" role="tablist">
          <li class="" role="presentation">
            <a class="txt-red active" id="ejecucion-tab" data-toggle="tab" href="#ejecucion" role="tab" aria-controls="ejecucion" aria-selected="true">
              <img src="assets/img/fnfh/resultado-ejecucion.svg" class="img-fluid">
              <strong class="title-menu">Resultados de Ejecución FNFH</strong>
            </a>
          </li>
          <li class="" role="presentation">
            <a class="txt-green" id="tecnologico-tab" data-toggle="tab" href="#tecnologico" role="tab" aria-controls="tecnologico" aria-selected="false">
              <img src="assets/img/fnfh/resultados-desarrollo.svg" class="img-fluid">
              <strong class="title-menu">Resultados Desarrollo Tecnológico</strong>
            </a>
          </li>
          <li class="" role="presentation">
            <a class="txt-amarillo" id="mercadeo-tab" data-toggle="tab" href="#mercadeo" role="tab" aria-controls="mercadeo" aria-selected="false">
              <img src="assets/img/fnfh/mercadeo-comercializacion.svg" class="img-fluid">
              <strong class="title-menu">Mercadeo y Comercialización</strong>
            </a>
          </li>
          <li class="" role="presentation">
            <a class="txt-mostaza" id="informacion-tab" data-toggle="tab" href="#informacion" role="tab" aria-controls="informacion" aria-selected="false">
              <img src="assets/img/fnfh/area-economica.svg" class="img-fluid">
              <strong class="title-menu">Área Económica y Difusión de Información</strong>
            </a>
          </li>
        </ul>
        <!-- R11: selector tipo carrusel para celulares (usa las mismas pestañas de arriba) -->
        <div class="as-tab-selector" id="asTabSelector" aria-label="Categorías de proyectos">
          <button type="button" class="as-tab-prev" aria-label="Categoría anterior">&#8249;</button>
          <div class="as-tab-actual" aria-live="polite"></div>
          <button type="button" class="as-tab-next" aria-label="Categoría siguiente">&#8250;</button>
          <div class="as-tab-dots" role="tablist"></div>
        </div>
        <script>
        (function () {
          var selector = document.getElementById('asTabSelector');
          var tabs = Array.prototype.slice.call(document.querySelectorAll('#myTab a[role="tab"]'));
          if (!selector || !tabs.length) return;
          var actual = 0;
          tabs.forEach(function (t, i) { if (t.classList.contains('active')) actual = i; });
          var caja = selector.querySelector('.as-tab-actual');
          var dots = selector.querySelector('.as-tab-dots');
          tabs.forEach(function (t, i) {
            var d = document.createElement('button');
            d.type = 'button';
            d.setAttribute('role', 'tab');
            d.setAttribute('aria-label', t.textContent.trim());
            d.className = t.className.replace(/\bactive\b/, '').trim();
            d.addEventListener('click', function () { ir(i); });
            dots.appendChild(d);
          });
          function pintar() {
            var t = tabs[actual], img = t.querySelector('img');
            caja.className = 'as-tab-actual ' + t.className.replace(/\bactive\b/, '').trim();
            caja.innerHTML = '';
            if (img) { var copia = img.cloneNode(); copia.alt = ''; caja.appendChild(copia); }
            var nombre = document.createElement('strong');
            nombre.textContent = t.textContent.trim();
            caja.appendChild(nombre);
            Array.prototype.forEach.call(dots.children, function (d, i) {
              d.classList.toggle('activo', i === actual);
              d.setAttribute('aria-selected', i === actual ? 'true' : 'false');
            });
          }
          function ir(i) {
            actual = (i + tabs.length) % tabs.length;
            tabs[actual].click(); // reutiliza el cambio de pestaña existente
            pintar();
          }
          selector.querySelector('.as-tab-prev').addEventListener('click', function () { ir(actual - 1); });
          selector.querySelector('.as-tab-next').addEventListener('click', function () { ir(actual + 1); });
          tabs.forEach(function (t, i) { t.addEventListener('click', function () { actual = i; pintar(); }); });
          pintar();
        })();
        </script>
      </div>
      <div class="tab-content bg-light-blue" id="myTabContent">
        <!-- Resultados de Ejecución FNFH -->
        <div class="tab-pane fade show active" id="ejecucion" role="tabpanel" aria-labelledby="ejecucion-tab">
          <div class="container">
            <div class="b-height30"></div>
            <div class="row justify-content-center b-bottom-red">
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/resultado-ejecucion/1-numero-proyectos.svg" class="img-fluid">
                  <h4>Número de Proyectos</h4>
                  <h3 class="txt-red txt-big"><?php echo $inversiones->fields["numProyectosAsofrucol"]+$inversiones->fields["numProyectosOtros"]; ?></h3>
                </div>
              </div>
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/resultado-ejecucion/2-asohofrucol.svg" class="img-fluid">
                  <h4>Asohofrucol</h4>
                  <h3 class="txt-red txt-big"><?php echo $inversiones->fields["numProyectosAsofrucol"]; ?></h3>
                </div>
              </div>
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/resultado-ejecucion/3-otros.svg" class="img-fluid">
                  <h4>Otros</h4>
                  <h3 class="txt-red txt-big"><?php echo $inversiones->fields["numProyectosOtros"]; ?></h3>
                </div>
              </div>
            </div>
            <div class="row b-bottom-red">
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/resultado-ejecucion/4-area-intervenida.svg" class="img-fluid">
                  <h3 class="txt-red txt-big"><?php echo number_format($inversiones->fields["areaIntervenidaha"],0,",",".");  ?></h3>
                  <h4>Área intervenida ha</h4>
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/resultado-ejecucion/5-beneficiarios.svg" class="img-fluid">
                  <h3 class="txt-red txt-big"><?php echo number_format($inversiones->fields["beneficiarios"],0,",",".");  ?></h3>
                  <h4>Beneficiarios</h4>
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/resultado-ejecucion/6-municipios.svg" class="img-fluid">
                  <h3 class="txt-red txt-big"><?php echo number_format($inversiones->fields["municipios"],0,",",".");  ?></h3>
                  <h4>Municipios</h4>
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/resultado-ejecucion/7-departamentos.svg" class="img-fluid">
                  <h3 class="txt-red txt-big"><?php echo $inversiones->fields["departamentos"]; ?></h3>
                  <h4>Departamentos</h4>
                </div>
              </div>
            </div>
            <div class="b-height15"></div>
            <h4 class="c-title c-title-red c-title-leaves">
              <strong>
                <img src="assets/img/fnfh/leaves-red.png" class="img-fluid">
                Valor de los proyectos (millones de pesos)
              </strong>
            </h4>
            <div class="b-height15"></div>
            <div class="row b-bottom-red">
              <div class="col-12 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/resultado-ejecucion/8-fnfh.svg" class="img-fluid">
                  <h4>FNFH</h4>
                  <h3 class="txt-red txt-big mb-1">$<?php echo number_format($inversiones->fields["valorfnfh"],0,",","."); ?></h3>
                  <h3 class="txt-red txt-big">100%</h3>
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/resultado-ejecucion/9-otros.svg" class="img-fluid">
                  <h4>Otros</h4>
                  <h3 class="txt-red txt-big">$<?php echo number_format($inversiones->fields["valorotros"],0,",","."); ?></h3>
                  <h3 class="txt-red txt-big"></h3>
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/resultado-ejecucion/10-total-proyectos.svg" class="img-fluid">
                  <h4>Total proyectos</h4>
                  <h3 class="txt-red txt-big">$<?php echo number_format($inversiones->fields["valorotros"]+$inversiones->fields["valorfnfh"],0,",","."); ?></h3>
                </div>
              </div>
            </div>
            <div class="b-height15"></div>
            <h4 class="c-title c-title-red c-title-leaves">
              <strong>
                <img src="assets/img/fnfh/leaves-red.png" class="img-fluid">
                Objetivos del FNFH
              </strong>
            </h4>
            <div class="b-height15"></div>
            <div class="row b-bottom-black">
              <div class="col-12 col-md-4">
                <div class="c-box-icon mb-4">
                  <img src="assets/img/fnfh/bullet-red.png" class="img-fluid mb-2">
                  <h4>Transferencia de tecnología</h4>
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="c-box-icon mb-4">
                  <img src="assets/img/fnfh/bullet-red.png" class="img-fluid mb-2">
                  <h4>Estabilización de precios</h4>
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="c-box-icon mb-4">
                  <img src="assets/img/fnfh/bullet-red.png" class="img-fluid mb-2">
                  <h4>Canales de acopio</h4>
                </div>
              </div>
            </div>
            <div class="row b-bottom-black">
              <div class="col-12 col-md-4">
                <div class="c-box-icon mb-4">
                  <img src="assets/img/fnfh/bullet-red.png" class="img-fluid mb-2">
                  <h4>Comercialización</h4>
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="c-box-icon mb-4">
                  <img src="assets/img/fnfh/bullet-red.png" class="img-fluid mb-2">
                  <h4>Asistencia técnica</h4>
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="c-box-icon mb-4">
                  <img src="assets/img/fnfh/bullet-red.png" class="img-fluid mb-2">
                  <h4>Capacitación</h4>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-12 col-md-4">
                <div class="c-box-icon mb-4">
                  <img src="assets/img/fnfh/bullet-red.png" class="img-fluid mb-2">
                  <h4>Exportaciones</h4>
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="c-box-icon mb-4">
                  <img src="assets/img/fnfh/bullet-red.png" class="img-fluid mb-2">
                  <h4>Investigación</h4>
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="c-box-icon mb-4">
                  <img src="assets/img/fnfh/bullet-red.png" class="img-fluid mb-2">
                  <h4>Difusión</h4>
                </div>
              </div>
            </div>
            <div class="b-height60"></div>
          </div>
        </div>
        <!-- Resultados Desarrollo Tecnológico -->
        <div class="tab-pane fade" id="tecnologico" role="tabpanel" aria-labelledby="tecnologico-tab">
          <div class="container">
            <div class="b-height30"></div>
            <h4 class="c-title c-title-white">
              <strong>Investigación, transferencia de tecnología y asistencia técnica</strong>
            </h4>
            <h4 class="c-title c-title-green c-title-leaves">
              <strong>
                <img src="assets/img/fnfh/leaves-green.png" class="img-fluid">
                Actividades
              </strong>
            </h4>
            <div class="row b-bottom-green">
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/desarrollo-tecnologico/1-visitas-realizadas.svg" class="img-fluid">
                  <h3 class="txt-green txt-big"><?php echo number_format($inversiones->fields["visitasat"],0,",","."); ?></h3>
                  <h4>Visitas AT realizadas</h4>
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/desarrollo-tecnologico/2-productores-asistencia.svg" class="img-fluid">
                  <h3 class="txt-green txt-big"><?php echo number_format($inversiones->fields["productoresasistenciatecnica"],0,",","."); ?></h3>
                  <h4>Productores con asistencia técnica</h4>
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/desarrollo-tecnologico/3-talleres-tecnicos.svg" class="img-fluid">
                  <h3 class="txt-green txt-big"><?php echo number_format($inversiones->fields["tallerestecnicos"],0,",","."); ?></h3>
                  <h4>Talleres técnicos</h4>
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/desarrollo-tecnologico/4-entrega-kits.svg" class="img-fluid">
                  <h3 class="txt-green txt-big"><?php echo number_format($inversiones->fields["entregakitspba"],0,",","."); ?></h3>
                  <h4>Entrega de kits PBA-Insumos</h4>
                </div>
              </div>
            </div>
            <div class="row b-bottom-green">
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/desarrollo-tecnologico/1-visitas-realizadas.svg" class="img-fluid">
                  <h3 class="txt-green txt-big"><?php echo number_format($inversiones->fields["gruposeca"],0,",","."); ?></h3>
                  <h4>Grupos ECA conformados</h4>
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/desarrollo-tecnologico/2-productores-asistencia.svg" class="img-fluid">
                  <h3 class="txt-green txt-big"><?php echo number_format($inversiones->fields["diascampo"],0,",","."); ?></h3>
                  <h4>Días de campo</h4>
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/desarrollo-tecnologico/3-talleres-tecnicos.svg" class="img-fluid">
                  <h3 class="txt-green txt-big"><?php echo number_format($inversiones->fields["girastecnicas"],0,",","."); ?></h3>
                  <h4>Giras técnicas</h4>
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/desarrollo-tecnologico/4-entrega-kits.svg" class="img-fluid">
                  <h3 class="txt-green txt-big"><?php echo number_format($inversiones->fields["eventoscapacitacion"],0,",","."); ?></h3>
                  <h4>Eventos de capacitación</h4>
                </div>
              </div>
            </div>
            <h4 class="c-title c-title-green c-title-leaves">
              <strong>
                <img src="assets/img/fnfh/leaves-green.png" class="img-fluid">
                Resultados
              </strong>
            </h4>
            <div class="row justify-content-center b-bottom-green">
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/desarrollo-tecnologico/5-grupos-ECA.svg" class="img-fluid">
                  <h3 class="txt-green txt-big"><?php echo number_format($inversiones->fields["incrementoareas"],0,",","."); ?> Ha</h3>
                  <h4>Incremento de áreas </h4>
                </div>
              </div>
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/desarrollo-tecnologico/6-dias_de_campo.svg" class="img-fluid">
                  <h3 class="txt-green txt-big"><?php echo number_format($inversiones->fields["peoductoresrendimiento"],0,",","."); ?></h3>
                  <h4>Productores que incrementan rendimiento</h4>
                </div>
              </div>
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/desarrollo-tecnologico/7-giras-tecnicas.svg" class="img-fluid">
                  <h3 class="txt-green txt-big"><?php echo number_format($inversiones->fields["modelostecnologicos"],0,",","."); ?></h3>
                  <h4>Modelos tecnológicos</h4>
                </div>
              </div>
            </div>
            <div class="row justify-content-center b-bottom-green">
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/desarrollo-tecnologico/8-eventos-capacitacion.svg" class="img-fluid">
                  <h3 class="txt-green txt-big"><?php echo number_format($inversiones->fields["parcelasdemostrativas"],0,",","."); ?></h3>
                  <h4>Parcelas demostrativas </h4>
                </div>
              </div>
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/desarrollo-tecnologico/9-incremento-areas.svg" class="img-fluid">
                  <h3 class="txt-green txt-big"><?php echo number_format($inversiones->fields["prediosenprocesos"],0,",","."); ?></h3>
                  <h4>Predios en procesos: implementación BPA</h4>
                </div>
              </div>
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/desarrollo-tecnologico/10-productores-incrementan.svg" class="img-fluid">
                  <h3 class="txt-green txt-big"><?php echo number_format($inversiones->fields["prediosdeaguacate"],0,",","."); ?></h3>
                  <h4>Predios de aguacate monitoreados</h4>
                </div>
              </div>
            </div>
            <div class="row align-items-center b-bottom-green">
              <div class="col-12 col-md-6">
                <h4 class="c-title c-title-green c-title-leaves">
                  <strong>
                    <img src="assets/img/fnfh/leaves-green.png" class="img-fluid">
                    Estudios
                  </strong>
                </h4>
                <h4 class="text-center"><?php echo $inversiones->fields["estudios"]; ?></h4>
              </div>
              <div class="col-12 col-md-6">
                <div class="my-4">
                  <img src="<?php echo $inversiones->fields["imgestudios"]; ?>" class="img-fluid">
                </div>
              </div>
            </div>
            <h4 class="c-title c-title-green c-title-leaves">
              <strong>
                <img src="assets/img/fnfh/leaves-green.png" class="img-fluid">
                Certificaciones
              </strong>
            </h4>
            <div class="b-bottom-green">
              <div class="row">
                <div class="col-12 col-md-4">
                  <div class="c-box-icon">
                    <img src="assets/img/fnfh/desarrollo-tecnologico/11-modelos-tecnologicos.svg" class="img-fluid">
                    <h3>BPA Resoluciones 30021 </h3>
                    <h3 class="txt-green txt-big"><?php echo $inversiones->fields["bparesolucionespredios"]; ?></h3>
                    <h4>Predios</h4>
                    <h3 class="txt-green txt-big"><?php echo $inversiones->fields["bparesolucioneshectareas"]; ?></h3>
                    <h4>Hectáreas</h4>
                  </div>
                </div>
                <div class="col-12 col-md-4">
                  <div class="c-box-icon">
                    <img src="assets/img/fnfh/desarrollo-tecnologico/12-parcelas-demostrativas.svg" class="img-fluid">
                    <h3>Local GAP</h3>
                    <h3 class="txt-green txt-big"><?php echo $inversiones->fields["localgappredios"]; ?></h3>
                    <h4>Predios</h4>
                    <h3 class="txt-green txt-big"><?php echo $inversiones->fields["localgaphectareas"]; ?></h3>
                    <h4>Hectáreas</h4>
                  </div>
                </div>
                <div class="col-12 col-md-4">
                  <div class="c-box-icon">
                    <img src="assets/img/fnfh/desarrollo-tecnologico/13-predios-procesos.svg" class="img-fluid">
                    <h3>Certificación Orgánicos</h3>
                    <h3 class="txt-green txt-big"><?php echo $inversiones->fields["certificacionorganicospredios"]; ?></h3>
                    <h4>Predios</h4>
                    <h3 class="txt-green txt-big"><?php echo $inversiones->fields["certificacionorganicoshectareas"]; ?></h3>
                    <h4>Hectáreas</h4>
                  </div>
                </div>
              </div>
              <div class="row justify-content-center">
                <div class="col-12 col-md-3">
                  <img src="assets/img/fnfh/certificaciones-grafica.png" class="img-fluid">
                </div>
                <div class="col-12 col-md-3">
                  <div class="c-box-icon">
                    <h3><strong>Certificaciones representadas</strong></h3>
                    <h3 class="txt-green txt-big"><?php echo $inversiones->fields["porcentajecertificaciones"]; ?>%</h3>
                    <h4><?php echo $inversiones->fields["texticertificaciones"]; ?></h4>
                  </div>
                </div>
              </div>
            </div>
            <h4 class="c-title c-title-green c-title-leaves">
              <strong>
                <img src="assets/img/fnfh/leaves-green.png" class="img-fluid">
                Líneas productivas
              </strong>
            </h4>
            <div class="b-bottom-green">
              <div class="row justify-content-center">
                <div class="col-12 col-md-6">
                  <img src="assets/img/fnfh/frutas-verduras.jpg" class="img-fluid my-4">
                </div>
                <div class="col-12 col-md-6">
                  <div class="row py-4 h-100">
                    <div class="col-12 col-md-6">
                      <ul class="c-list-leave h-100 flex-column d-flex justify-content-between">
                        <li>
                          <img src="assets/img/fnfh/bullet-green.png" class="img-fluid">
                          <h4>Aguacate</h4>
                        </li>
                        <li>
                          <img src="assets/img/fnfh/bullet-green.png" class="img-fluid">
                          <h4>Mora</h4>
                        </li>
                        <li>
                          <img src="assets/img/fnfh/bullet-green.png" class="img-fluid">
                          <h4>Cebolla</h4>
                        </li>
                        <li>
                          <img src="assets/img/fnfh/bullet-green.png" class="img-fluid">
                          <h4>Mango</h4>
                        </li>
                        <li>
                          <img src="assets/img/fnfh/bullet-green.png" class="img-fluid">
                          <h4>Fresa</h4>
                        </li>
                        <li>
                          <img src="assets/img/fnfh/bullet-green.png" class="img-fluid">
                          <h4>Plátano</h4>
                        </li>
                      </ul>
                    </div>
                    <div class="col-12 col-md-6">
                      <ul class="c-list-leave h-100 flex-column d-flex justify-content-between">
                        <li>
                          <img src="assets/img/fnfh/bullet-green.png" class="img-fluid">
                          <h4>Cítricos</h4>
                        </li>
                        <li>
                          <img src="assets/img/fnfh/bullet-green.png" class="img-fluid">
                          <h4>Piña</h4>
                        </li>
                        <li>
                          <img src="assets/img/fnfh/bullet-green.png" class="img-fluid">
                          <h4>Hortalizas</h4>
                        </li>
                        <li>
                          <img src="assets/img/fnfh/bullet-green.png" class="img-fluid">
                          <h4>Tomate</h4>
                        </li>
                        <li>
                          <img src="assets/img/fnfh/bullet-green.png" class="img-fluid">
                          <h4>Arándanos</h4>
                        </li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <h4 class="c-title c-title-green c-title-leaves">
              <strong>
                <img src="assets/img/fnfh/leaves-green.png" class="img-fluid">
                Proyectos en Millones
              </strong>
            </h4>
            <div class="">
              <div class="row justify-content-center">
                <div class="col-6 col-md-4">
                  <div class="c-box-icon">
                    <img src="assets/img/fnfh/desarrollo-tecnologico/14-predios-aguacate.svg" class="img-fluid">
                    <h4>FNFH</h4>
                    <h3 class="txt-green txt-big">$<?php echo number_format($inversiones->fields["fnfhmillones"],0,",","."); ?></h3>
                  </div>
                </div>
                <div class="col-6 col-md-4">
                  <div class="c-box-icon">
                    <img src="assets/img/fnfh/desarrollo-tecnologico/15-bpa-resoluciones.svg" class="img-fluid">
                    <h4>Otros</h4>
                    <h3 class="txt-green txt-big">$<?php echo number_format($inversiones->fields["otrosmillones"],0,",","."); ?></h3>
                  </div>
                </div>
                <div class="col-6 col-md-4">
                  <div class="c-box-icon">
                    <img src="assets/img/fnfh/desarrollo-tecnologico/16-local-gap.svg" class="img-fluid">
                    <h4>Valor total</h4>
                    <h3 class="txt-green txt-big">$<?php echo number_format($inversiones->fields["fnfhmillones"]+$inversiones->fields["otrosmillones"],0,",","."); ?></h3>
                  </div>
                </div>
              </div>
            </div>
            <div class="b-height60"></div>
          </div>
        </div>
        <!-- Mercadeo y Comercialización -->
        <div class="tab-pane fade" id="mercadeo" role="tabpanel" aria-labelledby="mercadeo-tab">
          <div class="container">
            <div class="b-height30"></div>
            <h4 class="c-title c-title-amarillo c-title-leaves">
              <strong>
                <img src="assets/img/fnfh/leaves-green.png" class="img-fluid">
                Fortalecimiento Socioempresarial
              </strong>
            </h4>
            <div class="row b-bottom-amarillo">
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/1-organizaciones-atendidas.svg" class="img-fluid">
                  <h3 class="txt-amarillo txt-big"><?php echo $inversiones->fields["organizaacionesatendidas"]; ?></h3>
                  <h4>Organizaciones atendidas</h4>
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/2-ideo-organizaciones.svg" class="img-fluid">
                  <h3 class="txt-amarillo txt-big"><?php echo $inversiones->fields["diagnosticoideo"]; ?></h3>
                  <h4>Diagnóstico iDEO organizaciones</h4>
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/3-talleres-fortalecimiento.svg" class="img-fluid">
                  <h3 class="txt-amarillo txt-big"><?php echo $inversiones->fields["tallerdefortalecimiento"]; ?></h3>
                  <h4>Talleres de fortalecimiento</h4>
                </div>
              </div>
              <div class="col-6 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/4-planes-fortalecimiento.svg" class="img-fluid">
                  <h3 class="txt-amarillo txt-big"><?php echo $inversiones->fields["planesdefortalecimiento"]; ?></h3>
                  <h4>Planes de fortalecimiento</h4>
                </div>
              </div>
            </div>
            <h4 class="c-title c-title-amarillo c-title-leaves">
              <strong>
                <img src="assets/img/fnfh/leaves-green.png" class="img-fluid">
                Venta Conjunta a través de las organizaciones
              </strong>
            </h4>
            <h4 class="text-center">Valores en millones</h4>
            <div class="row justify-content-center b-bottom-amarillo">
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/5-nacional.svg" class="img-fluid">
                  <h3 class="txt-amarillo txt-big"><?php echo number_format($inversiones->fields["ventanacional"],0,",","."); ?></h3>
                  <h4 class="mb-0">Nacional</h4>
                  <h4><strong></strong></h4>
                </div>
              </div>
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/6-internacional.svg" class="img-fluid">
                  <h3 class="txt-amarillo txt-big"><?php echo number_format($inversiones->fields["ventainternacional"],0,",","."); ?></h3>
                  <h4 class="mb-0">Internacional</h4>
                  <h4><strong></strong></h4>
                </div>
              </div>
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/7-valor-total.svg" class="img-fluid">
                  <h3 class="txt-amarillo txt-big"><?php echo number_format($inversiones->fields["ventainternacional"]+$inversiones->fields["ventanacional"],0,",","."); ?></h3>
                  <h4>Valor Total</h4>
                </div>
              </div>
            </div>
            <h4 class="c-title c-title-amarillo c-title-leaves">
              <strong>
                <img src="assets/img/fnfh/leaves-green.png" class="img-fluid">
                Recaudo de la Cuota Parafiscal
              </strong>
            </h4>
            <div class="row justify-content-center b-bottom-amarillo">
              <div class="col-12 col-md-3">
                <div class="c-box-icon d-flex justify-content-center align-items-center">
                  <img src="assets/img/fnfh/mercadeo/8-millones.svg" class="img-fluid mb-0">
                  <div class="mx-4">
                    <h3 class="txt-amarillo txt-big">$<?php echo number_format($inversiones->fields["cuotaparafiscal"],0,",","."); ?></h3>
                    <h4 class="mb-0">millones</h4>
                  </div>
                </div>
              </div>
            </div>
            <h4 class="c-title c-title-amarillo c-title-leaves">
              <strong>
                <img src="assets/img/fnfh/leaves-green.png" class="img-fluid">
                Certificaciones
              </strong>
            </h4>
            <div class="row b-bottom-amarillo">
              <div class="col-12 col-md-7">
                <h4 class="text-center txt-amarillo mt-4"><strong>Global G.A.P.</strong></h4>
                <div class="row">
                  <div class="col-12 col-md-6">
                    <div class="c-box-icon">
                      <img src="assets/img/fnfh/mercadeo/9-organizacion-aguacate-mango.svg" class="img-fluid">
                      <h3 class="txt-amarillo txt-big"><?php echo $inversiones->fields["organizacionesaguacatemango"]; ?></h3>
                      <h4 class="mb-0">Organizaciones aguacate y mango</h4>
                    </div>
                  </div>
                  <div class="col-12 col-md-6">
                    <div class="c-box-icon">
                      <img src="assets/img/fnfh/mercadeo/10-productores.svg" class="img-fluid">
                      <h3 class="txt-amarillo txt-big"><?php echo $inversiones->fields["certificacionesprodpredios"]; ?></h3>
                      <h4 class="mb-0">Predios</h4>
                      <h3 class="txt-amarillo txt-big"><?php echo $inversiones->fields["certificacionesprodhectareas"]; ?></h3>
                      <h4 class="mb-0">Hectáreas</h4>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-12 col-md-5">
                <h4 class="text-center txt-amarillo mt-4"><strong>Registro Predio Exportado</strong></h4>
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/11-predios.svg" class="img-fluid">
                  <h3 class="txt-amarillo txt-big"><?php echo $inversiones->fields["registropredioexportado"]; ?></h3>
                  <h4 class="mb-0">Predios</h4>
                  <h3 class="txt-amarillo txt-big"><?php echo $inversiones->fields["registrohecareaexportado"]; ?></h3>
                  <h4 class="mb-0">Hectáreas</h4>
                </div>
              </div>
            </div>
            <h4 class="c-title c-title-amarillo c-title-leaves">
              <strong>
                <img src="assets/img/fnfh/leaves-green.png" class="img-fluid">
                Proyectos en Millones
              </strong>
            </h4>
            <div class="row justify-content-center b-bottom-amarillo">
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/12-fnfh.svg" class="img-fluid">
                  <h4 class="mb-0">FNFH</h4>
                  <h3 class="txt-amarillo txt-big">$<?php echo number_format($inversiones->fields["proyectomillonesfnfh"],0,",","."); ?></h3>
                </div>
              </div>
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/13-otros.svg" class="img-fluid">
                  <h4 class="mb-0">Otros</h4>
                  <h3 class="txt-amarillo txt-big">$<?php echo number_format($inversiones->fields["proyectomillonesotros"],0,",","."); ?></h3>
                </div>
              </div>
              <div class="col-6 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/14-valor-total.svg" class="img-fluid">
                  <h4 class="mb-0">Valor total</h4>
                  <h3 class="txt-amarillo txt-big">$<?php echo number_format($inversiones->fields["proyectomillonesfnfh"]+$inversiones->fields["proyectomillonesotros"],0,",","."); ?></h3>
                </div>
              </div>
            </div>
            <h4 class="c-title c-title-amarillo c-title-leaves">
              <strong>
                <img src="assets/img/fnfh/leaves-green.png" class="img-fluid">
                Adecuación de Plantas Agroindustriales
              </strong>
            </h4>
            <div class="row">
<!--            
			<div class="col-12 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/15-COMSAB.svg" class="img-fluid">
                  <h3 class="txt-amarillo"><strong>COMSAB</strong></h3>
                  <h4 class="mb-0">Planta dotada para 48 Ton mensulaes. Se empacaron</h4>
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/16-ASPROAGRO.svg" class="img-fluid">
                  <h3 class="txt-amarillo"><strong>ASPROAGRO</strong></h3>
                  <h4 class="mb-0">Se pasó de procesar 500 Kg semana a</h4>
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/17-unidad_agraria.svg" class="img-fluid">
                  <h3 class="txt-amarillo"><strong>Unidad Agraria</strong></h3>
                  <h4 class="mb-0">Planta IQF para mora, uchuva y fresa con capacidad para</h4>
                </div>
              </div>  -->
            </div>
            <div class="row">
             <!-- <div class="col-12 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/18-platano-vendido.svg" class="img-fluid">
                  <h3 class="txt-amarillo"><strong>63.500 Kg</strong></h3>
                  <h4 class="mb-0">de plátano vendidos a almacenes de cadena</h4>
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/19-platano-verde.svg" class="img-fluid">
                  <h3 class="txt-amarillo"><strong>800 Ton</strong></h3>
                  <h4 class="mb-0">de plátano verde</h4>
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/mercadeo/20-toneladas.svg" class="img-fluid">
                  <h3 class="txt-amarillo"><strong>4 Ton</strong></h3>
                </div>
              </div> -->
            </div>
            <div class="b-height60"></div>
          </div>
        </div>
        <!-- Área Económica y Difusión de Información -->
        <div class="tab-pane fade" id="informacion" role="tabpanel" aria-labelledby="informacion-tab">
          <div class="container">
            <div class="b-height30"></div>
            <h4 class="text-center"><strong>Revista Frutas y Hortalizas</strong></h4>
            <h3 class="text-center txt-mostaza txt-big"><?php echo number_format($inversiones->fields["numrevistas"],0,",","."); ?></h3>
            <div class="c-image mt-5">
              <img src="<?php echo $inversiones->fields["imgproyectos"]; ?>" alt="tabla" class="img-fluid">
            </div>
            <div class="b-height60"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- imagen -->
<section>
  <div class="container-fluid sinespa">
    <div class="c-image-full">
      <?php $banners->MoveNext();
      if ($banners->fields["estado"] == 1) { ?>
        <a target="_blank" href="<?php echo $banners->fields["vinculo"]; ?>"><img src="<?php
                                                                                        echo $banners->fields["img"]; ?>" class="d-none d-mb-block"></a>
        <a target="_blank" href="<?php echo $banners->fields["vinculo"]; ?>"><img src="<?php echo $banners->fields["img"]; ?>" class="d-mb-none"></a>
      <?php } ?>
    </div>
  </div>
</section>
<!-- collapse -->
<section>
  <a id="estadisticas"></a>
  <div class="b-height60"></div>
  <div class="container">
    <div class="b-width80 box-center">
      <div class="intitulo middle">
        <img src="assets/img/fnfh/titulo07.png" class="img-fluid">
        <div class="texto pt-md-3">
          <!-- -->
          <div class="row">
            <div class="col-sm-6">
              <h2 class="col3">Estadísticas del Sector</h2>
            </div>
          </div>
        </div>
      </div>
      <div class="b-height60"></div>
      <!-- subtitulo -->
      <h2 class="c-subtitle">
        <strong>Estadísticas generales por año</strong>
      </h2>
      <!-- colapsables -->
      <div>
	
   <?php while (!$estadisticas->EOF) { ?>
      <!-- 2019 -->
        <div class="c-coll collTnt collTnt-naranja bordertop py-0">
          <div class="row align-items-center sinespa py-3">
            <div class="col-4 col-sm-2 align-self-center sinespa">
              <img src="assets/img/fnfh/flechita_naranja.png" class="img-fluid">
              <span><?php echo $estadisticas->fields["ano"]; ?></span>
            </div>
            <div class="col-6 col-sm-9 align-self-center sinespa">
              <p><strong>ESTADÍSTICAS</strong></p>
            </div>
            <div class="col-2 col-sm-1 align-self-center sinespa">
              <div class="btn-circulo btn-circulo-masmenos btn-circulo-mostaza">
                <button role="button" class="btn-coll" data-targetcoll="<?php echo $estadisticas->fields["ano"]; ?>"></button>
              </div>
            </div>
          </div>
          <div id="<?php echo $estadisticas->fields["ano"]; ?>" class="contenido mostrarInt bg-light-blue" style="visibility: visible;">
            <div class="b-height15"></div>
            <div class="row align-items-center">
              <div class="col-12 col-md-3">
                <img src="assets/img/fnfh/titulo-cifras.svg" class="img-fluid">
              </div>
              <div class="col-12 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/estadisticas/1-area-sembrada.svg" class="img-fluid mb-2">
                  <h3 class="txt-mostaza"><strong><?php echo $estadisticas->fields["areasembrada"]; ?></strong></h3>
                  <p>Área sembrada<br>(HA)</p>
                </div>
              </div>
              <div class="col-12 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/estadisticas/2-produccion.svg" class="img-fluid mb-2">
                  <h3 class="txt-mostaza"><strong><?php echo $estadisticas->fields["produccion"]; ?></strong></h3>
                  <p>Producción<br>(Ton)*</p>
                </div>
              </div>
              <div class="col-12 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/estadisticas/3-valor-produccion.svg" class="img-fluid mb-2">
                  <h3 class="txt-mostaza"><strong><?php echo $estadisticas->fields["valor_produccion"]; ?></strong></h3>
                  <p>Valor de la producción (Millones de pesos constantes 2005)</p>
                </div>
              </div>
            </div>
            <div class="row align-items-center">
              <div class="col-12 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/estadisticas/4-exportaciones.svg" class="img-fluid mb-2">
                  <h3 class="txt-mostaza"><strong><?php echo $estadisticas->fields["exportaciones"]; ?></strong></h3>
                  <p>Exportaciones capítulo 7 y 8 (Millones de $US)**</p>
                </div>
              </div>
              <div class="col-12 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/estadisticas/5-importaciones.svg" class="img-fluid mb-2">
                  <h3 class="txt-mostaza"><strong><?php echo $estadisticas->fields["importaciones"]; ?></strong></h3>
                  <p>Importaciones (Millones de $US)</p>
                </div>
              </div>
              <div class="col-12 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/estadisticas/6-empleos-directos.svg" class="img-fluid mb-2">
                  <h3 class="txt-mostaza"><strong><?php echo $estadisticas->fields["empleosdirectos"]; ?></strong></h3>
                  <p>Empleos Directos***</p>
                </div>
              </div>
              <div class="col-12 col-md-3">
                <div class="c-box-icon">
                  <img src="assets/img/fnfh/estadisticas/7-empleos-indirectos.svg" class="img-fluid mb-2">
                  <h3 class="txt-mostaza"><strong><?php echo $estadisticas->fields["empleosindirectos"]; ?></strong></h3>
                  <p>Empleos Indirectos</p>
                </div>
              </div>
            </div>
            <div class="px-4">
              <p>FUENTES:</p>
              <?php echo $estadisticas->fields["fuentes"]; ?>
            </div>
            <div class="b-height15"></div>
          </div>
        </div>
<?php $estadisticas->MoveNext(); }  ?>
        <!-- boton ver más estadisticas -->
        <div class="d-flex align-items-center mt-4">
          <p class="txt-mostaza mb-0"><strong>Ver más estadísticas</strong></p>
          <div class="btn-circulo-solido btn-circulo-solido-mostaza">
            <button role="button">
              <i class="icon i-ver-mas"></i>
            </button>
          </div>
        </div>
      </div>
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
<!-- form/filtro -->
<!--va las estadisticas dinamicas //////////////////////////////////////////////////
<!-- footer -->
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
        <a href="<?php echo $banners->fields["vinculo"];  ?>"> <img src="<?php
                                                                          echo $banners->fields["img"]; ?>" title="<?php echo $banners->fields["alt1"]; ?>" alt="<?php echo $banners->fields["alt1"]; ?>"  class="back-imgboot"></a>
      <?php } ?>
    </div>
  </div>
</section>
<div class="clearfix"></div>