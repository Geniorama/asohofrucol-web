<?php
// Módulo reutilizable: estadísticas de proyectos con filtros (antes dentro de proyecto.php).
// Se usa en /proyecto y como "módulo existente" en la plantilla de proyectos (G14).
// Requiere: $db. Opcional: $asModAccion (URL del formulario; por defecto la página actual con reporte=1).
if(!function_exists('as_mod_esc')){
	function as_mod_esc($a){ $r = array(); foreach((array)$a as $v){ $r[] = str_replace("'", "''", (string)$v); } return $r; }
}
if(!function_exists('as_mod_col')){
	// Solo columnas conocidas (antes el nombre de columna llegaba sin validar desde el formulario)
	function as_mod_col($c){ return in_array($c, array('programa', 'ano', 'departamento', 'ejecutor', 'linea'), true) ? $c : 'programa'; }
}
if(!isset($asModAccion)){
	$asModAccion = strtok($_SERVER['REQUEST_URI'], '?');
	$asModQs = $_GET; $asModQs['reporte'] = 1;
	$asModAccion .= '?' . http_build_query($asModQs);
}
if(isset($_POST['tipor'])) $_POST['tipor'] = as_mod_col($_POST['tipor']);
$colores=["#ffe300","#986dff","#00dabe","#33ff46","#ff6c4d","#c890ff","#7160ee","#01d9be","#00efec"];
if(!class_exists("reportesModel")){
class reportesModel{

	public $db;

	function __construct(){
		// Reutiliza la conexión de config.php (antes repetía servidor y credenciales de producción)
		$this->db = $GLOBALS['db'];
	}


	public function cantidad(){
		$sql = "SELECT count(reportes.id) as son FROM reportes";
		$son = $this->db->Execute($sql);
		return $son->fields["son"];
	}

	public function reportebeneficiarios($programa, $ano, $ejecutor, $departamento, $linea, $progr, $tipor){
		$where = "";
		if(is_array($ano) && count($ano) > 0){$where .= " AND ano IN ('" . implode("','", as_mod_esc($ano)) . "')";}
		if(is_array($ejecutor) && count($ejecutor) > 0){$where .= " AND ejecutor IN ('" . implode("','", as_mod_esc($ejecutor)) . "')";}
		if(is_array($departamento) && count($departamento) > 0){$where .= " AND departamento IN ('" . implode("','", as_mod_esc($departamento)) . "')";}
		if(is_array($linea) && count($linea) > 0){$where .= " AND linea IN ('" . implode("','", as_mod_esc($linea)) . "')";}
		if(is_array($progr) && count($progr) > 0){$where .= " AND programa IN ('" . implode("','", as_mod_esc($progr)) . "')";}
		$sql = "SELECT SUM( TRY_PARSE(n_familias as bigint)) as total FROM proyectos WHERE " . as_mod_col($tipor) . " LIKE '" . str_replace("'", "''", (string)$programa) . "' " . $where;
		return $this->db->Execute($sql);
	}

	public function reportevalor($programa, $ano, $ejecutor, $departamento, $linea, $progr, $tipor){
		$where = "";
		if(is_array($ano) && count($ano) > 0){$where .= " AND ano IN ('" . implode("','", as_mod_esc($ano)) . "')";}
		if(is_array($ejecutor) && count($ejecutor) > 0){$where .= " AND ejecutor IN ('" . implode("','", as_mod_esc($ejecutor)) . "')";}
		if(is_array($departamento) && count($departamento) > 0){$where .= " AND departamento IN ('" . implode("','", as_mod_esc($departamento)) . "')";}
		if(is_array($linea) && count($linea) > 0){$where .= " AND linea IN ('" . implode("','", as_mod_esc($linea)) . "')";}
		if(is_array($progr) && count($progr) > 0){$where .= " AND programa IN ('" . implode("','", as_mod_esc($progr)) . "')";}
		$sql = "SELECT SUM(TRY_PARSE(valor as bigint)) as total FROM proyectos WHERE " . as_mod_col($tipor) . " LIKE '" . str_replace("'", "''", (string)$programa) . "' " . $where;
		return $this->db->Execute($sql);
	}

	public function reporteaporte($programa, $ano, $ejecutor, $departamento, $linea, $progr, $tipor){
		$where = "";
		if(is_array($ano) && count($ano) > 0){$where .= " AND ano IN ('" . implode("','", as_mod_esc($ano)) . "')";}
		if(is_array($ejecutor) && count($ejecutor) > 0){$where .= " AND ejecutor IN ('" . implode("','", as_mod_esc($ejecutor)) . "')";}
		if(is_array($departamento) && count($departamento) > 0){$where .= " AND departamento IN ('" . implode("','", as_mod_esc($departamento)) . "')";}
		if(is_array($linea) && count($linea) > 0){$where .= " AND linea IN ('" . implode("','", as_mod_esc($linea)) . "')";}
		if(is_array($progr) && count($progr) > 0){$where .= " AND programa IN ('" . implode("','", as_mod_esc($progr)) . "')";}
		$sql = "SELECT SUM(TRY_PARSE(aporte as bigint)) as total FROM proyectos WHERE " . as_mod_col($tipor) . " LIKE '" . str_replace("'", "''", (string)$programa) . "' " . $where;
		return $this->db->Execute($sql);
	}

	public function ano(){
		$sql = "SELECT ano  FROM proyectos GROUP BY ano";
		return $this->db->Execute($sql);
	}

	public function ejecutor(){
		$sql = "SELECT ejecutor FROM proyectos GROUP BY ejecutor";
		return $this->db->Execute($sql);
	}

	public function linea(){
		$sql = "SELECT linea FROM proyectos WHERE LEN(linea)<22  GROUP BY linea";
		return $this->db->Execute($sql);
	}

	public function departamento(){
		$sql = "SELECT departamento  FROM proyectos GROUP BY departamento";
		return $this->db->Execute($sql);
	}

	public function programa($tipoprog = "programa"){
		if($tipoprog == "programa"){$sql = "SELECT programa,color FROM proyectos GROUP BY programa,color";}
		if($tipoprog == "ano"){$sql = "SELECT ano  FROM proyectos GROUP BY ano";}
		if($tipoprog == "departamento"){$sql = "SELECT departamento,color FROM proyectos GROUP BY departamento,color";}
		if($tipoprog == "ejecutor"){$sql = "SELECT ejecutor,color FROM proyectos GROUP BY ejecutor,color";}
		if($tipoprog == "linea"){$sql = "SELECT linea FROM proyectos WHERE LEN(linea)<22  GROUP BY linea";}
		return $this->db->Execute($sql);
	}

}
}
$objreporte1 = new reportesModel();

