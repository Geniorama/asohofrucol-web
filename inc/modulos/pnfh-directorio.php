<?php
// Módulo reutilizable: mapa del directorio de oficinas PNFH (antes dentro de pnfh.php). Requiere $db.
$direcciones = $db->Execute("SELECT departamentos.codigo FROM directoriooficinas LEFT JOIN departamentos ON departamentos.id=directoriooficinas.departamento_id WHERE directoriooficinas.estado=1");
?>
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
<script>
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
</script>
