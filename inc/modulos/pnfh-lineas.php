<?php
// Módulo reutilizable: áreas por líneas productivas PNFH con filtros (antes dentro de pnfh.php). Requiere $db.
include_once __DIR__ . '/pnfh-modelo.php';
$objreporte1 = new pnfhReportesModel();
if(!isset($asAccionLineas)){
	$asAccionLineas = strtok($_SERVER['REQUEST_URI'], '?');
	$asQs = $_GET; unset($asQs['reporte'], $asQs['reporte1']); $asQs['reporte'] = 1;
	$asAccionLineas .= '?' . http_build_query($asQs);
}
if(isset($_POST['tipor'])) $_POST['tipor'] = as_mod_col($_POST['tipor']);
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
?>
<script>if(!window.Chart4){document.write('<script>window.__asChart1=window.Chart;<\/script><script src="/assets/js/chart4/chart.umd.min.js"><\/script><script>window.Chart4=window.Chart;window.Chart=window.__asChart1;<\/script>');}if(!window.asBarChart){document.write('<script src="/assets/js/ajustes-graficas.js?v=3"><\/script>');}</script>
<section>
  <div class="b-height45"></div>
  <div class="container">
    <div class="b-width80 box-center">
      <div class="b-height15"></div>
      <form class="form-int" name="formLineas" id="formLineas" method="POST" action="<?php echo htmlspecialchars($asAccionLineas, ENT_QUOTES, 'UTF-8'); ?>#formLineas">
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
          <a href="javascript:{};" onclick="document.getElementById('formLineas').submit();">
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
            $objreporte3 = new pnfhReportesModel();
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
