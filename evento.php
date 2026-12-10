<?php
$idevento = (int) $_GET["id"]; // entero: evita inyección SQL por el parámetro id
$eventos = $db->Execute("SELECT * FROM eventos WHERE id=" . $idevento);
// G07 · Eventos relacionados: los 2 más recientes publicados, sin el evento actual.
$eventosmas = $db->Execute("SELECT TOP 2 * FROM eventos WHERE estado=1 AND id<>" . $idevento . " ORDER BY fecha DESC, id DESC");
$host = $_SERVER["HTTP_HOST"];
$url = $_SERVER["REQUEST_URI"];
?>

<!-- table -->
<section>
  <div class="b-height30"></div>

  <div class="b-width80 box-center noticia-area">
    <div class="contenedorTop">
      <div class="contenedorAzul"></div>
      <div class="contenedorB">
        <div class="regresar">
          <!-- boton flecha regresar amarillo -->
          <div class="btn-arrow btn-arrow-left btn-arrow-blanco izquierda">
            <a href="noticiasyeventos#eventos">
              <i class="icon i-arrow-large-left"></i>
            </a>
          </div>
          <div class="texto">
            <span>Regresar a Eventos</span>
          </div>
        </div>
        <div class="titulo2 c-subtitle-white">
          <?php echo $eventos->fields["titulo"]; ?>
        </div>
        <div class="imagen text-center">
          <img src="<?php echo $eventos->fields["img"]; ?>" class="img-fluid w-md-75 w-100">
          <div class="pieFoto">
            <?php if ($eventos->fields["credito"] != "") { ?> <?php echo $eventos->fields["credito"];
                                                            } ?>
          </div>
        </div>
        <div class="redesNoticia ">
          <div class="share">
            <!-- boton twitter -->
            <div class="red btn-circulo btn-circulo-negro">
              <a href="#">
                <i class="men fa fa-share-alt" aria-hidden="true"></i>
              </a>
            </div>
            <div class="contador"><span></span></div>
          </div>
          <div class="twitter">
            <!-- boton twitter -->
            <div class="btn-circulo btn-circulo-negro">
              <a href="#">
                <i class="icon i-twitter"></i>
              </a>
            </div>
          </div>
          <div class="instagram">
            <!-- boton instagram -->
            <div class="btn-circulo btn-circulo-negro">
              <a href="#">
                <i class="icon i-instagram"></i>
              </a>
            </div>
          </div>

          <div class="facebook">
            <!-- boton facebook -->
            <div class="btn-circulo btn-circulo-negro">
              <a onclick="javascript:window.open(this.href, '', 'menubar=no,toolbar=no,resizable=yes,scrollbars=yes,height=300,width=600');return false;" target="_blank" title="Share on Facebook" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"]); ?>&t= <?php echo $eventos->fields["titulo"]; ?>">
                <i class="icon i-facebook"></i>
              </a>
              <i class="icon i-facebook"></i>
              </a>
            </div>
          </div>

          <div class="etiquetasE">
            <span><?php echo $eventos->fields["etiqueta"]; ?></span>
          </div>

        </div>
        <div class="textoNoticia">
          <?php echo $eventos->fields["texto"]; ?>
          <br><br>

        </div>

</section>

