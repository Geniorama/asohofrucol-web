<?php
$idevento = (int) $_GET["id"]; // entero: evita inyección SQL por el parámetro id
$eventos = $db->Execute("SELECT * FROM eventos WHERE id=" . $idevento);
// G07 · Eventos relacionados: los 2 más recientes publicados, sin el evento actual.
$eventosmas = $db->Execute("SELECT TOP 2 * FROM eventos WHERE estado=1 AND id<>" . $idevento . " ORDER BY fecha DESC, id DESC");
include_once("inc/as-encabezado.php");
$asEnc = as_encabezado_color($eventos->fields["color_encabezado"] ?? ''); // AD03: color propio de la publicación
$host = $_SERVER["HTTP_HOST"];
$url = $_SERVER["REQUEST_URI"];
?>

<!-- table -->
<section>
  <div class="b-height30"></div>

  <div class="b-width80 box-center noticia-area">
    <div class="contenedorTop<?php echo $asEnc["clase"]; ?>">
      <div class="contenedorAzul"<?php echo $asEnc["estilo"]; ?>></div>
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
<?php // G07 (QA Diego): botones de compartir funcionales e independientes de Font Awesome; sin icono duplicado ni etiqueta vacía
$asCompUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$asCompTit = trim(strip_tags(html_entity_decode((string)$eventos->fields["titulo"], ENT_QUOTES, 'UTF-8')));
?>
          <div class="share">
            <div class="red btn-circulo btn-circulo-negro">
              <a href="<?php echo htmlspecialchars($asCompUrl, ENT_QUOTES, 'UTF-8'); ?>" class="as-compartir" data-titulo="<?php echo htmlspecialchars($asCompTit, ENT_QUOTES, 'UTF-8'); ?>" aria-label="Compartir o copiar enlace">
                <svg class="as-compartir__ico" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path fill="currentColor" d="M18 16.1c-.8 0-1.5.3-2 .8l-7.1-4.1c.1-.3.1-.5.1-.8s0-.5-.1-.8L16 7.1c.5.5 1.2.8 2 .8 1.7 0 3-1.3 3-3s-1.3-3-3-3-3 1.3-3 3c0 .3 0 .5.1.8L8 9.8C7.5 9.3 6.8 9 6 9c-1.7 0-3 1.3-3 3s1.3 3 3 3c.8 0 1.5-.3 2-.8l7.1 4.2c-.1.2-.1.5-.1.7 0 1.6 1.3 2.9 2.9 2.9s2.9-1.3 2.9-2.9-1.2-3-2.8-3z"/></svg>
              </a>
            </div>
          </div>
          <div class="twitter">
            <div class="btn-circulo btn-circulo-negro">
              <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode($asCompUrl); ?>&amp;text=<?php echo urlencode($asCompTit); ?>" target="_blank" rel="noopener" aria-label="Compartir en X (abre en una pestaña nueva)">
                <i class="icon i-twitter" aria-hidden="true"></i>
              </a>
            </div>
          </div>
          <div class="instagram">
            <div class="btn-circulo btn-circulo-negro">
              <a href="https://www.instagram.com/asohofrucol/" target="_blank" rel="noopener" aria-label="Instagram de Asohofrucol (abre en una pestaña nueva)">
                <i class="icon i-instagram" aria-hidden="true"></i>
              </a>
            </div>
          </div>
          <div class="facebook">
            <div class="btn-circulo btn-circulo-negro">
              <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($asCompUrl); ?>" target="_blank" rel="noopener" onclick="window.open(this.href, '', 'menubar=no,toolbar=no,resizable=yes,scrollbars=yes,height=300,width=600');return false;" aria-label="Compartir en Facebook (abre en una pestaña nueva)">
                <i class="icon i-facebook" aria-hidden="true"></i>
              </a>
            </div>
          </div>
<?php if (trim(strip_tags((string)$eventos->fields["etiqueta"])) !== '') { ?>
          <div class="etiquetasE">
            <span><?php echo $eventos->fields["etiqueta"]; ?></span>
          </div>
<?php } ?>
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
                  <?php
                    $fechaTxt = trim(html_entity_decode((string)$eventosmas->fields["fecha1"], ENT_QUOTES, "UTF-8"));
                    $mesC = $diaC = $anioC = "";
                    $mesesAbr = array(
                      "enero"=>"Ene","febrero"=>"Feb","marzo"=>"Mar","abril"=>"Abr","mayo"=>"May","junio"=>"Jun",
                      "julio"=>"Jul","agosto"=>"Ago","septiembre"=>"Sep","octubre"=>"Oct","noviembre"=>"Nov","diciembre"=>"Dic"
                    );
                    if (preg_match("/(\d{1,2})\s+de\s+([A-Za-záéíóúñÁÉÍÓÚÑ]+)\s+de\s+(\d{4})/u", $fechaTxt, $fm)) {
                      $diaC = $fm[1];
                      $anioC = $fm[3];
                      $clave = strtr(mb_strtolower($fm[2], "UTF-8"), array("á"=>"a","é"=>"e","í"=>"i","ó"=>"o","ú"=>"u","ñ"=>"n"));
                      $mesC = isset($mesesAbr[$clave]) ? $mesesAbr[$clave] : ucfirst($fm[2]);
                    }
                  ?>
                  <?php if ($diaC !== "") { ?>
                  <div class="mes"><?php echo htmlspecialchars($mesC, ENT_QUOTES, "UTF-8"); ?></div>
                  <div class="dia"><?php echo htmlspecialchars($diaC, ENT_QUOTES, "UTF-8"); ?></div>
                  <div class="anio"><?php echo htmlspecialchars($anioC, ENT_QUOTES, "UTF-8"); ?></div>
                  <?php } else { ?>
                  <div class="mes"><strong><?php echo htmlspecialchars($fechaTxt, ENT_QUOTES, "UTF-8"); ?></strong></div>
                  <?php } ?>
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