if(!isset($_GET["reporte"])){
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

if(isset($_GET["reporte"]) && $_GET["reporte"] == 1){
	$ejecutor = $objreporte1->ejecutor();
	$departamento = $objreporte1->departamento();
	$linea = $objreporte1->linea();
	$prog = $objreporte1->programa();
	$ano = $objreporte1->ano();
	$programa = $objreporte1->programa($_POST["tipor"]);
}

?>
<script>if(!window.Chart4){document.write('<script>window.__asChart1=window.Chart;<\/script><script src="/assets/js/chart4/chart.umd.min.js"><\/script><script>window.Chart4=window.Chart;window.Chart=window.__asChart1;<\/script>');}if(!window.asBarChart){document.write('<script src="/assets/js/ajustes-graficas.js?v=3"><\/script>');}</script>
<section id="scproyectos">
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
		  <p class="textparrafo">Consulte la información relacionada con los proyectos ejecutados, de acuerdo a la clasificación establecida en los objetivos de la Ley 118 de 1994.</p>
		</div>
	  </div>
	  <div class="b-height15"></div>
	  <form class="form-int" name="form1" id="form1" method="POST" action="<?php echo htmlspecialchars($asModAccion, ENT_QUOTES, 'UTF-8'); ?>#form1">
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
			<select class="selec-report select2" name="ejecutor[]" id="ejecutor" multiple="multiple" data-placeholder="Ejecutor" style="width: 100%;">
			  <?php while (!$ejecutor->EOF){   ?>
				<option value="<?php echo $ejecutor->fields["ejecutor"]; ?>" <?php if((is_array($_POST["ejecutor"] ?? null) && in_array($ejecutor->fields["ejecutor"], $_POST["ejecutor"]))){ ?> selected="" <?php } ?>><?php echo utf8_encode($ejecutor->fields["ejecutor"]); ?></option>
			  <?php $ejecutor->MoveNext();
			  }  ?>
			</select>
		  </div>
		  <div class="col-sm-4">
			<select class="selec-report select2" name="departamento[]" id="departamento" multiple="multiple" data-placeholder="Departamento" style="width: 100%;">
			  <?php while (!$departamento->EOF){   ?>
				<option value="<?php echo $departamento->fields["departamento"]; ?>" <?php if((is_array($_POST["departamento"] ?? null) && in_array($departamento->fields["departamento"], $_POST["departamento"]))){ ?> selected="" <?php } ?>><?php echo utf8_encode($departamento->fields["departamento"]); ?></option>
			  <?php $departamento->MoveNext();
			  }  ?>
			</select>
		  </div>
		</div>
		<div class="row">
		  <div class="col-sm-4">
			<select class="selec-report select2" name="linea[]" id="linea" multiple="multiple" data-placeholder="Linea" style="width: 100%;">
			  <?php while (!$linea->EOF){   ?>
				<option value="<?php echo $linea->fields["linea"]; ?>" <?php if((is_array($_POST["linea"] ?? null) && in_array($linea->fields["linea"], $_POST["linea"]))){ ?> selected="" <?php } ?>><?php echo utf8_encode($linea->fields["linea"]); ?></option>
			  <?php $linea->MoveNext();
			  }  ?>
			</select>
		  </div>
		  <div class="col-sm-4">
			<select class="selec-report select2" name="programa[]" id="programa" multiple="multiple" data-placeholder="Programa" style="width: 100%;">
			  <?php while (!$prog->EOF){   ?>
				<option value="<?php echo $prog->fields["programa"]; ?>" <?php if((is_array($_POST["programa"] ?? null) && in_array($prog->fields["programa"], $_POST["programa"]))){ ?> selected="" <?php } ?>><?php echo utf8_encode($prog->fields["programa"]); ?></option>
			  <?php $prog->MoveNext();
			  }
			  $prog->Move(0); ?>
			</select>
		  </div>
		  <div class="col-sm-4">
			<select name="tipor" id="tipor" style="width: 100%;">
			  <option value="programa" <?php if($_POST["tipor"] == 'programa'){echo "selected";} ?>>Presentar Reporte Por Programa</option>
			  <option value="ano" <?php if($_POST["tipor"] == 'ano'){echo "selected";} ?>>Presentar Reporte Por Año</option>
				<!--<option value="departamento" <?php if($_POST["tipor"] == 'departamento'){echo "selected";} ?>>Presentar Reporte Por Departamento</option>
			  <option value="ejecutor" <?php if($_POST["tipor"] == 'ejecutor'){echo "selected";} ?>>Presentar Reporte Por Ejecutor</option>
			  <option value="linea" <?php if($_POST["tipor"] == 'linea'){echo "selected";} ?>>Presentar Reporte Por Linea</option> -->
			</select>
		  </div>
		</div>
		<div class="btn-rectangulo btn-rectangulo-azul">
		  <a href="javascript:{};" onclick="document.getElementById('form1').submit();" style="color: white; text-decoration: none;">
			<span>Filtrar</span>
			<i class="icon i-arrow-large-right pc" style="margin-top: -13px !important;"></i>
		  </a>
		</div>
	  </form>
	  <div class="b-height30"></div>
	  <h2 class="treport">Reporte Por <?php echo $_POST["tipor"]; ?></h2>
	  <span class="btgris"><button onClick="doExport('#tablaexp', {type: 'txt'});" >Exportar a txt</button></span>
	  <span class="btgris"><button onClick="doExport('#tablaexp', {type: 'csv', jspdf: {autotable: {tableWidth: 'wrap'}}});">Exportar a csv</button></span>
	  <span class="btgris"><button onClick="doExport('#tablaexp',{type: 'pdf',jspdf: {autotable: {tableWidth: 'wrap'}}});">Exportar a PDF</button></span>
	  <div class="b-height30"></div>
	  <div class="table-responsive">
		<table id="tablaexp" class="table tabladatos01 table-borderless">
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

			while (!$programa->EOF){
			  $salebeneficiarios = $objreporte->reportebeneficiarios($programa->fields["" . $_POST["tipor"]], $_POST["ano"], $_POST["ejecutor"], $_POST["departamento"], $_POST["linea"], $_POST["programa"], $_POST["tipor"]);
			  $salevalor = $objreporte->reportevalor($programa->fields["" . $_POST["tipor"]], $_POST["ano"], $_POST["ejecutor"], $_POST["departamento"], $_POST["linea"], $_POST["programa"], $_POST["tipor"]);
			  //$saleaporte = $this->obj->reporteaporte($programa->fields["programa"], $_POST["ano"], $_POST["ejecutor"], $_POST["departamento"]);
			  $saleaporte = $objreporte->reporteaporte($programa->fields["" . $_POST["tipor"]], $_POST["ano"], $_POST["ejecutor"], $_POST["departamento"], $_POST["linea"], $_POST["programa"], $_POST["tipor"]);
			  //$deben = $this->obj->debenxescuela($saleescuela->fields["id"]);
			  // $platadeben = $this->obj->platadebenxescuela($saleescuela->fields["id"]);
			  //$platapago = $this->obj->plataxescuela($saleescuela->fields["id"]);
			  $vbeneficiario = 0;
			  $vvalor = 0;
			  $vaporte = 0;
			  if($salebeneficiarios->fields["total"] > 0){$vbeneficiario = $salebeneficiarios->fields["total"];}
			  if($salevalor->fields["total"] > 0){$vvalor = $salevalor->fields["total"];}
			  if($saleaporte->fields["total"] > 0){$vaporte = $saleaporte->fields["total"];}
			  $arrvalorescuelab["" . $programa->fields["" . $_POST["tipor"]]] = $vbeneficiario;
			  $arrvalorescuelav["" . $programa->fields["" . $_POST["tipor"]]] = $vvalor;
			  $arrvalorescuelaa["" . $programa->fields["" . $_POST["tipor"]]] = $vaporte;
			  $beneficiario = $beneficiario + $vbeneficiario;
			  $valor = $valor + $vvalor;
			  $aporte = $aporte + $vaporte;
			?>
			  <tr>
				<td><?php echo utf8_encode($programa->fields["" . $_POST["tipor"]]); ?></td>
				<td><?php echo number_format($vbeneficiario, 0, ',', '.'); ?></td>
				<td><?php echo number_format($vvalor, 0, ',', '.'); ?></td>
				<td><?php echo number_format($vaporte, 0, ',', '.'); ?></td>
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
			  <th><?php echo number_format($beneficiario, 0, ',', '.'); ?></th>
			  <th><?php echo number_format($valor, 0, ',', '.'); ?></th>
			  <th><?php echo number_format($aporte, 0, ',', '.'); ?></th>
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
		  <h2 class="titugrafi">Números de Beneficiarios</h2>
		  <div class="b-height15"></div>
		  <div class="row">
			<div class="col-12 as-dona"><canvas id="pieChart" height="193"></canvas></div>
			<div class="col-12"><!-- R08: leyenda debajo de la gráfica -->
			  <ul class="chart-legend clearfix as-leyenda">
				<?php
				$programa = $objreporte1->programa($_POST["tipor"]);
				$color1=0;
				while (!$programa->EOF){ ?>
					<li><span class="as-leyenda-color" style="background-color:<?php echo $arrprogcolor[] = $colores[$color1];  ?>"></span><?php echo $arrprog[] = utf8_encode($programa->fields["" . $_POST["tipor"]]);  ?></li>
					<?php
					$color1++;
					$programa->MoveNext();
				}
				$programa->Move(0);
				?>
			  </ul>
			</div>
		  </div>
		</div>
		<div class="col-sm-4">
		  <h2 class="titugrafi">Aporte FNFH</h2>
		  <div class="b-height15"></div>
		  <div class="row">
			<div class="col-12 as-dona"><canvas id="pieChart3" height="193"></canvas></div>
			<div class="col-12"><!-- R08: leyenda debajo de la gráfica -->
			  <ul class="chart-legend clearfix as-leyenda">
				<?php $z = 0;foreach ($arrprog as $arr){ ?>
				  <li><span class="as-leyenda-color" style="background-color:<?php echo $arrprogcolor[$z];  ?>"></span><?php echo $arr;  ?></li>
				<?php $z++;} ?>
			  </ul>
			</div>
		  </div>
		</div>
		<div class="col-sm-4">
		  <h2 class="titugrafi">Valor Total</h2>
		  <div class="b-height15"></div>
		  <div class="row">
			<div class="col-12 as-dona"><canvas id="pieChart2" height="193"></canvas></div>
			<div class="col-12"><!-- R08: leyenda debajo de la gráfica -->
			  <ul class="chart-legend clearfix as-leyenda">
				<?php
				$z = 0;
				foreach ($arrprog as $arr){ ?>
					<li><span class="as-leyenda-color" style="background-color:<?php echo $arrprogcolor[$z];  ?>"></span><?php echo $arr;  ?></li>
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
	  <h2 class="titugrafi tleft">Comparativa En Barras</h2>
	  <div class="b-height30"></div>
	  <div class="box-img"><canvas id="barChart"></canvas></div>
	  <div class="b-height45"></div>
	</div><!-- fin an85======-->
  </div><!-- fin container======-->
</section>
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

	function DoOnBeforeSaveToFile (data, fileName, type, charset, encoding){
	  alert ( "onBeforeSaveToFile: " + fileName );
	}

	function DoOnAfterSaveToFile (data, fileName, type, charset, encoding){
	  alert ( "onAfterSaveToFile: " + fileName );
	}

	/**
	 * @return {string}
	 */
	function DoOnCellHtmlData(cell, row, col, data){
	  let result = "";
	  if(data !== ""){
		const html = $.parseHTML(data);

		$.each( html, function(){
		  if( typeof $(this).html() === 'undefined' )
			result += $(this).text();
		  else if( $(this).is("input") )
			result += $('#'+$(this).attr('id')).val();
		  else if( $(this).is("select") )
			result += $('#'+$(this).attr('id')+" option:selected").text();
		  else if( $(this).hasClass('no_export') !== true )
			result += $(this).html();
		});
	  }
	  return result;
	}

	/**
	 * @return {string}
	 */
	function DoOnCsvCellData(cell, row, col, data){
	  let result = data;
	  if(result !== "" && row > 0 && col === 0){
		result = "\x1F" + data;
	  }
	  else if(result !== "" && row > 0 && col === 2){
		//result = "\x1F" + data;
	  }
	  return result;
	}

	function DoOnXmlCellData(cell, row, col, data){
	  if(data == null || data.length === 0){
		return data;
	  }
	  return data
			  .replace(/&/g, "&amp;")
			  .replace(/</g, "&lt;")
			  .replace(/>/g, "&gt;")
			  .replace(/"/g, "&quot;")
			  .replace(/'/g, "&#039;");
	}

	/**
	 * @return {number}
	 */
	function DoOnXlsxCellData(cell, row, col, data){
	  let result = data;
	  if(result !== "" && (row < 1 || col !== 0)){
		if( result === +result )
		  result = +result;
	  }
	  return result;
	}

	/**
	 * @return {string}
	 */
	function DoOnMsoNumberFormat(cell, row, col){
	  let result = "";
	  if(row > 0 && col === 0)
		result = "\\@";
	  else if(row > 0 && col === 2)
		result = "0"; // #issue 327: Preserve long numbers
	  return result;
	}




  //1 chart
  var pieChartCanvas = $('#pieChart').get(0).getContext('2d');

  var pieChart = new Chart(pieChartCanvas);

  var PieData = [



	<?php

	$programa = $objreporte1->programa($_POST["tipor"]);
$color1=0;
  while (!$programa->EOF){ ?>

	  {

		value: <?php echo  $arrvalorescuelab["" . $programa->fields["" . $_POST["tipor"]]]; ?>,

		color: '<?php echo $colores[$color1]; ?>',

		highlight: '<?php echo $colores[$color1]; ?>',

		label: '<?php echo utf8_encode($programa->fields["" . $_POST["tipor"]]); ?>'

	  },
	<?php
$color1++;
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

	tooltipTemplate: '<%=value.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}) %> <%=label%>'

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
$color1=0;
  while (!$programa->EOF){ ?>

	  {

		value: <?php echo  $arrvalorescuelav["" . $programa->fields["" . $_POST["tipor"]]]; ?>,

		color: '<?php echo $colores[$color1]; ?>',

		highlight: '<?php echo $colores[$color1]; ?>',

		label: '<?php echo utf8_encode($programa->fields["" . $_POST["tipor"]]); ?>'

	  },
	<?php
$color1++;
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

	tooltipTemplate: '<%=value.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}) %> <%=label%>',
	 locale: 'en-US'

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
$color1=0;
   while (!$programa->EOF){ ?>

	  {

		value: <?php echo  $arrvalorescuelaa["" . $programa->fields["" . $_POST["tipor"]]]; ?>,

		color: '<?php echo $colores[$color1]; ?>',

		highlight: '<?php echo $colores[$color1]; ?>',

		label: '<?php echo utf8_encode($programa->fields["" . $_POST["tipor"]]); ?>'

	  },
	<?php
$color1++;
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

	tooltipTemplate: '<%=value.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}) %> <%=label%>'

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
			  while (!$programa->EOF){


			  ?> '<?php echo utf8_encode($programa->fields["" . $_POST["tipor"]]); ?>',
	  <?php
				$programa->MoveNext();
			  }
			  $programa->Move(0);


	  ?>
	],
	datasets: [
	  <?php for ($s = 1; $s <= 3; $s++){
		if($s == 1){

		  $nomb = "Número de Beneficiarios";
		  $color = "#FF5733";
		}
		if($s == 2){

		  $nomb = "Valor Total";
		  $color = "#FFE633";
		}
		if($s == 3){
		  $color = "#33FF46";
		  $nomb = "Aporte FNFH";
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
			while (!$programa->EOF){


			?> <?php
				if($s == 1){
				  echo $arrvalorescuelab["" . $programa->fields["" . $_POST["tipor"]]];
				}

				if($s == 2){
				  echo $arrvalorescuelav["" . $programa->fields["" . $_POST["tipor"]]];
				}
				if($s == 3){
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
</script>