<section>
  <!--<div class="b-width80 box-center">
    <div class="contenedorTop">
      <div class="contenedorB">
        <div class="row">
          <div class="col-12 col-md-4 bg-event">
            <div>
              <h4 class="tituAgenda ita"> Agenda</h4>
            </div>
          </div>
          <hr class="w-100 m-0 bg-event-l d-md-none">
          <div class="col-12 col-md-8 bg-event">
            <div class="text-right">
              <h4 class="tituAgenda"> Martes 6 de Mayo</h4>
            </div>
          </div>
          <hr class="w-100 m-0 bg-event-l">
          <div class="col-12 col-md-4 bg-event-l">
          </div>
          <div class="col-12 col-md-8 bg-event-l">
            <div class="py-3">
              <p class="mb-0"><strong>Palabras de apertura:</strong> Dr. Álvaro Ernesto Palacio Peláez, Gerente Asohofrucol <br>
                <strong>Profesional experto:</strong> Mauricio Martinez- Agrosavia
              </p>
            </div>
          </div>
          <hr class="w-100 m-0 bg-event-l">
          <div class="col-12 col-md-4 bg-event-l">
            <div class="py-3">
              <h5>
                <img src="assets/img/hoja-morada.png" class="img-fluid">
                10:00 a.m. - 10:20 a.m.
              </h5>
            </div>
          </div>
          <div class="col-12 col-md-8 bg-event-l">
            <div class="py-3">
              <p class="mb-0"><strong>Refrigerio:</strong> 20 minutos</p>
            </div>
          </div>
          <hr class="w-100 m-0">
          <div class="col-12 col-md-12">
            <div class="py-3">
              <h4 class="mb-0">
                BLOQUE AGRONOMICO
              </h4>
            </div>
          </div>
          <hr class="w-100 m-0">
          <div class="col-12 col-md-4">
            <div class="py-3">
              <h5>
                <img src="assets/img/hoja-morada.png" class="img-fluid">
                10:20 a.m. - 11:00 a.m.
              </h5>
            </div>
          </div>
          <div class="col-12 col-md-8">
            <div class="py-3">
              <p class="mb-0"><strong>Conferencia 1:</strong> Criterios Técnicos para la selección de material de siembra con calidad. <br>
                <strong>Profesional experto:</strong> Mauricio Martinez- Agrosavia
              </p>
            </div>
          </div>
          <hr class="w-100 m-0">
          <div class="col-12 col-md-4">
            <div class="py-3">
              <h5>
                <img src="assets/img/hoja-morada.png" class="img-fluid">
                11:00 a.m. - 12:00 a.m.
              </h5>
            </div>
          </div>
          <div class="col-12 col-md-8">
            <div class="py-3">
              <p class="mb-0"><strong>Conferencia 2:</strong> Aspectos relevantes de la certificación global GAP. <br>
                <strong>Profesional experto:</strong> Leonardo Ferrer- Gerente Técnico Panamá y Colombia - Global GAP. - Agrosavia
              </p>
            </div>
          </div>
          <hr class="w-100 m-0 bg-event-l">
          <div class="col-12 col-md-4 bg-event-l">
            <div class="py-3">
              <h5>
                <img src="assets/img/hoja-morada.png" class="img-fluid">
                12:00 a.m. - 1:00 p.m.
              </h5>
            </div>
          </div>
          <div class="col-12 col-md-8 bg-event-l">
            <div class="py-3">
              <p class="mb-0"><strong>Almuerzo:</strong> 1 hora</p>
            </div>
          </div>
          <hr class="w-100 m-0">
          <div class="col-12 col-md-4">
            <div class="py-3">
              <h5>
                <img src="assets/img/hoja-morada.png" class="img-fluid">
                1:00 p.m. - 2:00 p.m.
              </h5>
            </div>
          </div>
          <div class="col-12 col-md-8">
            <div class="py-3">
              <p class="mb-0"><strong>Conferencia 3:</strong> Plan Nutricional - Ferti riego para aguacate. <br>
                <strong>Profesional experto:</strong> Luis Niguel Peregrin- Murcia España
              </p>
            </div>
          </div>
          <hr class="w-100 m-0">
          <div class="col-12 col-md-4">
            <div class="py-3">
              <h5>
                <img src="assets/img/hoja-morada.png" class="img-fluid">
                2:00 p.m. - 3:00 p.m.
              </h5>
            </div>
          </div>
          <div class="col-12 col-md-8">
            <div class="py-3">
              <p class="mb-0"><strong>Conferencia 4:</strong> Medidas de control fitosanitario para el manejo de plagas en el cultivo de aguacate <br>
                <strong>Profesional experto:</strong> Jaime Cardenas- Instituto Colombiano Agropecuario- ICA
              </p>
            </div>
          </div>
          <hr class="w-100 m-0">
          <div class="col-12 col-md-4">
            <div class="py-3">
              <h5>
                <img src="assets/img/hoja-morada.png" class="img-fluid">
                3:00 p.m. - 4:00 p.m.
              </h5>
            </div>
          </div>
          <div class="col-12 col-md-8">
            <div class="py-3">
              <p class="mb-0"><strong>Conferencia 5:</strong> Límites máximos de residualidad aplicados para aguacate bajo la reglamentación de la unión europea <br>
                <strong>Profesional experto:</strong> Manuel Orpella. Comisión Europea-Bruselas
              </p>
            </div>
          </div>
          <hr class="w-100 m-0">
          <div class="col-12 col-md-4">
            <div class="py-3">
              <h5>
                <img src="assets/img/hoja-morada.png" class="img-fluid">
                4:00 p.m. - 5:00 p.m.
              </h5>
            </div>
          </div>
          <div class="col-12 col-md-8">
            <div class="py-3">
              <p class="mb-0"><strong>Conferencia 6:</strong> Modelo cooperativo aplicado a productores de aguacate <br>
                <strong>Profesional experto:</strong> Francisco Hurtado- Murcia España. Gemina
              </p>
            </div>
          </div>
          <hr class="w-100 m-0">
        </div>
      </div>
    </div>
  </div>
