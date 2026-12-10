<?php
$banners = $db->Execute("SELECT * FROM bannersHome WHERE seccion=3");
$rssql = $db->Execute("SELECT * FROM contenidos WHERE seccion=3");
$informeanual = $db->Execute("SELECT * FROM informeproyectos WHERE estado=1 AND tipo=1 ORDER BY ano DESC");
$anosemestral = $db->Execute("SELECT DISTINCT ano FROM informeproyectos WHERE estado=1 AND tipo=0 ORDER BY ano DESC");
$rssqlnuevo = $db->Execute("SELECT * FROM contenidos WHERE seccion=3 AND estado=1 AND nuevocontenido=1");

class reportesModel
{

  public $db;

  function __construct()
  {
    $this->db = ADONewConnection('odbc_mssql');
    $this->db->Connect('Driver={SQL Server};Server=WIN-S48BPHQLBM1\PAGINAWEB;Database=asohofrucol;', 'sa', 'As0h0fruc01');
    $this->db->SetFetchMode(ADODB_FETCH_ASSOC);
    $this->db->setCharset('utf8');
  }

  function __destruct()
  {
    $this->db->close();
  }

  public function cantidad()
  {
    $sql = "SELECT count(reportes.id) as son FROM reportes";
    $son = $this->db->Execute($sql);
    return $son->fields["son"];
  }


  public function reportebeneficiarios($programa, $ano, $ejecutor, $departamento, $linea, $progr, $tipor)
  {
    $where = "";
    if (count($ano) > 0 && $ano != " ") {
      $where .= " AND ano IN ('" . implode("','", $ano) . "')";
    }
    if (count($ejecutor) > 0 && $ejecutor != " ") {
      $where .= " AND ejecutor IN ('" . implode("','", $ejecutor) . "')";
    }
    if (count($departamento) > 0 && $departamento != " ") {
      $where .= " AND departamento IN ('" . implode("','", $departamento) . "')";
    }
    if (count($linea) > 0 && $linea != " ") {
      $where .= " AND linea IN ('" . implode("','", $linea) . "')";
    }
    if (count($progr) > 0 && $progr != " ") {
      $where .= " AND programa IN ('" . implode("','", $progr) . "')";
    }

    $sql = "SELECT SUM(n_familias) as total FROM proyectos WHERE " . $tipor . " LIKE '" . $programa . "' " . $where;
    //echo $sql;
    return $this->db->Execute($sql);
  }
  public function reportevalor($programa, $ano, $ejecutor, $departamento, $linea, $progr, $tipor)
  {
    $where = "";
    if (count($ano) > 0 && $ano != " ") {
      $where .= " AND ano IN ('" . implode("','", $ano) . "')";
    }
    if (count($ejecutor) > 0 && $ejecutor != " ") {
      $where .= " AND ejecutor IN ('" . implode("','", $ejecutor) . "')";
    }

    if (count($departamento) > 0 && $departamento != " ") {
      $where .= " AND departamento IN ('" . implode("','", $departamento) . "')";
    }
    if (count($linea) > 0 && $linea != " ") {
      $where .= " AND linea IN ('" . implode("','", $linea) . "')";
    }
    if (count($progr) > 0 && $progr != " ") {
      $where .= " AND programa IN ('" . implode("','", $progr) . "')";
    }
    $sql = "SELECT SUM(valor) as total FROM proyectos WHERE " . $tipor . " LIKE '" . $programa . "' " . $where;
    return $this->db->Execute($sql);
  }
  public function reporteaporte($programa, $ano, $ejecutor, $departamento, $linea, $progr, $tipor)
  {
    $where = "";
    if (count($ano) > 0 && $ano != " ") {
      $where .= " AND ano IN ('" . implode("','", $ano) . "')";
    }
    if (count($ejecutor) > 0 && $ejecutor != " ") {
      $where .= " AND ejecutor IN ('" . implode("','", $ejecutor) . "')";
    }
    if (count($departamento) > 0 && $departamento != " ") {
      $where .= " AND departamento IN ('" . implode("','", $departamento) . "')";
    }
    if (count($linea) > 0 && $linea != " ") {
      $where .= " AND linea IN ('" . implode("','", $linea) . "')";
    }
    if (count($progr) > 0 && $progr != " ") {
      $where .= " AND programa IN ('" . implode("','", $progr) . "')";
    }
    $sql = "SELECT SUM(aporte) as total FROM proyectos WHERE " . $tipor . " LIKE '" . $programa . "' " . $where;
    return $this->db->Execute($sql);
  }

  public function ano()
  {

    $sql = "SELECT ano  FROM proyectos GROUP BY ano";

    return $this->db->Execute($sql);
  }

  public function ejecutor()
  {

    $sql = "SELECT ejecutor FROM proyectos GROUP BY ejecutor";
    return $this->db->Execute($sql);
  }
  public function linea()
  {

    $sql = "SELECT linea FROM proyectos WHERE LEN(linea)<22  GROUP BY linea";
    return $this->db->Execute($sql);
  }
  public function departamento()
  {

    $sql = "SELECT departamento  FROM proyectos GROUP BY departamento";
    return $this->db->Execute($sql);
  }
  public function programa($tipoprog = "programa")
  {

    if ($tipoprog == "programa") {
      $sql = "SELECT programa,color FROM proyectos GROUP BY programa,color";
    }
    if ($tipoprog == "ano") {
      $sql = "SELECT ano,color  FROM proyectos GROUP BY ano,color";
    }
    if ($tipoprog == "departamento") {
      $sql = "SELECT departamento,color FROM proyectos GROUP BY departamento,color";
    }
    if ($tipoprog == "ejecutor") {
      $sql = "SELECT ejecutor,color FROM proyectos GROUP BY ejecutor,color";
    }
    if ($tipoprog == "linea") {
      $sql = "SELECT linea FROM proyectos WHERE LEN(linea)<22  GROUP BY linea";
    }


    return $this->db->Execute($sql);
  }
}

$objreporte1 = new reportesModel();





if (!isset($_GET["reporte"])) {
  $_POST["departamento"] = " ";
  $_POST["ano"] = " ";
  $_POST["ejecutor"] = " ";
  $_POST["linea"] = " ";
  $_POST["tipor"] = "programa";
  $ano = $objreporte1->ano();

  $ejecutor = $objreporte1->ejecutor();
  $departamento = $objreporte1->departamento();
  $linea = $objreporte1->linea();
  $prog = $objreporte1->programa();
  $programa = $objreporte1->programa();
}

