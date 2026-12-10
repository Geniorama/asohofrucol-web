<!-- Ajustes medianos 2026 (R07/R10): Chart.js 4 aislado como window.Chart4; window.Chart sigue siendo la v1 del sitio -->
<script>window.__asChart1 = window.Chart;</script>
<script src="assets/js/chart4/chart.umd.min.js"></script>
<script>window.Chart4 = window.Chart; window.Chart = window.__asChart1;</script>
<script src="assets/js/ajustes-graficas.js?v=1"></script>
<?php
$banners = $db->Execute("SELECT * FROM bannersHome WHERE seccion=4");
$rssql = $db->Execute("SELECT * FROM contenidos WHERE seccion=4");
$rssqlnuevo = $db->Execute("SELECT * FROM contenidos WHERE seccion=4 AND estado=1 AND nuevocontenido=1");
$direcciones = $db->Execute("SELECT departamentos.codigo FROM directoriooficinas LEFT JOIN departamentos ON departamentos.id=directoriooficinas.departamento_id WHERE directoriooficinas.estado=1");

class reportesModel{

	public $db;

	function __construct(){
		$this->db = ADONewConnection('odbc_mssql');
		$this->db->Connect('Driver={SQL Server};Server=WIN-S48BPHQLBM1\PAGINAWEB;Database=asohofrucol;', 'sa', 'As0h0fruc01');
		$this->db->SetFetchMode(ADODB_FETCH_ASSOC);
		$this->db->setCharset('utf8');
	}

	function __destruct(){$this->db->close();}

	public function reportearea($programa, $ano,$departamento, $linea, $intervalo, $tipor){
		$where = "";
		if(count($ano) > 0 && $ano != " "){$where .= " AND ano IN ('" . implode("','", $ano) . "')";}
		if(count($intervalo) > 0 && $intervalo != " "){$where .= " AND intervalo IN ('" . implode("','", $intervalo) . "')";}
		if(count($departamento) > 0 && $departamento != " "){$where .= " AND departamento IN ('" . implode("','", $departamento) . "')";}
		if(count($linea) > 0 && $linea != " "){$where .= " AND linea IN ('" . implode("','", $linea) . "')";}
		if(count($progr) > 0 && $progr != " "){$where .= " AND programa IN ('" . implode("','", $progr) . "')";}
		$sql = "SELECT SUM(area) as total FROM area WHERE " . $tipor . " = '" . $programa . "' " . $where;
		return $this->db->Execute($sql);
	}


	public function reportecaract($programa,$ano, $genero,$departamento, $edad, $escolaridad,$etnia, $tipor){
		$where = "";
		if(count($ano) > 0 && $ano != " "){$where .= " AND col2 IN ('" . implode("','", $ano) . "')";}
		if(count($genero) > 0 && $genero != " "){$where .= " AND col4 IN ('" . implode("','", $genero) . "')";}
		if(count($edad) > 0 && $edad != " "){$where .= " AND col11 IN ('" . implode("','", $intervalo) . "')";}
		if(count($departamento) > 0 && $departamento != " "){$where .= " AND col3 IN ('" . implode("','", $departamento) . "')";}
		if(count($escolaridad) > 0 && $escolaridad != " "){$where .= " AND col15 IN ('" . implode("','", $linea) . "')";}
		if(count($etnia) > 0 && $etnia != " "){$where .= " AND col8 IN ('" . implode("','", $progr) . "')";}
		$sql = "SELECT count(*) as total FROM caracterizacion WHERE " . $tipor . " = '" . $programa . "' " . $where;
		return $this->db->Execute($sql);
	}

	public function reportevictima($programa,$ano, $genero,$departamento, $edad, $escolaridad,$etnia, $tipor){
		$where = "";
		if(count($ano) > 0 && $ano != " "){$where .= " AND col2 IN ('" . implode("','", $ano) . "')";}
		if(count($genero) > 0 && $genero != " "){$where .= " AND col4 IN ('" . implode("','", $genero) . "')";}
		if(count($edad) > 0 && $edad != " "){$where .= " AND col11 IN ('" . implode("','", $intervalo) . "')";}
		if(count($departamento) > 0 && $departamento != " "){$where .= " AND col3 IN ('" . implode("','", $departamento) . "')";}
		if(count($escolaridad) > 0 && $escolaridad != " "){$where .= " AND col15 IN ('" . implode("','", $linea) . "')";}
		if(count($etnia) > 0 && $etnia != " "){$where .= " AND col8 IN ('" . implode("','", $progr) . "')";}
		$sql = "SELECT count(*) as total FROM caracterizacion WHERE col10='Si' AND " . $tipor . " = '" . $programa . "' " . $where;
		return $this->db->Execute($sql);
	}