-->
  <div class="b-height10"></div>

  <!--
  <div class="b-width80 box-center">
    <div class="contenedorTop">
      <div class="contenedorB">
        <div class="row">
          <div class="col-12 col-md-4 bg-event">
            <div class="py-3">
              <h4 class="tituAgenda ita"> Agenda</h4>
            </div>
          </div>
          <hr class="w-100 m-0 bg-event-l d-md-none">
          <div class="col-12 col-md-8 bg-event">
            <div class="text-right">
              <h4 class="tituAgenda"> Miércoles 7 de Mayo</h4>
            </div>
          </div>
          <hr class="w-100 m-0">
          <div class="col-12 col-md-4">
            <div class="py-3">
              <h5>
                <img src="assets/img/hoja-morada.png" class="img-fluid">
                8:30 a.m. - 9:30 a.m.
              </h5>
            </div>
          </div>
          <div class="col-12 col-md-8">
            <div class="py-3">
              <p class="mb-0"><strong>Conferencia 7:</strong> Manejo de orgánicos y biológicos en el cultivo de aguacate <br>
                <strong>Profesional experto:</strong> Miguel Uribe Londoño- Invesa
              </p>
            </div>
          </div>
          <hr class="w-100 m-0">
          <div class="col-12 col-md-4">
            <div class="py-3">
              <h5>
                <img src="assets/img/hoja-morada.png" class="img-fluid">
                9:30 a.m. - 10:30 a.m.
              </h5>
            </div>
          </div>
          <div class="col-12 col-md-8">
            <div class="py-3">
              <p class="mb-0"><strong>Conferencia 8:</strong> Conceptos generales del modelo agricultura tropical para Aguacate Hass <br>
                <strong>Profesional experto:</strong> Sandra Medina- Profesional Técnico de buenas prácticas agrícolas
              </p>
            </div>
          </div>
          <hr class="w-100 m-0 bg-event-l">
          <div class="col-12 col-md-4 bg-event-l">
            <div class="py-3">
              <h5>
                <img src="assets/img/hoja-morada.png" class="img-fluid">
                10:30 a.m. - 11:00 a.m.
              </h5>
            </div>
          </div>
          <div class="col-12 col-md-8 bg-event-l">
            <div class="py-3">
              <p class="mb-0"><strong>Refrigerio:</strong> 30 minutos</p>
            </div>
          </div>
          <hr class="w-100 m-0">
          <div class="col-12 col-md-4">
            <div class="py-3">
              <h5>
                <img src="assets/img/hoja-morada.png" class="img-fluid">
                11:00 a.m. - 12:00 a.m.
              </h5>
            </div>
          </div>
          <div class="col-12 col-md-8">
            <div class="py-3">
              <p class="mb-0"><strong>Conferencia 9:</strong> Manejo de la cadena de frío para la conservación del aguacate en el mercado nacional e internacional <br>
                <strong>Profesional experto:</strong> Pedro Aguilar- Westfalia
              </p>
            </div>
          </div>
          <hr class="w-100 m-0 bg-event-l">
          <div class="col-12 col-md-4 bg-event-l">
            <div class="py-3">
              <h5>
                <img src="assets/img/hoja-morada.png" class="img-fluid">
                12:00 a.m. - 1:00 p.m.
              </h5>
            </div>
          </div>
          <div class="col-12 col-md-8 bg-event-l">
            <div class="py-3">
              <p class="mb-0"><strong>Almuerzo:</strong> 1 hora</p>
            </div>
          </div>
          <hr class="w-100 m-0">
          <div class="col-12 col-md-4">
            <div class="py-3">
              <h5>
                <img src="assets/img/hoja-morada.png" class="img-fluid">
                1:00 p.m. - 2:00 p.m.
              </h5>
            </div>
          </div>
          <div class="col-12 col-md-8">
            <div class="py-3">
              <p class="mb-0"><strong>Conferencia 10:</strong> Postcosecha, calidad del producto destinado a la exportación <br>
                <strong>Profesional experto:</strong> Bruno Defilipi Bruzzone. Ingeniero Agrónomo Ph. D. Fisiologia Postcosecha. Inia. Chile.
              </p>
            </div>
          </div>
          <hr class="w-100 m-0">
          <div class="col-12 col-md-4">
            <div class="py-3">
              <h5>
                <img src="assets/img/hoja-morada.png" class="img-fluid">
                4:00 p.m. - 5:00 p.m.
              </h5>
            </div>
          </div>
          <div class="col-12 col-md-8">
            <div class="py-3">
              <p class="mb-0"><strong>Conferencia 6:</strong> Modelo cooperativo aplicado a productores de aguacate <br>
                <strong>Profesional experto:</strong> Francisco Hurtado- Murcia España. Gemina
              </p>
            </div>
          </div>
          <hr class="w-100 m-0">
          <div class="col-12 col-md-12">
            <div class="py-3">
              <h4>
                BLOQUE DE COMPETENCIAS EXPORTADORAS
              </h4>
            </div>
          </div>
          <hr class="w-100 m-0">
          <div class="col-12 col-md-4">
            <div class="py-3">
              <h5>
                <img src="assets/img/hoja-morada.png" class="img-fluid">
                2:00 p.m. - 3:00 p.m.
              </h5>
            </div>
          </div>
          <div class="col-12 col-md-8">
            <div class="py-3">
              <p class="mb-0"><strong>Conferencia 11:</strong> Polinizadores <br>
                <strong>Profesional experto:</strong> Andrea Amalia Ramos- Instituto Colombiano Agropecuario
              </p>
            </div>
          </div>
          <hr class="w-100 m-0">
          <div class="col-12 col-md-4">
            <div class="py-3">
              <h5>
                <img src="assets/img/hoja-morada.png" class="img-fluid">
                3:00 p.m. - 4:00 p.m.
              </h5>
            </div>
          </div>
          <div class="col-12 col-md-8">
            <div class="py-3">
              <p class="mb-0"><strong>Conferencia 12:</strong> Oportunidades de los mercados internacionales para el Aguacate Hass <br>
                <strong>Profesional experto:</strong> Oscar Bolaños. Vicepresidencia De Exportaciones Procolombia
              </p>
            </div>
          </div>
          <hr class="w-100 m-0">
          <div class="col-12 col-md-4">
            <div class="py-3">
              <h5>
                <img src="assets/img/hoja-morada.png" class="img-fluid">
                4:00 p.m. - 5:00 p.m.
              </h5>
            </div>
          </div>
          <div class="col-12 col-md-8">
            <div class="py-3">
              <p class="mb-0"><strong>Conferencia 13:</strong> Rueda de negocios virtual para productores de Aguacate Hass <br>
                <strong>Profesional experto:</strong> Cartama, Westfalia, Hass Colombia, Fruty Green, Jardín Exotics
              </p>
            </div>
          </div>
          <hr class="w-100 m-0 bg-event-l">
          <div class="col-12 col-md-4 bg-event-l">
          </div>
          <div class="col-12 col-md-8 bg-event-l">
            <div class="py-3">
              <p class="mb-0"><strong>Cierre:</strong> Dr. Álvaro Ernesto Palacio Peláez- Gerente Asohofrucol</p>
            </div>
          </div>
          <hr class="w-100 m-0">
        </div>
      </div>
    </div>
  </div> -->
  <div class="b-height60"></div>

  <div class="container">
    <div class="row justify-content-center">
      <!-- tarjetica eventos -->
      <?php while (!$eventosmas->EOF) { ?>
        <div class=" menosLeft col-md-4">
          <div class="tarjetaEvento">
            <div class="row">
              <div class="col-4 gris">
                <div class="contenedor text-center">
                  <div class="mes">
                    May
                  </div>
                  <div class="dia">
                    09
                  </div>
                  <div class="anio">
                    2021
                  </div>
                </div>
              </div>
              <div class="col-8 fondoAzul">
                <div class="contenedor">
                  <div class="col-12 notoSerifW">
                    <p class="mb-0" class="mb-0"><?php echo $eventosmas->fields["titulo"]; ?></p>
                    <div class="btn-arrow btn-arrow-right btn-arrow-blanco">					
                      <a href="evento?id=<?php echo $eventosmas->fields["id"]; ?>">
                        <i class="icon i-arrow-large-right"></i>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      <?php $eventosmas->MoveNext();
      } ?>

    </div>
  </div>
  <div class="b-height60"></div>
</section>