if (isset($_GET["reporte"]) && $_GET["reporte"] == 1) {

  $ejecutor = $objreporte1->ejecutor();
  $departamento = $objreporte1->departamento();
  $linea = $objreporte1->linea();
  $prog = $objreporte1->programa();
  $ano = $objreporte1->ano();
  $programa = $objreporte1->programa($_POST["tipor"]);
}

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
                <h2 class="intMenta"><?php echo $rssql->fields["titulo"]; ?></h2>
              </div>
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
    <a target="_blank" href="<?php echo $banners->fields["vinculo"]; ?>"> <img src="<?php echo $banners->fields["img"]; ?>" class="d-block w-100 cabproy"></a>
  <?php } ?>
</section>

<section class="menuInt">
  <div class="container-fluid sinespa">
    <div class="row">
      <div class="col sinespa">
        <a class="itemM1 submenuint menumenta activeMenumenta" href="#programas">
          Programas
        </a>
      </div>
      <div class="col sinespa">
        <a class="itemM2 submenuint menumenta" href="#Seguimiento">
          Seguimiento y Control
        </a>
      </div>
    </div>
  </div><!-- fin container =======-->
</section>

<section class="titulos">
  <a id="programas"></a>
  <div class="b-height45"></div>
  <div class="container">
    <div class="b-width80 box-center">
      <div class="intitulo middle">
        <img src="assets/img/proyectos/iconpy01.png" class="img-fluid">
        <h2 class="intMenta">Programas</h2>
      </div>
    </div><!-- 80% =======-->
  </div><!-- fin container =======-->
  <div class="b-height30"></div>
</section>

<section class="cont-int">
  <img src=" <?php $rssql->MoveNext();
              echo $rssql->fields["img"]; ?>" class="img-fluid imgfull mobil">
  <div class="b-height15 mobil"></div>
  <div class="container">
    <div class="b-width80 box-center">
      <div class="row">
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
            <div class="tab-pane fade show active" id="pills-esp" role="tabpanel" aria-labelledby="pills-esp-tab">
              <?php echo $rssql->fields["texto1"]; ?>
            </div>
            <div class="tab-pane fade" id="pills-eng" role="tabpanel" aria-labelledby="pills-eng-tab">
              <?php echo $rssql->fields["texto1en"]; ?></div>
          </div>
        </div>
        <div class="col-sm-6 sinmgMobil">
          <div class="imgprograma-comercio" style="position: relative;">
            <img src="assets/img/proyectos/imag_fondo_textura_programas2.png" class="img1py">
            <div class="b-width90 box-center">
              <img src=" <?php echo $rssql->fields["img"]; ?>" class="img-fluid imgfull pc">
            </div>
          </div>
        </div>
      </div>
    </div><!-- 80% =======-->
  </div><!-- fin container =======-->
</section>

<section class="pc">
  <div class="b-height45"></div>
  <div class="container-fluid sinespa">
    <ul class="row nav ulpillsPY" id="pills-tab" role="tablist">
      <li class="nav-item col-sm-3 sinespa" role="presentation">
        <a class="active" id="pills-Invest-tab" data-toggle="pill" href="#pills-Invest" role="tab" aria-controls="pills-Invest" aria-selected="true">
          <div class="box-listpy">
            <img src=" <?php $rssql->MoveNext();
                        echo $img1 = $rssql->fields["img"]; ?>" class="img-fluid">
            <p class="col1"> <?php echo $titulo1 = $rssql->fields["titulo"]; ?></p>
            <span><?php echo $subtitulo1 = $rssql->fields["subtitulo"];
                  $texto1 = $rssql->fields["texto1"];
                  $texto1en = $rssql->fields["texto1en"];


                  ?></span>
            <div class="lnInt bcol1"></div>
          </div>
        </a>
      </li>

      <li class="nav-item col-sm-3 sinespa" role="presentation">
        <a class="" id="pills-asist-tab" data-toggle="pill" href="#pills-asist" role="tab" aria-controls="pills-asist" aria-selected="false">
          <div class="box-listpy">
            <img src="<?php $rssql->MoveNext();
                      echo $img2 = $rssql->fields["img"]; ?>" class="img-fluid">
            <p class="col2"><?php echo $titulo2 = $rssql->fields["titulo"]; ?></p>
            <span><?php echo $subtitulo2 = $rssql->fields["subtitulo"];
                  $texto2 = $rssql->fields["texto1"];
                  $texto2en = $rssql->fields["texto1en"];


                  ?></span>
            <div class="lnInt bcol2"></div>
          </div>
        </a>
      </li>

      <li class="nav-item col-sm-3 sinespa" role="presentation">
        <a class="" id="pills-transf-tab" data-toggle="pill" href="#pills-transf" role="tab" aria-controls="pills-transf" aria-selected="false">
          <div class="box-listpy">
            <img src="<?php $rssql->MoveNext();
                      echo $img3 = $rssql->fields["img"]; ?>" class="img-fluid">
            <p class="col3"><?php echo $titulo3 = $rssql->fields["titulo"]; ?></p>
            <span><?php echo $subtitulo3 = $rssql->fields["subtitulo"];
                  $texto3 = $rssql->fields["texto1"];
                  $texto3en = $rssql->fields["texto1en"];


                  ?></span>
            <div class="lnInt bcol3"></div>
          </div>
        </a>
      </li>

      <li class="nav-item col-sm-3 sinespa" role="presentation">
        <a class="" id="pills-capact-tab" data-toggle="pill" href="#pills-capact" role="tab" aria-controls="pills-capact" aria-selected="false">
          <div class="box-listpy">
            <img src="<?php $rssql->MoveNext();
                      echo $img4 = $rssql->fields["img"]; ?>" class="img-fluid">
            <p class="col4"><?php echo $titulo4 = $rssql->fields["titulo"]; ?></p>
            <span><?php echo $subtitulo4 = $rssql->fields["subtitulo"];
                  $texto4 = $rssql->fields["texto1"];
                  $texto4en = $rssql->fields["texto1en"];


                  ?></span>
            <div class="lnInt bcol4"></div>
          </div>
        </a>
      </li>
    </ul>

    <div class="tab-content contepill" id="pills-tabContent">
      <div class="tab-pane fade show active" id="pills-Invest" role="tabpanel" aria-labelledby="pills-Invest-tab">
        <div class="container">
          <div class="row">
            <div class="col-sm-6">
              <?php echo $texto1; ?>
            </div>
            <div class="col-sm-6">
              <p class="textparrafo intGris1 borderlat3">
                <?php echo $texto1en; ?>
              </p>
            </div>
          </div>
        </div>
      </div>

      <div class="tab-pane fade" id="pills-asist" role="tabpanel" aria-labelledby="pills-asist-tab">
        <div class="container">
          <div class="row">
            <div class="col-sm-6">
              <?php echo $texto2; ?>
            </div>

            <div class="col-sm-6">
              <?php echo $texto2en; ?>
            </div>
          </div>
        </div>
      </div>

      <div class="tab-pane fade" id="pills-transf" role="tabpanel" aria-labelledby="pills-transf-tab">
        <div class="container">
          <div class="row">
            <div class="col-sm-6">
              <?php echo $texto3; ?>
            </div>

            <div class="col-sm-6">
              <?php echo $texto3en; ?>
            </div>
          </div>
        </div>
      </div>

      <div class="tab-pane fade" id="pills-capact" role="tabpanel" aria-labelledby="pills-capact-tab">
        <div class="container">
          <div class="row">
            <div class="col-sm-6">
              <?php echo $texto4; ?>
            </div>

            <div class="col-sm-6">
              <?php echo $texto4en; ?>
            </div>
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
        <img src="<?php echo $img1; ?>" class="img-fluid">
        <p class="col1"><?php echo $titulo1; ?></p>
        <span><?php echo $subtitulo1; ?></span>
      </div>
      <div class="borderpp bcol1"></div>
      <br>
      <div class="boxtext-slider">
        <?php echo $texto1; ?>
        <?php echo $texto1en; ?>
      </div>
    </div>
    <div class="box-slider">
      <div class="box-listpy">
        <img src="<?php echo $img2; ?>" class="img-fluid">
        <p class="col2"><?php echo $titulo2; ?></p>
        <span><?php echo $subtitulo2; ?></span>
      </div>
      <div class="borderpp bcol2"></div>
      <br>
      <div class="boxtext-slider">
        <?php echo $texto2; ?>
        <?php echo $texto2en; ?>
      </div>
    </div>

    <div class="box-slider">
      <div class="box-listpy">
        <img src="<?php echo $img3; ?>" class="img-fluid">
        <p class="col3"><?php echo $titulo3; ?></p>
        <span><?php echo $subtitulo3; ?></span>
      </div>
      <div class="borderpp bcol3"></div>
      <div class="boxtext-slider">
        <?php echo $texto3; ?>
        <?php echo $texto3en; ?>
      </div>
    </div>

    <div class="box-slider">
      <div class="box-listpy">
        <img src="<?php echo $img4; ?>" class="img-fluid">
        <p class="col4"><?php echo $titulo4; ?></p>
        <span><?php echo $subtitulo4; ?></span>
      </div>
      <div class="borderpp bcol4"></div>
      <div class="boxtext-slider">
        <?php echo $texto4; ?>
        <?php echo $texto4en; ?>
      </div>
    </div>
  </div>