	public function reportedesplazado($programa,$ano, $genero,$departamento, $edad, $escolaridad,$etnia, $tipor){
		$where = "";
		if(count($ano) > 0 && $ano != " "){$where .= " AND col2 IN ('" . implode("','", $ano) . "')";}
		if(count($genero) > 0 && $genero != " "){$where .= " AND col4 IN ('" . implode("','", $genero) . "')";}
		if(count($edad) > 0 && $edad != " "){$where .= " AND col11 IN ('" . implode("','", $intervalo) . "')";}
		if(count($departamento) > 0 && $departamento != " "){$where .= " AND col3 IN ('" . implode("','", $departamento) . "')";}
		if(count($escolaridad) > 0 && $escolaridad != " "){$where .= " AND col15 IN ('" . implode("','", $linea) . "')";}
		if(count($etnia) > 0 && $etnia != " "){$where .= " AND col8 IN ('" . implode("','", $progr) . "')";}
		$sql = "SELECT count(*) as total FROM caracterizacion WHERE col9='Si' AND " . $tipor . " = '" . $programa . "' " . $where;
		return $this->db->Execute($sql);
	}

	//public function ano(){$sql = "SELECT ano  FROM area GROUP BY ano";return $this->db->Execute($sql);} **//agrupar sin ordenar
  //public function linea(){$sql = "SELECT linea FROM area WHERE LEN(linea)<22  GROUP BY linea";return $this->db->Execute($sql);} **//agrupar sin ordenar
  //public function departamento(){$sql = "SELECT departamento  FROM area GROUP BY departamento";return $this->db->Execute($sql);} **//agrupar sin ordenar

  public function ano(){$sql = "SELECT DISTINCT ano FROM area ORDER BY ano ASC";return $this->db->Execute($sql);}  
  public function linea(){$sql = "SELECT DISTINCT linea FROM area WHERE LEN(linea)<22  ORDER BY linea ASC";return $this->db->Execute($sql);}
  public function departamento(){$sql = "SELECT DISTINCT departamento  FROM area ORDER BY departamento ASC";return $this->db->Execute($sql);}
  public function intervalo(){$sql = "SELECT intervalo  FROM area GROUP BY intervalo";return $this->db->Execute($sql);}


	//public function ano1(){$sql = "SELECT col2  FROM caracterizacion GROUP BY col2";return $this->db->Execute($sql);} **//agrupar sin ordenar
  //public function departamento1(){$sql = "SELECT col3  FROM caracterizacion GROUP BY col3";return $this->db->Execute($sql);}  **//agrupar sin ordenar
  //public function escolaridad(){$sql = "SELECT col5  FROM caracterizacion GROUP BY col5";return $this->db->Execute($sql);} **//agrupar sin ordenar

  public function ano1(){$sql = "SELECT DISTINCT col2 FROM caracterizacion ORDER BY col2 ASC";return $this->db->Execute($sql);}
  public function departamento1(){$sql = "SELECT DISTINCT col3  FROM caracterizacion ORDER BY col3 ASC";return $this->db->Execute($sql);}
	public function genero(){$sql = "SELECT col4  FROM caracterizacion GROUP BY col4";return $this->db->Execute($sql);}
  public function escolaridad(){$sql = "SELECT DISTINCT col5  FROM caracterizacion ORDER BY col5 ASC";return $this->db->Execute($sql);}
	public function edad(){$sql = "SELECT col11  FROM caracterizacion GROUP BY col11";return $this->db->Execute($sql);}
	public function etnia(){$sql = "SELECT col8  FROM caracterizacion GROUP BY col8";return $this->db->Execute($sql);}	

	public function programa($tipoprog = "departamento"){
		//if($tipoprog == "intervalo"){$sql = "SELECT intervalo FROM area GROUP BY intervalo";}
		//if($tipoprog == "ano"){$sql = "SELECT ano  FROM area GROUP BY ano";} **Orden cronologico vista año
		//if($tipoprog == "departamento"){$sql = "SELECT departamento FROM area GROUP BY departamento";} **Orden alfabetico vista departamento    
		//if($tipoprog == "linea"){$sql = "SELECT linea FROM area WHERE LEN(linea)<22  GROUP BY linea";} **Orden alfabetico vista linea

    if($tipoprog == "intervalo"){$sql = "SELECT DISTINCT intervalo FROM area ORDER BY intervalo ASC";}
		if($tipoprog == "ano"){$sql = "SELECT DISTINCT ano  FROM area ORDER BY ano ASC";}		
    if($tipoprog == "departamento"){$sql = "SELECT DISTINCT departamento FROM area ORDER BY departamento ASC";}
		if($tipoprog == "linea"){$sql = "SELECT DISTINCT linea FROM area WHERE LEN(linea)<22 ORDER BY linea ASC";}

	return $this->db->Execute($sql);
	}

