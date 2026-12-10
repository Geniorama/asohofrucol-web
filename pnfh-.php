<?php
$banners = $db->Execute("SELECT * FROM bannersHome WHERE seccion=4");
$rssql = $db->Execute("SELECT * FROM contenidos WHERE seccion=4");
$rssqlnuevo = $db->Execute("SELECT * FROM contenidos WHERE seccion=4 AND estado=1 AND nuevocontenido=1");
$direcciones = $db->Execute("SELECT departamentos.codigo FROM directoriooficinas LEFT JOIN departamentos ON departamentos.id=directoriooficinas.departamento_id WHERE directoriooficinas.estado=1");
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
                <h2 class="verde2pnfh"><?php echo $rssql->fields["titulo"]; ?></h2>
              </div>
            </div>
          </div>
          <div class="col-sm-6 align-self-center">
            <p><?php echo  $rssql->fields["subtitulo"]; ?> </p>
          </div>
        </div>
      </div><!-- 85% =======-->
    </div><!-- fin container =======-->
  </div>
  <div class="b-height30"></div>
  <?php if ($banners->fields["estado"] == 1) { ?>
    <a target="_blank" href="<?php echo $banners->fields["vinculo"]; ?>"><img src="<?php echo $banners->fields["img"]; ?>" class="d-block w-100 bpnfh"></a>
  <?php } ?>
</section>

<section class="menuInt">
  <div class="container-fluid sinespa">
    <div class="row">
      <div class="col-6 col-sm sinespa">
        <a class="submenuint menuverd2 activeMenuverd2" href="#Mapas_Ecas">
          Mapas Ecas y <br>
          asistencia técnica
        </a>
      </div>
      <div class="col-6 col-sm sinespa">
        <a class="submenuint menuverd2 item2" href="#Mapas_Ecas">
          Mapa BPA
        </a>
      </div>
      <div class="col-6 col-sm sinespa">
        <a class="submenuint menuverd2 item3" href="#Mapas_Ecas">
          Mapa componente técnico
        </a>
      </div>
      <div class="col-6 col-sm sinespa">
        <a class="submenuint menuverd2 item4" href="#caracterizacion">
          Caracterización productores
        </a>
      </div>
      <div class="col-6 col-sm sinespa">
        <a class="submenuint menuverd2 item5" href="#directorio">
          Directorio Oficinas
        </a>
      </div>
      <div class="col-6 col-sm sinespa">
        <a class="submenuint menuverd2 item6" href="#lineas_p">
          Líneas Productivas
        </a>
      </div>
    </div>
  </div><!-- fin container =======-->
</section>
<a id="Mapas_Ecas"></a>
<div class="b-height45"></div>
<section>
  <div class="container-fluid">
    <div class="anchogrande">
      <div class="row">
        <div class="col-sm-4">
          <div class="prebox">
            <div class="b-height15 mobil"></div>
            <div class="box-circulo">
              <img src="<?php $rssql->MoveNext();
                        echo $rssql->fields["img"]; ?>" class="img-fluid">
            </div>
            <p class="text-cirpnfh colpnfh1"><?php echo $rssql->fields["titulo"]; ?></p>
            <div class="btn-arrow btn-arrow-right btn-arrow-cian2">
              <a href="/visores/Mapa_ECAS_y_Asistencia_Técnica_2021_04_30_758084/index.html" target="_blank">
                <i class="icon i-arrow-large-right"></i>
              </a>
            </div>
          </div>
          <div class="b-height15"></div>
          <?php echo $rssql->fields["texto1"]; ?>
        </div>
        <div class="col-sm-4">
          <div class="prebox">
            <div class="b-height15 mobil"></div>
            <div class="box-circulo">
              <img src="<?php $rssql->MoveNext();
                        echo $rssql->fields["img"]; ?>" class="img-fluid">
            </div>
            <p class="text-cirpnfh colpnfh2"><?php echo $rssql->fields["titulo"]; ?></p>
            <div class="btn-arrow btn-arrow-right btn-arrow-limon">
              <a href="/visores/Mapa_BPA_2021_04_30_304121/index.html" target="_blank">
                <i class="icon i-arrow-large-right"></i>
              </a>
            </div>
          </div>
          <div class="b-height15"></div>
          <?php echo $rssql->fields["texto1"]; ?>
        </div>
        <div class="col-sm-4">
          <div class="prebox">
            <div class="b-height15 mobil"></div>
            <div class="box-circulo">
              <img src="<?php $rssql->MoveNext();
                        echo $rssql->fields["img"]; ?>" class="img-fluid">
            </div>
            <p class="text-cirpnfh colpnfh3"><?php echo $rssql->fields["titulo"]; ?></p>
            <div class="btn-arrow btn-arrow-right btn-arrow-azulsuave">
              <a href="/visores/Componente_Técnico_2021_04_30_096909/index.html" target="_blank">
                <i class="icon i-arrow-large-right"></i>
              </a>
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
            <h2 class="verde2pnfh "><?php $rssql->MoveNext();
                                    echo $rssql->fields["titulo"]; ?></h2>
          </div>
        </div>
        <div class="col-sm-6">
          <img src="<?php echo $rssql->fields["img"]; ?>" class="img-fluid">
        </div>
      </div>
    </div>
  </div>
