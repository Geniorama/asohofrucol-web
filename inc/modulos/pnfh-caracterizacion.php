<?php
// Módulo reutilizable: caracterización de productores PNFH con filtros (antes dentro de pnfh.php). Requiere $db.
include_once __DIR__ . '/pnfh-modelo.php';
$objreporte1 = new pnfhReportesModel();
if(!isset($asAccionCaract)){
	$asAccionCaract = strtok($_SERVER['REQUEST_URI'], '?');
	$asQs = $_GET; unset($asQs['reporte'], $asQs['reporte1']); $asQs['reporte1'] = 1;
	$asAccionCaract .= '?' . http_build_query($asQs);
}
if(isset($_POST['tipor2'])) $_POST['tipor2'] = as_mod_col($_POST['tipor2']);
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
<script>if(!window.Chart4){document.write('<script>window.__asChart1=window.Chart;<\/script><script src="/assets/js/chart4/chart.umd.min.js"><\/script><script>window.Chart4=window.Chart;window.Chart=window.__asChart1;<\/script>');}if(!window.asBarChart){document.write('<script src="/assets/js/ajustes-graficas.js?v=3"><\/script>');}</script>
<section>
  <div class="b-height45"></div>
  <div class="container">
    <div class="b-width80 box-center">
      <div class="b-height15"></div>
      <form class="form-int" name="form2" id="form2" method="POST" action="<?php echo htmlspecialchars($asAccionCaract, ENT_QUOTES, 'UTF-8'); ?>#form2">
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
            $objreporte = new pnfhReportesModel();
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
      <div class="box-img"><canvas id="barChartCaract"></canvas></div>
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
  var barChartCanvas = $('#barChartCaract').get(0).getContext('2d')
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
  asBarChart('barChartCaract', barChartData)
</script>