	public function programa2($tipoprog = "col2"){
		//if($tipoprog == "col2"){$sql = "SELECT col2 FROM caracterizacion GROUP BY col2";} **Orden cronologico vista año
    //if($tipoprog == "col3"){$sql = "SELECT col3  FROM caracterizacion GROUP BY col3";} **Orden alfabetico vista departamento 
		//if($tipoprog == "col4"){$sql = "SELECT col4 FROM caracterizacion GROUP BY col4";} **Orden alfabetico vista genero 
		//if($tipoprog == "col5"){$sql = "SELECT col5 FROM caracterizacion GROUP BY col5";} **Orden alfabetico vista escolaridad 
		//if($tipoprog == "col11"){$sql = "SELECT col11 FROM caracterizacion GROUP BY col11";} **Orden alfabetico vista edad 
		//if($tipoprog == "col8"){$sql = "SELECT col8 FROM caracterizacion GROUP BY col8";} **Orden alfabetico vista etnia 

    if($tipoprog == "col2"){$sql = "SELECT DISTINCT col2 FROM caracterizacion ORDER BY col2 ASC";}
    if($tipoprog == "col3"){$sql = "SELECT DISTINCT col3  FROM caracterizacion ORDER BY col3 ASC";}
		if($tipoprog == "col4"){$sql = "SELECT DISTINCT col4 FROM caracterizacion ORDER BY col4 ASC";}
		if($tipoprog == "col5"){$sql = "SELECT DISTINCT col5 FROM caracterizacion ORDER BY col5 ASC";}
		if($tipoprog == "col11"){$sql = "SELECT DISTINCT col11 FROM caracterizacion ORDER BY col11 ASC";}
		if($tipoprog == "col8"){$sql = "SELECT DISTINCT col8 FROM caracterizacion ORDER BY col8 ASC";}

		return $this->db->Execute($sql);
	}

}

$objreporte1 = new reportesModel();

if(!isset($_GET["reporte"])){
	$_POST["departamento"] = " ";
	$_POST["ano"] = " ";
	$_POST["linea"] = " ";
	$_POST["intervalo"] = " ";
	$_POST["tipor"] = "departamento";
	$ano = $objreporte1->ano();
	$departamento = $objreporte1->departamento();
	$linea = $objreporte1->linea();
	$intervalo = $objreporte1->intervalo();
	$programa = $objreporte1->programa();
}

if(isset($_GET["reporte"]) && $_GET["reporte"] == 1){
	$departamento = $objreporte1->departamento();
	$linea = $objreporte1->linea();
	$ano = $objreporte1->ano();
	$intervalo = $objreporte1->intervalo();
	$programa = $objreporte1->programa($_POST["tipor"]);
}

if(!isset($_GET["reporte1"])){
	$_POST["departamento1"] = " ";
	$_POST["ano1"] = " ";
	$_POST["genero"] = " ";
	$_POST["escolaridad"] = " ";
	$_POST["edad"] = " ";
	$_POST["etnia"] = " ";
	$_POST["tipor2"] = "col2";
	$ano1 = $objreporte1->ano1();
	$departamento1 = $objreporte1->departamento1();
	$genero = $objreporte1->genero();
	$escolaridad = $objreporte1->escolaridad();
	$edad = $objreporte1->edad();
	$etnia = $objreporte1->etnia();
	$programa1 = $objreporte1->programa2();
}

if(isset($_GET["reporte1"]) && $_GET["reporte1"] == 1){
	$ano1 = $objreporte1->ano1();
	$departamento1 = $objreporte1->departamento1();
	$genero = $objreporte1->genero();
	$escolaridad = $objreporte1->escolaridad();
	$edad = $objreporte1->edad();
	$etnia = $objreporte1->etnia();
	$programa1 = $objreporte1->programa2($_POST["tipor2"]);
}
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