</section>

<section class="cont-int">
  <div class="b-height30"></div>
  <img src="<?php $rssql->MoveNext();
            echo $rssql->fields["img"]; ?>" class="img-fluid imgfull mobil">
  <div class="b-height15 mobil"></div>
  <div class="container">
    <div class="b-width80 box-center">
      <div class="row">
        <div class="col-sm-6 sinmgMobil">
          <div class="imgprograma-comercio" style="position: relative;">
            <img src="assets/img/proyectos/imag_fondo_textura_programa_mercadeo.png" class="img1py">
            <div class="b-width85">
              <img src="<?php echo $rssql->fields["img"]; ?>" class="img-fluid imgfull pc">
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
          <img src="<?php $rssql->MoveNext();
                    echo $img1 = $rssql->fields["img"]; ?>" class="img-fluid">
          <p class="col1"><?php echo $titulo1 = $rssql->fields["titulo"]; ?></p>
          <span><?php echo $subtitulo1 = $rssql->fields["subtitulo"];
                $texto1 = $rssql->fields["texto1"];
                $texto1en = $rssql->fields["texto1en"]; ?></span>
          <div class="lnInt bcol1"></div>
        </div>
      </a>
    </li>

    <li class="nav-item col-sm-3 sinespa" role="presentation">
      <a class="" id="pills-canal-tab" data-toggle="pill" href="#pills-canal" role="tab" aria-controls="pills-canal" aria-selected="false">
        <div class="box-listpy">
          <img src="<?php $rssql->MoveNext();
                    echo $img2 = $rssql->fields["img"]; ?>" class="img-fluid">
          <p class="col2"><?php echo $titulo2 = $rssql->fields["titulo"]; ?></p>
          <span><?php echo $subtitulo2 = $rssql->fields["subtitulo"];
                $texto2 = $rssql->fields["texto1"];
                $texto2en = $rssql->fields["texto1en"];    ?></span>
          <div class="lnInt bcol2"></div>
        </div>
      </a>

    </li>
    <li class="nav-item col-sm-3 sinespa" role="presentation">
      <a class="" id="pills-apoy-tab" data-toggle="pill" href="#pills-apoy" role="tab" aria-controls="pills-apoy" aria-selected="false">
        <div class="box-listpy">
          <img src="<?php $rssql->MoveNext();
                    echo $img3 = $rssql->fields["img"]; ?>" class="img-fluid">
          <p class="col3"><?php echo $titulo3 = $rssql->fields["titulo"]; ?></p>
          <span><?php echo $subtitulo3 = $rssql->fields["subtitulo"];
                $texto3 = $rssql->fields["texto1"];
                $texto3en = $rssql->fields["texto1en"];  ?></span>
          <div class="lnInt bcol3"></div>
        </div>
      </a>
    </li>

    <li class="nav-item col-sm-3 sinespa" role="presentation">
      <a class="" id="pills-estab-tab" data-toggle="pill" href="#pills-estab" role="tab" aria-controls="pills-estab" aria-selected="false">
        <div class="box-listpy">
          <img src="<?php $rssql->MoveNext();
                    echo $img4 = $rssql->fields["img"]; ?>" class="img-fluid">
          <p class="col4"><?php echo $titulo4 = $rssql->fields["titulo"]; ?></p>
          <span><?php echo $subtitulo4 = $rssql->fields["subtitulo"];
                $texto4 = $rssql->fields["texto1"];
                $texto4en = $rssql->fields["texto1en"];  ?> <br> &nbsp;</span>
          <div class="lnInt bcol4"></div>
        </div>
      </a>
    </li>
  </ul>

  <div class="tab-content contepill" id="pills-tabContent">
    <div class="tab-pane fade show active" id="pills-forma" role="tabpanel" aria-labelledby="pills-forma-tab">
      <div class="container">
        <div class="row">
          <div class="col-sm-6">
            <?php echo $texto1; ?>
          </div>

          <div class="col-sm-6">
            <?php echo $texto1en; ?>
          </div>
        </div>
      </div>
    </div>

    <div class="tab-pane fade" id="pills-canal" role="tabpanel" aria-labelledby="pills-canal-tab">
      <div class="container">
        <div class="row">
          <div class="col-sm-6">
            <?php echo $texto2; ?>
          </div>

          <div class="col-sm-6">
            <?php echo $texto2en; ?>
          </div>
        </div>
      </div>
    </div>

    <div class="tab-pane fade" id="pills-apoy" role="tabpanel" aria-labelledby="pills-apoy-tab">
      <div class="container">
        <div class="row">
          <div class="col-sm-6">
            <?php echo $texto3; ?>
          </div>

          <div class="col-sm-6">
            <?php echo $texto3en; ?>
          </div>
        </div>
      </div>
    </div>

    <div class="tab-pane fade" id="pills-estab" role="tabpanel" aria-labelledby="pills-estab-tab">
      <div class="container">
        <div class="row">
          <div class="col-sm-6">
            <?php echo $texto4; ?>
          </div>

          <div class="col-sm-6">
            <?php echo $texto4en; ?>
          </div>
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
        <img src="<?php echo $img1; ?>" class="img-fluid">
        <p class="col1"><?php echo $titulo1; ?></p>
        <span><?php echo $subtitulo1; ?></span>
      </div>
      <div class="borderpp bcol1"></div>
      <br>
      <div class="boxtext-slider">
        <?php echo $texto1; ?>
        <?php echo $texto1en; ?>
      </div>
    </div>
    <div class="box-slider">
      <div class="box-listpy">
        <img src="<?php echo $img2; ?>" class="img-fluid">
        <p class="col2"><?php echo $titulo2; ?></p>
        <span><?php echo $subtitulo2; ?></span>
      </div>
      <div class="borderpp bcol2"></div>
      <br>
      <div class="boxtext-slider">
        <?php echo $texto2; ?>
        <?php echo $texto2en; ?>
      </div>
    </div>
    <div class="box-slider">
      <div class="box-listpy">
        <img src="<?php echo $img3; ?>" class="img-fluid">
        <p class="col3"><?php echo $titulo3; ?></p>
        <span><?php echo $subtitulo3; ?><br> &nbsp;</span>
      </div>
      <div class="borderpp bcol3"></div>
      <br>
      <div class="boxtext-slider">
        <?php echo $texto3; ?>
        <?php echo $texto3en; ?>
      </div>
    </div>
    <div class="box-slider">
      <div class="box-listpy">
        <img src="<?php echo $img4; ?>" class="img-fluid">
        <p class="col4"><?php echo $titulo4; ?></p>
        <span><?php echo $subtitulo4; ?> <br> &nbsp;</span>
      </div>
      <div class="borderpp bcol4"></div>
      <br>
      <div class="boxtext-slider">
        <?php echo $texto3; ?>
        <?php echo $texto3en; ?>
      </div>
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
              <img src="<?php $rssql->MoveNext();
                        echo $rssql->fields["img"]; ?>" class="img-fluid">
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
              <div class="tab-pane fade show active" id="pills-esp3" role="tabpanel" aria-labelledby="pills-esp3-tab">
                <?php echo $rssql->fields["texto1"]; ?>
              </div>
              <div class="tab-pane fade" id="pills-eng3" role="tabpanel" aria-labelledby="pills-eng3-tab">
                <?php echo $rssql->fields["texto1en"]; ?>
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
              <img src="<?php $rssql->MoveNext();
                        echo $rssql->fields["img"]; ?>" class="img-fluid">
            </div>

            <div class="col-sm-7 sinespa margentop">
              <div class="row">
                <div class="col-sm-3 col-3">
                  <img src="assets/img/proyectos/iconpy10.png" class="img-fluid iconoimg">
                </div>
                <div class="col-sm-9 col-9">
                  <div class="subtitu2">
                    <p> <?php echo $rssql->fields["titulo"]; ?></p>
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
                  <div class="tab-pane fade show active" id="pills-esp4" role="tabpanel" aria-labelledby="pills-esp4-tab">
                    <?php echo $rssql->fields["texto1"]; ?>
                  </div>
                  <div class="tab-pane fade" id="pills-eng4" role="tabpanel" aria-labelledby="pills-eng4-tab">
                    <?php echo $rssql->fields["texto1en"]; ?>
                  </div>
                </div>
                <div class="b-height15"></div>
              </div>
            </div>
          </div>