</section>
<center>el archivo plano debe contener mas columnas</center>
<!-- <section>
  <div class="b-height45"></div>
  <div class="container">
    <div class="b-width80 box-center">
      <div class="b-height15"></div>
      <form class="form-int">
        <div class="row">
          <div class="col-sm-4 col-6">
            <select class="selec-report">
              <option>Año</option>
            </select>
          </div>
          <div class="col-sm-4 col-6">
            <select class="selec-report">
              <option>Etnia</option>
            </select>
          </div>
          <div class="col-sm-4 col-6">
            <select class="selec-report">
              <option>Departamento</option>
            </select>
          </div>
          <div class="col-sm-4 col-6">
            <select class="selec-report">
              <option>Intervalo de edad</option>
            </select>
          </div>

          <div class="col-sm-4 col-6">
            <select class="selec-report">
              <option>Escolaridad</option>
            </select>
          </div>
        </div>
        <div class="btn-rectangulo btn-rectangulo-verde">
          <div class="box-centermb">
            <a href="#">
              <span>Filtrar</span>
              <i class="icon i-arrow-large-right"></i>
            </a>
          </div>
        </div>
      </form>


      <div class="b-height30"></div>
      <h2 class="treport">Descargar reporte</h2>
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
              <th>Género de productores</th>
              <th>Edad del Productor</th>
              <th>Distribución de productores<br>víctimas del conflicto por etnia</th>
              <th>Nivel de Escolaridad</th>
            </tr>

          </thead>
          <tbody>
            <tr>
              <td>Lorem ipsum is it </td>
              <td>000 - 000</td>
              <td>12.256.025.365 </td>
              <td>12.256.025.365</td>
            </tr>
            <tr>
              <td>Lorem ipsum is it </td>
              <td>000 - 000</td>
              <td>12.256.025.365 </td>
              <td>12.256.025.365</td>
            </tr>
            <tr>
              <td>Lorem ipsum is it </td>
              <td>000 - 000</td>
              <td>12.256.025.365 </td>
              <td>12.256.025.365</td>
            </tr>
          </tbody>
          <tfoot>
            <tr>
              <th>Totales</th>
              <th>65.236</th>
              <th>124.587.256.965</th>
              <th>74.589.965.256</th>
            </tr>
          </tfoot>
        </table>
      </div>
      <hr class="hrverd2">
    </div><!-- fin an85======-->

<!-- 
<section>
  <div class="container">
    <div class="b-width80 box-center">
      <div class="row">
        <div class="col-sm-6">
          <h2 class="titugrafi">
            Lorem ipsum is rond
          </h2>
          <div class="b-height15"></div>
          <div class="row">
            <div class="col-8">
              <img src="assets/img/pnfh/graficapnfh.png" class="img-fluid">
            </div>
            <div class="col-4">
              <ul class="licol4 listgr">
                <li>Área Económica <br>y Difusión</li>
              </ul>

              <ul class="licol5 listgr">
                <li>Desarrollo<br>Tecnológico</li>
              </ul>

              <ul class="licol6 listgr">
                <li>Mercadeo y<br>Comercialización</li>
              </ul>
            </div>
          </div>
        </div>
        <div class="col-sm-6">
          <h2 class="titugrafi">
            Lorem ipsum is rond
          </h2>
          <div class="b-height15"></div>
          <div class="b-width75 box-center">
            <img src="assets/img/pnfh/graficast2.png" class="img-fluid">
          </div>
        </div>
      </div>
      <div class="b-height10"></div>
      <hr class="hrverd2">
      <div class="b-height15"></div>
      <div class="row">
        <div class="col-sm-6">
          <h2 class="titugrafi">
            Lorem ipsum is rond
          </h2>
          <div class="b-height15"></div>
          <div class="b-width75 box-center">
            <img src="assets/img/pnfh/graficast3.png" class="img-fluid">
          </div>
        </div>
        <div class="col-sm-6">
          <h2 class="titugrafi">
            Lorem ipsum is rond
          </h2>
          <div class="b-height15"></div>
          <div class="b-width75 box-center">
            <img src="assets/img/pnfh/graficast4.png" class="img-fluid">
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="b-height45"></div>
  </div><!-- fin an85======-->