<section>
  <div class="b-height45"></div>
  <div class="container">
    <div class="b-width80 box-center">
      <div class="b-height15"></div>
      <form class="form-int" name="form2" id="form2" method="POST" action="pnfh?reporte1=1#form2">
        <div class="row">
          <div class="col-sm-4">
            <select class="selec-report select2" name="ano1[]" id="ano1" multiple="multiple" data-placeholder="Año" style="width: 100%;">
              <?php while (!$ano1->EOF){   ?>
                <option value="<?php echo $ano1->fields["col2"]; ?>" <?php if((is_array($_POST["ano1"] ?? null) && in_array($ano1->fields["col2"], $_POST["ano1"]))){ ?> selected="" <?php } ?>><?php echo $ano1->fields["col2"]; ?></option>
              <?php $ano1->MoveNext();
              }  ?>
            </select>
          </div>
          <div class="col-sm-4">
            <select class="selec-report select2" name="departamento1[]" id="departamento1" multiple="multiple" data-placeholder="Departamento" style="width: 100%;">
              <?php while (!$departamento1->EOF){   ?>
                <!--<option value="<?php echo $departamento1->fields["col3"]; ?>" <?php if((is_array($_POST["departamento1"] ?? null) && in_array($departamento1->fields["col3"], $_POST["departamento1"]))){ ?> selected="" <?php } ?>><?php echo utf8_encode($departamento1->fields["col3"]); ?></option> eliminar error tildes-->
                <option value="<?php echo htmlspecialchars($departamento1->fields["col3"]); ?>" <?php if ((is_array($_POST["departamento1"] ?? null) && in_array($departamento1->fields["col3"], $_POST["departamento1"]))) { ?> selected <?php } ?>><?php echo htmlspecialchars($departamento1->fields["col3"]); ?></option>
              <?php $departamento1->MoveNext();
              }  ?>
            </select>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-4">
            <select class="selec-report select2" name="genero[]" id="genero" multiple="multiple" data-placeholder="Genero" style="width: 100%;">
              <?php while (!$genero->EOF){   ?>
                <option value="<?php echo $genero->fields["col4"]; ?>" <?php if((is_array($_POST["genero"] ?? null) && in_array($genero->fields["col4"], $_POST["genero"]))){ ?> selected="" <?php } ?>><?php echo utf8_encode($genero->fields["col4"]); ?></option>
              <?php $genero->MoveNext();
              }  ?>
            </select>
          </div>
          <div class="col-sm-4">
            <select class="selec-report select2" name="escolaridad[]" id="escolaridad" multiple="multiple" data-placeholder="Escolaridad" style="width: 100%;">
              <?php while (!$escolaridad->EOF){   ?>
                <!--<option value="<?php echo $escolaridad->fields["col5"]; ?>" <?php if((is_array($_POST["escolaridad"] ?? null) && in_array($escolaridad->fields["col5"], $_POST["escolaridad"]))){ ?> selected="" <?php } ?>><?php echo utf8_encode($escolaridad->fields["col5"]); ?></option> eliminar error tildes-->
                <option value="<?php echo htmlspecialchars($escolaridad->fields["col5"]); ?>"<?php if ((is_array($_POST["escolaridad"] ?? null) && in_array($escolaridad->fields["col5"], $_POST["escolaridad"]))) { ?> selected <?php } ?>><?php echo htmlspecialchars($escolaridad->fields["col5"]); ?></option>
              <?php $escolaridad->MoveNext();
              }
              $escolaridad->Move(0); ?>
            </select>
          </div>
          <div class="col-sm-4">
            <select   name="tipor2" id="tipor2" style="width: 100%;">
				<option value="col2" <?php if($_POST["tipor2"] == 'col2'){echo "selected";} ?>>Presentar Reporte Por Año</option>
				<option value="col3" <?php if($_POST["tipor2"] == 'col3'){echo "selected";} ?>>Presentar Reporte Por Departamento</option>
				<option value="col4" <?php if($_POST["tipor2"] == 'col4'){echo "selected";} ?>>Presentar Reporte Por Genero</option>
				<option value="col5" <?php if($_POST["tipor2"] == 'col5'){echo "selected";} ?>>Presentar Reporte Por Escolaridad</option>
				<option value="col11" <?php if($_POST["tipor2"] == 'col11'){echo "selected";} ?>>Presentar Reporte Por Edad</option>
				<option value="col8" <?php if($_POST["tipor2"] == 'col8'){echo "selected";} ?>>Presentar Reporte Por Etnia</option>
				<!--<option value="ejecutor" <?php if($_POST["tipor2"] == 'ejecutor'){echo "selected";} ?>>Presentar Reporte Por Ejecutor</option>-->
            </select>
          </div>
        </div>
        <div class="btn-rectangulo btn-rectangulo-azul">
          <a href="javascript:{};" onclick="document.getElementById('form2').submit();">
            <span class="text-white">Filtrar</span>
            <i class="icon i-arrow-large-right text-white pc"></i>
          </a>
        </div>
      </form>

      <div class="b-height30"></div>
     <!-- <h2 class="treport">Reporte Por <?php echo $_POST["tipor"]; ?></h2> -->

      <span class="btgris"><button onClick="doExport('#tablaexp1', {type: 'txt'});" >Exportar a txt</button></span>
      <span class="btgris"><button onClick="doExport('#tablaexp1',{type: 'csv',jspdf: {autotable: {tableWidth: 'wrap'}}});">Exportar a csv</button></span>
      <span class="btgris"><button onClick="doExport('#tablaexp1',{type: 'pdf',jspdf: {autotable: {tableWidth: 'wrap'}}});">Exportar a PDF</button></span>
      <div class="b-height30"></div>
      <div class="table-responsive">
        <table id="tablaexp1" class="table tabladatos01 table-borderless">
          <thead>
            <tr class="boredrtr">
              <th style="text-align:center"><?php
				if($_POST["tipor2"] == 'col2'){echo "Año";}
				if($_POST["tipor2"] == 'col3'){echo "Departamento";}
				if($_POST["tipor2"] == 'col4'){echo "Genero";}
				if($_POST["tipor2"] == 'col5'){echo "Escolaridad";}
				if($_POST["tipor2"] == 'col11'){echo "Edad";}
				if($_POST["tipor2"] == 'col8'){echo "Etnia";}
				?></th>
              <th style="text-align:center">Total</th>
              <th style="text-align:center">Victimas del Conflicto</th>
			        <th style="text-align:center">Desplazados</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $carac = 0;
			$victima = 0;
			$desplazado = 0;
            $objreporte = new reportesModel();
            while (!$programa1->EOF){
                $salearact = $objreporte->reportecaract($programa1->fields["" . $_POST["tipor2"]],$_POST["ano1"], $_POST["genero"], $_POST["departamento1"], $_POST["edad"], $_POST["escolaridad"],$_POST["etnia"], $_POST["tipor2"]);
                $salevictima = $objreporte->reportevictima($programa1->fields["" . $_POST["tipor2"]], $_POST["ano1"],$_POST["genero"], $_POST["departamento1"], $_POST["edad"], $_POST["escolaridad"],$_POST["etnia"], $_POST["tipor2"]);
                $saledesplazado = $objreporte->reportedesplazado($programa1->fields["" . $_POST["tipor2"]],$_POST["ano1"], $_POST["genero"], $_POST["departamento1"], $_POST["edad"], $_POST["escolaridad"],$_POST["etnia"], $_POST["tipor2"]);
              //$deben = $this->obj->debenxescuela($saleescuela->fields["id"]);
              // $platadeben = $this->obj->platadebenxescuela($saleescuela->fields["id"]);
              //$platapago = $this->obj->plataxescuela($saleescuela->fields["id"]);
              $vacarac = 0;
			  $vavictima = 0;
                $vadesplazado = 0;
              if($salearact->fields["total"] > 0){$vacarac = $salearact->fields["total"];}
              $carac = $carac + $vacarac;
			  if($salevictima->fields["total"] > 0){$vavictima = $salevictima->fields["total"];}
              $victima = $victima + $vavictima;
			 if($saledesplazado->fields["total"] > 0){$vadesplazado = $saledesplazado->fields["total"];}
              $desplazado = $desplazado + $vadesplazado;
			    $arrcarac["" . $programa1->fields["" . $_POST["tipor2"]]] = $vacarac;
			    $arrvictima["" . $programa1->fields["" . $_POST["tipor2"]]] = $vavictima;
              $arrdesplazado["" . $programa1->fields["" . $_POST["tipor2"]]] = $vadesplazado;
            ?>
              <tr>
                <!--<td style="text-align:center"><?php echo utf8_encode($programa1->fields["" . $_POST["tipor2"]]); ?></td> **corregir tildes en vistas consultadas-->
                <td><?php echo htmlspecialchars($programa1->fields[$_POST["tipor2"]]); ?></td>
                <td style="text-align:center"><?php echo number_format($vacarac, 0, ',', '.'); ?></td>
				        <td style="text-align:center"><?php echo number_format($vavictima, 0, ',', '.'); ?></td>
                <td style="text-align:center"><?php echo number_format($vadesplazado, 0, ',', '.'); ?></td>
              </tr>
            <?php
              // $aldiat = $aldiat + $saleescuela->fields["num"];
              // $debet = $debet + $deben->fields["num"];
              // $pagadot = $pagadot + $platapago->fields["num"];
              // $pagadodebet = $pagadodebet + $platadeben->fields["num"];
              $programa1->MoveNext();
            }
            $programa1->Move(0); ?>
          </tbody>
          <tfoot>
            <tr>
              <th style="text-align:center"><strong>Totales</strong></th>
              <th style="text-align:center"><?php echo number_format($carac, 0, ',', '.'); ?></th>
			  <th style="text-align:center"><?php echo number_format($victima, 0, ',', '.'); ?></th>
			  <th style="text-align:center"><?php echo number_format($desplazado, 0, ',', '.'); ?></th>
            </tr>
          </tfoot>
        </table>
      </div>
      <hr class="hrblue">
    </div><!-- fin an85======-->
  </div><!-- fin container======-->
  <div class="b-height30"></div>
    <div class="container">
    <div class="b-width80 box-center">
      <hr class="hrblue">
      <div class="b-height15"></div>
      <h2 class="titugrafi tleft">Comparativa En Barras</h2>
      <div class="b-height30"></div>
      <div class="box-img"><canvas id="barChart"></canvas></div>
      <div class="b-height45"></div>
    </div><!-- fin an85======-->
  </div>