</section>


<section>
  <div class="b-height45"></div>
  <div class="container">
    <div class="b-width80 box-center">
      <div class="row">
        <div class="col-sm-6">
          <div class="subtInt">
            <h2>Proyectos</h2>
            <span class="lineInt backmentaint"></span>
          </div>
        </div>

        <div class="col-sm-6">
          <p class="textparrafo">
            Consulte la información relacionada con los proyectos
            ejecutados, de acuerdo a la clasificación establecida en los
            objetivos de la Ley 118 de 1994.
          </p>
        </div>
      </div>

      <div class="b-height15"></div>
      <form class="form-int" name="form1" id="form1" method="POST" action="proyectos?reporte=1">
        <div class="row">
          <div class="col-sm-4">

            <select class="selec-report select2" name="ano[]" id="ano" multiple="multiple" data-placeholder="Año" style="width: 100%;">

              <?php while (!$ano->EOF) {   ?>

                <option value="<?php echo $ano->fields["ano"]; ?>" <?php if ((is_array($_POST["ano"] ?? null) && in_array($ano->fields["ano"], $_POST["ano"]))) { ?> selected="" <?php } ?>><?php echo $ano->fields["ano"]; ?></option>

              <?php $ano->MoveNext();
              }  ?>

            </select>
          </div>
          <div class="col-sm-4">
            <select class="selec-report select2" name="ejecutor[]" id="ejecutor" multiple="multiple" data-placeholder="Ejecutor" style="width: 100%;">

              <?php while (!$ejecutor->EOF) {   ?>

                <option value="<?php echo $ejecutor->fields["ejecutor"]; ?>" <?php if ((is_array($_POST["ejecutor"] ?? null) && in_array($ejecutor->fields["ejecutor"], $_POST["ejecutor"]))) { ?> selected="" <?php } ?>><?php echo utf8_encode($ejecutor->fields["ejecutor"]); ?></option>

              <?php $ejecutor->MoveNext();
              }  ?>

            </select>
          </div>
          <div class="col-sm-4">
            <select class="selec-report select2" name="departamento[]" id="departamento" multiple="multiple" data-placeholder="Departamento" style="width: 100%;">

              <?php while (!$departamento->EOF) {   ?>

                <option value="<?php echo $departamento->fields["departamento"]; ?>" <?php if ((is_array($_POST["departamento"] ?? null) && in_array($departamento->fields["departamento"], $_POST["departamento"]))) { ?> selected="" <?php } ?>><?php echo utf8_encode($departamento->fields["departamento"]); ?></option>

              <?php $departamento->MoveNext();
              }  ?>

            </select>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-4">
            <select class="selec-report select2" name="linea[]" id="linea" multiple="multiple" data-placeholder="Linea" style="width: 100%;">

              <?php while (!$linea->EOF) {   ?>

                <option value="<?php echo $linea->fields["linea"]; ?>" <?php if ((is_array($_POST["linea"] ?? null) && in_array($linea->fields["linea"], $_POST["linea"]))) { ?> selected="" <?php } ?>><?php echo utf8_encode($linea->fields["linea"]); ?></option>

              <?php $linea->MoveNext();
              }  ?>

            </select>

          </div>

          <div class="col-sm-4">
            <select class="selec-report select2" name="programa[]" id="programa" multiple="multiple" data-placeholder="Programa" style="width: 100%;">

              <?php while (!$prog->EOF) {   ?>

                <option value="<?php echo $prog->fields["programa"]; ?>" <?php if ((is_array($_POST["programa"] ?? null) && in_array($prog->fields["programa"], $_POST["programa"]))) { ?> selected="" <?php } ?>><?php echo utf8_encode($prog->fields["programa"]); ?></option>

              <?php $prog->MoveNext();
              }
              $prog->Move(0); ?>

            </select>
          </div>

          <div class="col-sm-4">
            <select class="selec-report select2" name="tipor" id="tipor" style="width: 100%;">



              <option value="programa" <?php if ($_POST["tipor"] == 'programa') {
                                          echo "selected";
                                        } ?>>Presentar Reporte Por Programa</option>

              <option value="ano" <?php if ($_POST["tipor"] == 'ano') {
                                    echo "selected";
                                  } ?>>Presentar Reporte Por Año</option>
              <option value="departamento" <?php if ($_POST["tipor"] == 'departamento') {
                                              echo "selected";
                                            } ?>>Presentar Reporte Por Departamento</option>
              <option value="ejecutor" <?php if ($_POST["tipor"] == 'ejecutor') {
                                          echo "selected";
                                        } ?>>Presentar Reporte Por Ejecutor</option>
              <option value="linea" <?php if ($_POST["tipor"] == 'linea') {
                                      echo "selected";
                                    } ?>>Presentar Reporte Por Linea</option>

            </select>
          </div>
        </div>
        <div class="btn-rectangulo btn-rectangulo-azul">
          <a href="javascript:;" onclick="document.getElementById('form1').submit();">
            <span>Filtrar</span>
            <i class="icon i-arrow-large-right"></i>
          </a>
        </div>
      </form>

      <div class="b-height30"></div>
      <h2 class="treport">Reporte Por <?php echo $_POST["tipor"]; ?></h2>
      <span class="btgris">
        <button>Exportar a xlsx</button>
      </span>
      <span class="btgris">
        <button>Exportar a txt</button>
      </span>
      <span class="btgris">
        <button>Exportar a csv</button>
      </span>
      <span class="btgris">
        <button>Exportar a PDF</button>
      </span>
      <div class="b-height30"></div>
      <div class="table-responsive">
        <table class="table tabladatos01 table-borderless">
          <thead>
            <tr class="boredrtr">
              <th> <?php echo $_POST["tipor"]; ?></th>
              <th>Numero Beneficiaros</th>
              <th>Valor Total</th>
              <th>Aporte FNFH</th>
            </tr>

          </thead>
          <tbody>

            <?php

            $beneficiario = 0;

            $valor = 0;

            $aporte = 0;

            $objreporte = new reportesModel();


            while (!$programa->EOF) {

              $salebeneficiarios = $objreporte->reportebeneficiarios($programa->fields["" . $_POST["tipor"]], $_POST["ano"], $_POST["ejecutor"], $_POST["departamento"], $_POST["linea"], $_POST["programa"], $_POST["tipor"]);
              $salevalor = $objreporte->reportevalor($programa->fields["" . $_POST["tipor"]], $_POST["ano"], $_POST["ejecutor"], $_POST["departamento"], $_POST["linea"], $_POST["programa"], $_POST["tipor"]);
              //    $saleaporte = $this->obj->reporteaporte($programa->fields["programa"], $_POST["ano"], $_POST["ejecutor"], $_POST["departamento"]);
              $saleaporte = $objreporte->reporteaporte($programa->fields["" . $_POST["tipor"]], $_POST["ano"], $_POST["ejecutor"], $_POST["departamento"], $_POST["linea"], $_POST["programa"], $_POST["tipor"]);

              //$deben = $this->obj->debenxescuela($saleescuela->fields["id"]);

              // $platadeben = $this->obj->platadebenxescuela($saleescuela->fields["id"]);

              //$platapago = $this->obj->plataxescuela($saleescuela->fields["id"]);
              $vbeneficiario = 0;
              $vvalor = 0;
              $vaporte = 0;
              if ($salebeneficiarios->fields["total"] > 0) {

                $vbeneficiario = $salebeneficiarios->fields["total"];
              }
              if ($salevalor->fields["total"] > 0) {

                $vvalor = $salevalor->fields["total"];
              }
              if ($saleaporte->fields["total"] > 0) {

                $vaporte = $saleaporte->fields["total"];
              }
              $arrvalorescuelab["" . $programa->fields["" . $_POST["tipor"]]] = $vbeneficiario;
              $arrvalorescuelav["" . $programa->fields["" . $_POST["tipor"]]] = $vvalor;
              $arrvalorescuelaa["" . $programa->fields["" . $_POST["tipor"]]] = $vaporte;
              $beneficiario = $beneficiario + $vbeneficiario;
              $valor = $valor + $vvalor;
              $aporte = $aporte + $vaporte;

            ?>

              <tr>

                <td><?php echo utf8_encode($programa->fields["" . $_POST["tipor"]]);
                    ?></td>

                <td><?php echo number_format($vbeneficiario, 0, ',', '.');
                    ?></td>

                <td><?php echo number_format($vvalor, 0, ',', '.');
                    ?></td>
                <td><?php echo number_format($vaporte, 0, ',', '.');
                    ?></td>






              </tr>

            <?php

              // $aldiat = $aldiat + $saleescuela->fields["num"];

              // $debet = $debet + $deben->fields["num"];

              // $pagadot = $pagadot + $platapago->fields["num"];

              // $pagadodebet = $pagadodebet + $platadeben->fields["num"];

              $programa->MoveNext();
            }

            $programa->Move(0); ?>

          </tbody>
          <tfoot>
            <tr>
              <th><strong>Totales</strong></th>

              <th><?php echo number_format($beneficiario, 0, ',', '.');
                  ?></th>

              <th><?php echo number_format($valor, 0, ',', '.');;
                  ?></th>

              <th><?php echo number_format($aporte, 0, ',', '.');;
                  ?></th>
            </tr>
          </tfoot>
        </table>
      </div>
      <hr class="hrblue">
    </div><!-- fin an85======-->
  </div><!-- fin container======-->
  <div class="b-height30"></div>