</div><!-- fin container======-->
</section> -->

<section>
  <div class="container">
    <div class="b-width80 box-center">
      <a id="directorio"></a>
      <div class="row align-items-center">
        <div class="col-sm-6">
          <div class="intitulo middle">
            <img src="assets/img/pnfh/dopnfh.png" class="img-fluid">
            <h2 class="verde2pnfh "><?php $rssql->MoveNext();
                                    echo $rssql->fields["titulo"]; ?></h2>
          </div>
        </div>
        <div class="col-sm-6">
          <img src="<?php echo $rssql->fields["img"]; ?>" class="img-fluid">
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
      <ul class="list-bloque">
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
            <h2 class="verde2pnfh"><?php $rssql->MoveNext();
                                    echo $rssql->fields["titulo"]; ?></h2>
          </div>
        </div>
        <div class="col-sm-5 sinmgMobil">
          <div class="imgprograma-comercio" style="position: relative;">
            <img src="assets/img/pnfh/backpnfh.png" class="img1pypmfh">
            <div class="b-width90 float-right">
              <img src="<?php echo $rssql->fields["img"]; ?>" class="img-fluid imgfull pc">
            </div>
          </div>
        </div>
      </div>
    </div><!-- 80% =======-->
  </div><!-- fin container =======-->
  <div class="b-height15 mobil"></div>
  <img src="<?php echo $rssql->fields["img"]; ?>" class="img-fluid imgfull mobil">
</section>
<center>el archivo plano debe contener mas columnas</center>
<br>
<br>
<br>
<br>

<!-- 
<section>
  <div class="b-height30"></div>
  <div class="container">
    <div class="b-width80 box-center">
      <div class="b-height15"></div>
      <form class="form-int">
        <div class="row">
          <div class="col-sm-4 col-6">
            <select class="selec-report">
              <option>Año</option>
            </select>
          </div>
          <div class="col-sm-4 col-6">
            <select class="selec-report">
              <option>Etnia</option>
            </select>
          </div>
          <div class="col-sm-4 col-6">
            <select class="selec-report">
              <option>Departamento</option>
            </select>
          </div>
          <div class="col-sm-4 col-6">
            <select class="selec-report">
              <option>Intervalo de edad</option>
            </select>
          </div>

          <div class="col-sm-4 col-6">
            <select class="selec-report">
              <option>Escolaridad</option>
            </select>
          </div>
        </div>
        <div class="btn-rectangulo btn-rectangulo-verde">
          <div class="box-centermb">
            <a href="#">
              <span>Filtrar</span>
              <i class="icon i-arrow-large-right"></i>
            </a>
          </div>
        </div>
      </form>

      <div class="b-height30"></div>
      <h2 class="treport">Descargar reporte</h2>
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
              <th>Género de productores</th>
              <th>Edad del Productor</th>
              <th>Distribución de productores<br>víctimas del conflicto por etnia</th>
              <th>Nivel de Escolaridad</th>
            </tr>

          </thead>
          <tbody>
            <tr>
              <td>Lorem ipsum is it </td>
              <td>000 - 000</td>
              <td>12.256.025.365 </td>
              <td>12.256.025.365</td>
            </tr>
            <tr>
              <td>Lorem ipsum is it </td>
              <td>000 - 000</td>
              <td>12.256.025.365 </td>
              <td>12.256.025.365</td>
            </tr>
            <tr>
              <td>Lorem ipsum is it </td>
              <td>000 - 000</td>
              <td>12.256.025.365 </td>
              <td>12.256.025.365</td>
            </tr>
          </tbody>
          <tfoot>
            <tr>
              <th>Totales</th>
              <th>65.236</th>
              <th>124.587.256.965</th>
              <th>74.589.965.256</th>
            </tr>
          </tfoot>
        </table>
      </div>
      <hr class="hrverd2">
    </div><!-- fin an85======-->
<!-- fin container======-->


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
            <a href="#" class="boton2"> <img src="assets/img/Grupo 4616.png"></a>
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
<script>
  $(function() {

    var mapa1 = $('#map').vectorMap({
      map: 'co_merc',
      series: {
        regions: [{
          values: {
            <?php while (!$direcciones->EOF) {
              echo "'" . $direcciones->fields["codigo"] . "': '#b4e817',";
              $direcciones->MoveNext();
            } ?>
          },
          attribute: 'fill'
        }]
      },
      onRegionClick: function(event, code) {
        var name = (code);
        //alert(name);

        $.ajax({
          type: "POST",
          url: "traerdatodirectorio.php",
          data: "codigo=" + name,


          success: function(datos) {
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
</script>