</section>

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

<section>
  <div class="mapa-interac" style="position: relative;">
    <img src="assets/img/quieneSomos/icon_mano.png" class="img-fluid mobil box-center">
    <div class="b-height15 mobil"></div>
    <div style="width: 100%; height: 600px" id="map">
    </div>
    <div class="box-mapa" style="display:none">
      <h3 class="textgrandcollp limon text-left" id="mapadir">Meta</h3>
      <ul class="list-bloque" style="padding-left1.3rem !important;">
        <li>
          <img src="assets/img/pnfh/cf1.png" class="img-fluid iconomap">
          <div class="btextmap">
            <p><strong>Nombre</strong></p>
            <span id="nombredir">Luz Adriana Sarria Osorio</span>
          </div>
        </li>
        <li>
          <img src="assets/img/pnfh/cf1.png" class="img-fluid iconomap">
          <div class="btextmap">
            <p><strong>Dirección</strong></p>
            <span id="direcciondir">Carrera 11 No. 13 A-19 Apto 102</span>
          </div>
        </li>
        <li>
          <img src="assets/img/pnfh/cf1.png" class="img-fluid iconomap">
          <div class="btextmap">
            <p><strong>Celular</strong></p>
            <span id="celulardir">313-2831082</span>
          </div>
        </li>
        <li>
          <img src="assets/img/pnfh/cf1.png" class="img-fluid iconomap">
          <div class="btextmap">
            <p><strong>E-mail</strong></p>
            <span id="emaildir">luzsarria@gmail.com</span>
          </div>
        </li>
      </ul>
    </div>
  </div>