</section>

<section>
  <div class="container-fluid">
    <div class="anchogrande box-center">
      <div class="row">
        <div class="col-sm-4">
          <h2 class="titugrafi">
            Números de Beneficiarios
          </h2>
          <div class="b-height15"></div>
          <div class="row">
            <div class="col-8">
              <canvas id="pieChart" height="193"></canvas>
            </div>

            <div class="col-4">
              <ul class="chart-legend clearfix">

                <?php
                $programa = $objreporte1->programa($_POST["tipor"]);
                while (!$programa->EOF) { ?>

                  <li><i class="fa fa-circle-o " style="color:<?php echo $arrprogcolor[] = $programa->fields["color"];  ?>"></i> <?php echo $arrprog[] = utf8_encode($programa->fields["" . $_POST["tipor"]]);  ?></li>

                <?php

                  $programa->MoveNext();
                }

                $programa->Move(0);

                ?>

              </ul>
            </div>
          </div>
        </div>

        <div class="col-sm-4">
          <h2 class="titugrafi">
            Aporte FNFH
          </h2>
          <div class="b-height15"></div>
          <div class="row">
            <div class="col-8">
              <canvas id="pieChart3" height="193"></canvas>
            </div>
            <div class="col-4">
              <ul class="chart-legend clearfix">

                <?php
                $z = 0;
                foreach ($arrprog as $arr) { ?>

                  <li><i class="fa fa-circle-o " style="color:<?php echo $arrprogcolor[$z];  ?>"></i> <?php echo $arr;  ?></li>

                <?php
                  $z++;
                }

                ?>

              </ul>
            </div>
          </div>
        </div>

        <div class="col-sm-4">
          <h2 class="titugrafi">
            Valor Total
          </h2>
          <div class="b-height15"></div>
          <div class="row">
            <div class="col-8">
              <canvas id="pieChart2" height="193"></canvas>
            </div>
            <div class="col-4">
              <ul class="chart-legend clearfix">

                <?php
                $z = 0;
                foreach ($arrprog as $arr) { ?>

                  <li><i class="fa fa-circle-o " style="color:<?php echo $arrprogcolor[$z];  ?>"></i> <?php echo $arr;  ?></li>

                <?php
                  $z++;
                }

                ?>

              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="b-height45"></div>
  <div class="container">
    <div class="b-width80 box-center">
      <hr class="hrblue">
      <div class="b-height15"></div>
      <h2 class="titugrafi tleft">
        Comparativa En Barras
      </h2>
      <div class="b-height30"></div>
      <div class="box-img">
        <canvas id="barChart"></canvas>
      </div>
      <div class="b-height45"></div>
    </div><!-- fin an85======-->
  </div><!-- fin container======-->