</section>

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


<section>
  <div class="b-height45"></div>
  <div class="container">
    <div class="b-width80 box-center">
      <div class="b-height15"></div>
      <form class="form-int" name="form1" id="form1" method="POST" action="pnfh?reporte=1#form1">
        <div class="row">
          <div class="col-sm-4">
            <select class="selec-report select2" name="ano[]" id="ano" multiple="multiple" data-placeholder="Año" style="width: 100%;">
              <?php while (!$ano->EOF){   ?>
                <option value="<?php echo $ano->fields["ano"]; ?>" <?php if((is_array($_POST["ano"] ?? null) && in_array($ano->fields["ano"], $_POST["ano"]))){ ?> selected="" <?php } ?>><?php echo $ano->fields["ano"]; ?></option>
              <?php $ano->MoveNext();
              }  ?>
            </select>
          </div>
          <div class="col-sm-4">
            <select class="selec-report select2" name="departamento[]" id="departamento" multiple="multiple" data-placeholder="Departamento" style="width: 100%;">
              <?php while (!$departamento->EOF){   ?>
                <!--<option value="<?php echo $departamento->fields["departamento"]; ?>" <?php if((is_array($_POST["departamento"] ?? null) && in_array($departamento->fields["departamento"], $_POST["departamento"]))){ ?> selected="" <?php } ?>><?php echo utf8_encode($departamento->fields["departamento"]); ?></option>eliminar error tildes-->
                <option value="<?php echo $departamento->fields["departamento"]; ?>"><?php echo $departamento->fields["departamento"]; ?></option>

              <?php $departamento->MoveNext();
              }  ?>
            </select>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-4">
            <select class="selec-report select2" name="linea[]" id="linea" multiple="multiple" data-placeholder="Linea" style="width: 100%;">
              <?php while (!$linea->EOF){   ?>
                <!--<option value="<?php echo $linea->fields["linea"]; ?>" <?php if((is_array($_POST["linea"] ?? null) && in_array($linea->fields["linea"], $_POST["linea"]))){ ?> selected="" <?php } ?>><?php echo utf8_encode($linea->fields["linea"]); ?></option>eliminar error tildes--> 
                <option value="<?php echo $linea->fields["linea"]; ?>"><?php echo $linea->fields["linea"]; ?></option>
              <?php $linea->MoveNext();
              }  ?>
            </select>
          </div>
          <div class="col-sm-4">
            <select class="selec-report select2" name="intevalo[]" id="intevalo" multiple="multiple" data-placeholder="Intevalo" style="width: 100%;">
              <?php while (!$intervalo->EOF){   ?>
                <option value="<?php echo $intervalo->fields["intervalo"]; ?>" <?php if((is_array($_POST["intervalo"] ?? null) && in_array($intervalo->fields["intervalo"], $_POST["intervalo"]))){ ?> selected="" <?php } ?>><?php echo utf8_encode($intervalo->fields["intervalo"]); ?></option>
              <?php $intervalo->MoveNext();
              }
              $intervalo->Move(0); ?>
            </select>
          </div>
          <div class="col-sm-4">
            <select  name="tipor" id="tipor" style="width: 100%;">
				<option value="ano" <?php if($_POST["tipor"] == 'ano'){echo "selected";} ?>>Presentar Reporte Por Año</option>
				<option value="departamento" <?php if($_POST["tipor"] == 'departamento'){echo "selected";} ?>>Presentar Reporte Por Departamento</option>
				<option value="linea" <?php if($_POST["tipor"] == 'linea'){echo "selected";} ?>>Presentar Reporte Por Linea</option>
				<option value="intervalo" <?php if($_POST["tipor"] == 'intervalo'){echo "selected";} ?>>Presentar Reporte Por Intervalo</option>
				<!--<option value="ejecutor" <?php if($_POST["tipor"] == 'ejecutor'){echo "selected";} ?>>Presentar Reporte Por Ejecutor</option>-->
            </select>
          </div>
        </div>
        <div class="btn-rectangulo btn-rectangulo-azul">
          <a href="javascript:{};" onclick="document.getElementById('form1').submit();">
            <span class="text-white">Filtrar</span>
            <i class="icon i-arrow-large-right text-white pc"></i>
          </a>
        </div>
      </form>
      <div class="b-height30"></div>
    <!--  <h2 class="treport">Reporte Por <?php if($_POST["tipor"]=="ano"){ echo "Año"; }else{ echo $_POST["tipor"]; }  ?></h2> -->
      <span class="btgris"><button onClick="doExport('#tablaexp', {type: 'txt'});" >Exportar a txt</button></span>
      <span class="btgris"><button onClick="doExport('#tablaexp',{type: 'csv',jspdf: {autotable: {tableWidth: 'wrap'}}});">Exportar a csv</button></span>
      <span class="btgris"><button onClick="doExport('#tablaexp',{type: 'pdf',jspdf: {autotable: {tableWidth: 'wrap'}}});">Exportar a PDF</button></span>
      <div class="b-height30"></div>
      <div class="table-responsive">
        <table id="tablaexp" class="table tabladatos01 table-borderless">
          <thead>
            <tr class="boredrtr">
              <th style="text-align:center"> <?php if($_POST["tipor"]=="ano"){ echo "Año"; }else{ echo $_POST["tipor"]; } ?></th>
              <th style="text-align:center">Area (hs)</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $area = 0;
            $objreporte3 = new reportesModel();
            while (!$programa->EOF){
                $salearea = $objreporte3->reportearea($programa->fields["" . $_POST["tipor"]], $_POST["ano"], $_POST["departamento"], $_POST["linea"], $_POST["intervalo"], $_POST["tipor"]);
              //$deben = $this->obj->debenxescuela($saleescuela->fields["id"]);
              // $platadeben = $this->obj->platadebenxescuela($saleescuela->fields["id"]);
              //$platapago = $this->obj->plataxescuela($saleescuela->fields["id"]);
              $varea = 0;
              if($salearea->fields["total"] > 0){$varea = $salearea->fields["total"];}
			  $arrarea[$programa->fields["" . $_POST["tipor"]]]=$varea;
              $area = $area + $varea;
            ?>
              <!--<tr>
                <td><?php echo utf8_encode($programa->fields["" . $_POST["tipor"]]); ?></td>
                <td style="text-align:center"><?php echo number_format($varea, 2, ',', '.'); ?></td>
              </tr> eliminar error tildes-->              
              <tr>
                <td><?php echo htmlspecialchars($programa->fields[$_POST["tipor"]]); ?></td>
                <td style="text-align:center"><?php echo number_format($varea, 2, ',', '.'); ?></td>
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
              <th style="text-align:center"><?php echo number_format($area, 2, ',', '.'); ?></th>
            </tr>
          </tfoot>
        </table>
      </div>
      <hr class="hrblue">
    </div><!-- fin an85======-->
  </div><!-- fin container======-->
  <div class="b-height30"></div>
      <div class="container">
    <div class="b-width80 box-center">
      <hr class="hrblue">
      <div class="b-height15"></div>
      <h2 class="titugrafi tleft">Comparativa En Barras</h2>
      <div class="b-height30"></div>
      <div class="box-img"><canvas id="barChart2"></canvas></div>
      <div class="b-height45"></div>
    </div><!-- fin an85======-->
  </div>
</section>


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
<script>
$('.select2').select2();
    function doExport(selector, params){
      const options = {
        //ignoreRow: [1,11,12,-2],
        //ignoreColumn: [0,-1],
        //pdfmake: {enabled: true},
        //onBeforeSaveToFile: DoOnBeforeSaveToFile,
        //onAfterSaveToFile: DoOnAfterSaveToFile,
        tableName: 'Table name'
      };
      jQuery.extend(true, options, params);
      $(selector).tableExport(options);
    }
$(function(){
    var mapa1 = $('#map').vectorMap({
      map: 'co_merc',
      series: {
        regions: [{
          values: {
            <?php while (!$direcciones->EOF){
              echo "'" . $direcciones->fields["codigo"] . "': '#b4e817',";
              $direcciones->MoveNext();
            } ?>
          },
          attribute: 'fill'
        }]
      },
      onRegionClick: function(event, code){
        var name = (code);
        //alert(name);
        $.ajax({
          type: "POST",
          url: "traerdatodirectorio.php",
          data: "codigo=" + name,
          success: function(datos){
            var arr = datos.split('&');
            //alert(datos);
            $(".box-mapa").show();
            $("#nombredir").html(arr[0]);
            $("#direcciondir").html(arr[1]);
            $("#celulardir").html(arr[2]);
            $("#emaildir").html(arr[3]);
            $("#mapadir").html(arr[4]);
          }
        });
      }
    });

});
   //barras
  //-------------
  //- BAR CHART -
  //-------------

  var areaChartData = {
    labels: [<?php
	$programa1 = $objreporte1->programa2($_POST["tipor2"]);
              setlocale(LC_TIME, 'es_ES');
              while (!$programa1->EOF){
              ?> '<?php echo htmlspecialchars($programa1->fields[$_POST["tipor2"]]); ?>',
      <?php
                $programa1->MoveNext();
              }
              $programa1->Move(0);
      ?>
    ],
    datasets: [
      <?php for ($s = 1; $s <= 3; $s++){
        if($s == 1){
          $nomb = "Total";
          $color = "#FF5733";
        }
        if($s == 2){
          $nomb = "Víctimas del conflicto";
          $color = "#FFE633";
        }
        if($s == 3){
          $color = "#33FF46";
          $nomb = "Desplazados";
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
        $programa1 = $objreporte1->programa2($_POST["tipor2"]);
            while (!$programa1->EOF){
                if($s == 1){echo $arrcarac["" . $programa1->fields["" . $_POST["tipor2"]]];}
                if($s == 2){echo $arrvictima["" . $programa1->fields["" . $_POST["tipor2"]]];}
                if($s == 3){echo $arrdesplazado["" . $programa1->fields["" . $_POST["tipor2"]]];}
                ?>,
            <?php
              $programa1->MoveNext();
            }
            $programa1->Move(0);
            ?>
          ]
        },
      <?php
      }
      ?>
    ]
  }
  var barChartCanvas = $('#barChart').get(0).getContext('2d')
  // R07/R10: la gráfica se dibuja con Chart.js 4 (asBarChart), ver assets/js/ajustes-graficas.js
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
  asBarChart('barChart', barChartData)

     //barras
  //-------------
  //- BAR CHART -
  //-------------
  var areaChartData = {
    labels: [<?php
	 $programa = $objreporte1->programa($_POST["tipor"]);
              setlocale(LC_TIME, 'es_ES');
              while (!$programa->EOF){


              ?>'<?php echo htmlspecialchars($programa->fields[$_POST["tipor"]]); ?>',
      <?php
                $programa->MoveNext();
              }
              $programa->Move(0);


      ?>
    ],
    datasets: [

        {
          label: 'Area',
          fillColor: '#FFE633',
          strokeColor: '#FFE633',
          pointColor: '#FFE633',
          pointStrokeColor: '#FFE633',
          pointHighlightFill: '#fff',
          pointHighlightStroke: '#FFE633',
          data: [
            <?php
         $programa = $objreporte1->programa($_POST["tipor"]);
            while (!$programa->EOF){


            ?> <?php
               echo $arrarea["" . $programa->fields["" . $_POST["tipor"]]];
                ?>,
            <?php
              $programa->MoveNext();
            }
            $programa->Move(0);
            ?>
          ]
        },
    ]
  }

  var barChartCanvas = $('#barChart2').get(0).getContext('2d')
  // R07/R10: la gráfica se dibuja con Chart.js 4 (asBarChart), ver assets/js/ajustes-graficas.js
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
  asBarChart('barChart2', barChartData)
</script>