</section>

<a id="Seguimiento"></a>
<section class="titulos">
  <a id="programas"></a>
  <div class="b-height60"></div>
  <div class="container">
    <div class="b-width80 box-center">
      <div class="intitulo middle">
        <img src="assets/img/proyectos/iconpy01.png" class="img-fluid">
        <h2 class="intMenta"><?php $rssql->MoveNext();
                              echo $rssql->fields["titulo"]; ?></h2>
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
        <img src="<?php echo $rssql->fields["img"]; ?>" class="img-fluid d-block w-100">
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

<section>
  <div class="b-height15"></div>
  <div class="container">
    <div class="b-width80 box-center">
      <h2 class="treport">Informe Anual</h2>

      <?php while (!$informeanual->EOF) { ?>
        <div class="collTnt verazul">
          <div class="row sinespa">
            <div class="col-sm-2 align-self-center sinespa">
              <div class="middle" style="padding: 0:">
                <img src="assets/img/proyectos/flechita-azul.png" class="img-fluid">
                <h2 class="numeroa"><?php echo $informeanual->fields["ano"]; ?></h2>
              </div>
            </div>
            <div class="col-sm-9 col-10 align-self-center sinespa">
              <p><?php echo $informeanual->fields["titulo"]; ?></p>
            </div>
            <div class="col-sm-1 col-2">
              <div class="d-flex justify-content-between">
                <!-- boton descargar azul -->
                <div class="btn-circulo btn-circulo-azul">
                  <a target="_blank" href="<?php if ($informeanual->fields["vinculo"] != "") {
                                              echo $informeanual->fields["vinculo"];
                                            } else {
                                              echo $informeanual->fields["archivo"];
                                            } ?>">
                    <i class="icon i-arrow-short-down"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>

      <?php $informeanual->MoveNext();
      } ?>
      <!--  <div class="espaciointernotabla">
        <div class="d-flex align-items-center">
          <p class="intMenta mb-0"><strong>Ver más informes</strong></p>
          <div class="btn-circulo-solido btn-circulo-solido-amarillo">
            <button role="button">
              <i class="icon i-ver-mas"></i>
            </button>
          </div>
        </div>
      </div>-->
    </div><!-- 80% =======-->
  </div>
</section>

<section>
  <div class="container">
    <div class="b-width80 box-center">
      <div class="b-height60"></div>
      <h2 class="treport">Informe Semestral</h2>

      <?php while (!$anosemestral->EOF) {

        $semestre = $db->Execute("SELECT * FROM informeproyectos WHERE estado=1 AND tipo=0 AND ano=" . $anosemestral->fields["ano"] . " ORDER BY ano DESC");

      ?>

        <div class="c-coll collTnt">
          <div class="row sinespa">
            <div class="col-sm-2 sinespa">
              <span style="bottom: 9px; position: relative; display: inline-block;">
                <img src="assets/img/proyectos/flechita-azul.png" class="img-fluid">
              </span>
              <span class="td1-tb1"><?php echo $anosemestral->fields["ano"]; ?></span>
            </div>
            <div class="col-sm-9">
              <div id="btnproyectos<?php echo $anosemestral->fields["ano"]; ?>" class="contenido mostrarInt" style="visibility: visible;">
                <div class="b-height8"></div>
                <div class="row sinespa">
                  <div class="col-sm-11  col-10 align-self-center sinespa">
                    <p class="Pgrandcollp"><?php echo $semestre->fields["titulo"]; ?></p>
                  </div>
                  <div class="col-sm-1 col-2 align-self-center sinespa">
                    <div class="btn-circulo btn-circulo-azul" style=" margin: 0 !important">
                      <a class="sinespa" target="_blank" href="<?php if ($semestre->fields["vinculo"] != "") {
                                                                  echo $semestre->fields["vinculo"];
                                                                } else {
                                                                  echo $semestre->fields["archivo"];
                                                                } ?>">

                        <i class="icon i-arrow-short-down"></i>
                      </a>
                    </div>
                  </div>
                </div>
                <hr>
                <?php $semestre->MoveNext();
                while (!$semestre->EOF) { ?>
                  <div class="b-height4"></div>
                  <div class="row sinespa">
                    <div class="col-sm-11 col-10  align-self-center sinespa">
                      <p class="Pgrandcollp"><?php echo $semestre->fields["titulo"]; ?></p>
                    </div>
                    <div class="col-sm-1 col-2 align-self-center sinespa">
                      <div class="btn-circulo btn-circulo-azul" style=" margin: 0 !important">
                        <a class="sinespa" target="_blank" href="<?php if ($semestre->fields["vinculo"] != "") {
                                                                    echo $semestre->fields["vinculo"];
                                                                  } else {
                                                                    echo $semestre->fields["archivo"];
                                                                  } ?>">
                          <i class="icon i-arrow-short-down"></i>
                        </a>
                      </div>
                    </div>
                  </div>
                  <hr>

                <?php $semestre->MoveNext();
                } ?>
              </div>
            </div>
            <div class="col-sm-1 pc">
              <div class="align-self-right">
                <div class="btn-circulo btn-circulo-masmenos btn-circulo-azul">
                  <button role="button" class="btn-coll" data-targetcoll="btnproyectos<?php echo $anosemestral->fields["ano"]; ?>"></button>
                </div>
              </div>
            </div>
          </div>
        </div>

      <?php $anosemestral->MoveNext();
      } ?>




    </div>
  </div>
  </div>
</section>
<div class="b-height15"></div>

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
            <!-- <a href="#" class="boton2"> <img src="assets/img/Grupo 4616.png"></a>-->
          </div>
        </div>
      </div>
      <?php $banners->MoveNext();
      if ($banners->fields["estado"] == 1) { ?>
        <a target="_blank" href="<?php echo $banners->fields["vinculo"]; ?>"> <img src="<?php
                                                                                        echo $banners->fields["img"]; ?>" class="back-imgboot"></a>
      <?php } ?>
    </div>
  </div>
</section>
<script>
  $('.select2').select2();


  //1 chart
  var pieChartCanvas = $('#pieChart').get(0).getContext('2d');

  var pieChart = new Chart(pieChartCanvas);

  var PieData = [



    <?php

    $programa = $objreporte1->programa($_POST["tipor"]);
    while (!$programa->EOF) { ?>

      {

        value: <?php echo  $arrvalorescuelab["" . $programa->fields["" . $_POST["tipor"]]]; ?>,

        color: '<?php echo $programa->fields["color"]; ?>',

        highlight: '<?php echo $programa->fields["color"]; ?>',

        label: '<?php echo utf8_encode($programa->fields["" . $_POST["tipor"]]); ?>'

      },
    <?php

      $programa->MoveNext();
    }

    $programa->Move(0);

    ?>

  ];

  var pieOptions = {

    // Boolean - Whether we should show a stroke on each segment

    segmentShowStroke: true,

    // String - The colour of each segment stroke

    segmentStrokeColor: '#fff',

    // Number - The width of each segment stroke

    segmentStrokeWidth: 1,

    // Number - The percentage of the chart that we cut out of the middle

    percentageInnerCutout: 50, // This is 0 for Pie charts

    // Number - Amount of animation steps

    animationSteps: 100,

    // String - Animation easing effect

    animationEasing: 'easeOutBounce',

    // Boolean - Whether we animate the rotation of the Doughnut

    animateRotate: true,

    // Boolean - Whether we animate scaling the Doughnut from the centre

    animateScale: false,

    // Boolean - whether to make the chart responsive to window resizing

    responsive: true,

    // Boolean - whether to maintain the starting aspect ratio or not when responsive, if set to false, will take up entire container

    maintainAspectRatio: false,

    // String - A legend template

    legendTemplate: '<ul class=\'<%=name.toLowerCase()%>-legend\'><% for (var i=0; i<segments.length; i++){%><li><span style=\'background-color:<%=segments[i].fillColor%>\'></span><%if(segments[i].label){%><%=segments[i].label%><%}%></li><%}%></ul>',

    // String - A tooltip template

    tooltipTemplate: '<%=value %> <%=label%>'

  };

  // Create pie or douhnut chart

  // You can switch between pie and douhnut using the method below.

  pieChart.Doughnut(PieData, pieOptions);








  //chart 2
  var pieChartCanvas = $('#pieChart2').get(0).getContext('2d');

  var pieChart = new Chart(pieChartCanvas);

  var PieData = [



    <?php

    $programa = $objreporte1->programa($_POST["tipor"]);
    while (!$programa->EOF) { ?>

      {

        value: <?php echo  $arrvalorescuelav["" . $programa->fields["" . $_POST["tipor"]]]; ?>,

        color: '<?php echo $programa->fields["color"]; ?>',

        highlight: '<?php echo $programa->fields["color"]; ?>',

        label: '<?php echo utf8_encode($programa->fields["" . $_POST["tipor"]]); ?>'

      },
    <?php

      $programa->MoveNext();
    }

    $programa->Move(0);

    ?>

  ];

  var pieOptions = {

    // Boolean - Whether we should show a stroke on each segment

    segmentShowStroke: true,

    // String - The colour of each segment stroke

    segmentStrokeColor: '#fff',

    // Number - The width of each segment stroke

    segmentStrokeWidth: 1,

    // Number - The percentage of the chart that we cut out of the middle

    percentageInnerCutout: 50, // This is 0 for Pie charts

    // Number - Amount of animation steps

    animationSteps: 100,

    // String - Animation easing effect

    animationEasing: 'easeOutBounce',

    // Boolean - Whether we animate the rotation of the Doughnut

    animateRotate: true,

    // Boolean - Whether we animate scaling the Doughnut from the centre

    animateScale: false,

    // Boolean - whether to make the chart responsive to window resizing

    responsive: true,

    // Boolean - whether to maintain the starting aspect ratio or not when responsive, if set to false, will take up entire container

    maintainAspectRatio: false,

    // String - A legend template

    legendTemplate: '<ul class=\'<%=name.toLowerCase()%>-legend\'><% for (var i=0; i<segments.length; i++){%><li><span style=\'background-color:<%=segments[i].fillColor%>\'></span><%if(segments[i].label){%><%=segments[i].label%><%}%></li><%}%></ul>',

    // String - A tooltip template

    tooltipTemplate: '<%=value %> <%=label%>'

  };

  // Create pie or douhnut chart

  // You can switch between pie and douhnut using the method below.

  pieChart.Doughnut(PieData, pieOptions);





  //chart 3

  var pieChartCanvas = $('#pieChart3').get(0).getContext('2d');

  var pieChart = new Chart(pieChartCanvas);

  var PieData = [



    <?php
    $programa = $objreporte1->programa($_POST["tipor"]);
    while (!$programa->EOF) { ?>

      {

        value: <?php echo  $arrvalorescuelaa["" . $programa->fields["" . $_POST["tipor"]]]; ?>,

        color: '<?php echo $programa->fields["color"]; ?>',

        highlight: '<?php echo $programa->fields["color"]; ?>',

        label: '<?php echo utf8_encode($programa->fields["" . $_POST["tipor"]]); ?>'

      },
    <?php

      $programa->MoveNext();
    }

    $programa->Move(0);

    ?>

  ];

  var pieOptions = {

    // Boolean - Whether we should show a stroke on each segment

    segmentShowStroke: true,

    // String - The colour of each segment stroke

    segmentStrokeColor: '#fff',

    // Number - The width of each segment stroke

    segmentStrokeWidth: 1,

    // Number - The percentage of the chart that we cut out of the middle

    percentageInnerCutout: 50, // This is 0 for Pie charts

    // Number - Amount of animation steps

    animationSteps: 100,

    // String - Animation easing effect

    animationEasing: 'easeOutBounce',

    // Boolean - Whether we animate the rotation of the Doughnut

    animateRotate: true,

    // Boolean - Whether we animate scaling the Doughnut from the centre

    animateScale: false,

    // Boolean - whether to make the chart responsive to window resizing

    responsive: true,

    // Boolean - whether to maintain the starting aspect ratio or not when responsive, if set to false, will take up entire container

    maintainAspectRatio: false,

    // String - A legend template

    legendTemplate: '<ul class=\'<%=name.toLowerCase()%>-legend\'><% for (var i=0; i<segments.length; i++){%><li><span style=\'background-color:<%=segments[i].fillColor%>\'></span><%if(segments[i].label){%><%=segments[i].label%><%}%></li><%}%></ul>',

    // String - A tooltip template

    tooltipTemplate: '<%=value %> <%=label%>'

  };

  // Create pie or douhnut chart

  // You can switch between pie and douhnut using the method below.

  pieChart.Doughnut(PieData, pieOptions);



  //barras
  //-------------
  //- BAR CHART -
  //-------------

  var areaChartData = {
    labels: [<?php
              $programa = $objreporte1->programa($_POST["tipor"]);
              setlocale(LC_TIME, 'es_ES');
              while (!$programa->EOF) {


              ?> '<?php echo utf8_encode($programa->fields["" . $_POST["tipor"]]); ?>',
      <?php
                $programa->MoveNext();
              }
              $programa->Move(0);


      ?>
    ],
    datasets: [
      <?php for ($s = 1; $s <= 3; $s++) {
        if ($s == 1) {

          $nomb = "numero de beneficiarios";
          $color = "#FF5733";
        }
        if ($s == 2) {

          $nomb = "valor total";
          $color = "#FFE633";
        }
        if ($s == 3) {
          $color = "#33FF46";
          $nomb = "aporte fnfh";
        }



      ?>



        {
          label: '<?php echo $nomb; ?>',
          fillColor: '<?php echo $color; ?>',
          strokeColor: '<?php echo $color; ?>',
          pointColor: '<?php echo $color; ?>',
          pointStrokeColor: '<?php echo $color; ?>',
          pointHighlightFill: '#fff',
          pointHighlightStroke: '<?php echo $color; ?>',
          data: [
            <?php
            $programa = $objreporte1->programa($_POST["tipor"]);
            while (!$programa->EOF) {


            ?> <?php
                if ($s == 1) {
                  echo $arrvalorescuelab["" . $programa->fields["" . $_POST["tipor"]]];
                }

                if ($s == 2) {
                  echo $arrvalorescuelav["" . $programa->fields["" . $_POST["tipor"]]];
                }
                if ($s == 3) {
                  echo $arrvalorescuelaa["" . $programa->fields["" . $_POST["tipor"]]];
                }
                ?>,
            <?php
              $programa->MoveNext();
            }
            $programa->Move(0);
            ?>
          ]
        },

      <?php


      }



      ?>

    ]
  }

  var barChartCanvas = $('#barChart').get(0).getContext('2d')
  var barChart = new Chart(barChartCanvas)
  var barChartData = areaChartData
  //  barChartData.datasets[1].fillColor = '#00a65a'
  //  barChartData.datasets[1].strokeColor = '#00a65a'
  //  barChartData.datasets[1].pointColor = '#00a65a'
  var barChartOptions = {
    //Boolean - Whether the scale should start at zero, or an order of magnitude down from the lowest value
    scaleBeginAtZero: true,
    //Boolean - Whether grid lines are shown across the chart
    scaleShowGridLines: true,
    //String - Colour of the grid lines
    scaleGridLineColor: 'rgba(0,0,0,.05)',
    //Number - Width of the grid lines
    scaleGridLineWidth: 1,
    //Boolean - Whether to show horizontal lines (except X axis)
    scaleShowHorizontalLines: true,
    //Boolean - Whether to show vertical lines (except Y axis)
    scaleShowVerticalLines: true,
    //Boolean - If there is a stroke on each bar
    barShowStroke: true,
    //Number - Pixel width of the bar stroke
    barStrokeWidth: 2,
    //Number - Spacing between each of the X value sets
    barValueSpacing: 5,
    //Number - Spacing between data sets within X values
    barDatasetSpacing: 1,
    //String - A legend template
    legendTemplate: '<ul class="<%=name.toLowerCase()%>-legend"><% for (var i=0; i<datasets.length; i++){%><li><span style="background-color:<%=datasets[i].fillColor%>"></span><%if(datasets[i].label){%><%=datasets[i].label%><%}%></li><%}%></ul>',
    //Boolean - whether to make the chart responsive
    responsive: true,
    maintainAspectRatio: true
  }

  barChartOptions.datasetFill = false
  barChart.Bar(barChartData, barChartOptions)
</script>