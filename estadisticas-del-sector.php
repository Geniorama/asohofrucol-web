<?php
$banners = $db->Execute("SELECT * FROM bannersHome WHERE seccion=6");
$rssql = $db->Execute("SELECT * FROM contenidos WHERE id=79" );
$contenidos = $db->Execute("SELECT * FROM contenidos WHERE seccion=40");
$base_url = ""; // las rutas de la BD ya traen la barra inicial

#Separar por secciones
$intro = [];
$seccion_1 = [];
$seccion_2 = [];
$seccion_3 = [];
$seccion_4 = [];
$contador = 1;

while (!$contenidos->EOF) {
    // $contador++;
    if($contador == 1){
        $intro = array_merge($intro, array(
            "titulo" => $contenidos->fields["titulo"],
            "subtitulo" => $contenidos->fields["subtitulo"],
            "imagen" => $contenidos->fields["img"],
            "alt" => $contenidos->fields["alt1"],
            "texto1" => $contenidos->fields["texto1"],
            "texto2" => $contenidos->fields["texto2"],
        ));
    } elseif($contador == 2){
        $seccion_1 = array_merge($seccion_1, array(
            "titulo" => $contenidos->fields["titulo"],
            "subtitulo" => $contenidos->fields["subtitulo"],
            "imagen" => $contenidos->fields["img"],
            "alt" => $contenidos->fields["alt1"],
            "texto1" => $contenidos->fields["texto1"],
            "texto2" => $contenidos->fields["texto2"],
        ));
    } elseif($contador == 3){
        $seccion_2 = array_merge($seccion_2, array(
            "titulo" => $contenidos->fields["titulo"],
            "subtitulo" => $contenidos->fields["subtitulo"],
            "imagen" => $contenidos->fields["img"],
            "alt" => $contenidos->fields["alt1"],
            "texto1" => $contenidos->fields["texto1"],
            "texto2" => $contenidos->fields["texto2"],
        ));
    } elseif($contador == 4){
        $seccion_3 = array_merge($seccion_3, array(
            "titulo" => $contenidos->fields["titulo"],
            "subtitulo" => $contenidos->fields["subtitulo"],
            "imagen" => $contenidos->fields["img"],
            "alt" => $contenidos->fields["alt1"],
            "texto1" => $contenidos->fields["texto1"],
            "texto2" => $contenidos->fields["texto2"],
        ));
    } elseif($contador == 5){
        $seccion_4 = array_merge($seccion_4, array(
            "titulo" => $contenidos->fields["titulo"],
            "subtitulo" => $contenidos->fields["subtitulo"],
            "imagen" => $contenidos->fields["img"],
            "alt" => $contenidos->fields["alt1"],
            "texto1" => $contenidos->fields["texto1"],
        ));
    }
    $contador++;
    $contenidos->MoveNext();
}
?>

<?php if(isset($intro["titulo"])): ?>
    <section class="bloq-sup">
        <div class="b-height30"></div>
        <div class="box-titulo">
            <div class="container">
                <div class="b-width85 box-center">
                    <div class="row ttGrand">
                        <div class="col-sm-6">
                            <div class="row">
                                <div class="col-4 col-md-4 align-self-center rectborder">
                                    <div
                                        class="rounded-circle d-flex justify-content-center align-items-center"
                                        style="background-color: #77c324; padding: 10px; width: 122px; height: 122px;">
                                        <img src="assets/img/estadisticas-sector/icono-estadisticas-sector.svg" class="img-fluid">
                                    </div>
                                </div>
                                <div class="col-8 col-md-8 align-self-center">
                                    <h2 style="color: #77c324;" class="intVerde1">
                                        <?php echo $intro["titulo"]; ?>
                                    </h2>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 align-self-center">
                            <p>
                                <?php echo $intro["subtitulo"]; ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div> <!-- fin container -->
        </div>
        <div class="b-height30"></div>
        <a target="_blank" href="#">
            <img src="<?php echo $base_url.$intro["imagen"]; ?>" alt="<?php echo $intro["alt"]; ?>" title="<?php echo $intro["title"]; ?>" class="d-block w-100">
        </a>
    </section>
<?php endif; ?>

<section>
    <div class="d-flex text-center flex-wrap">
        <div class="estadisticas-ancle-btn col-12 col-sm-6 col-lg-3">
            <a class="text-white fw-bold text-decoration-none" style="font-size: 16px;" href="#analisis-general-balanza-comercial">
                Análisis general de la balanza comercial
            </a>
        </div>
        <div class="estadisticas-ancle-btn col-12 col-sm-6 col-lg-3" >
            <a class="text-white fw-bold text-decoration-none" style="font-size: 16px;" href="#monitoreo-precios">
                Monitoreo de precios y abastecimiento 
                en los mercados mayoristas
            </a>
        </div>
        <div class="estadisticas-ancle-btn col-12 col-sm-6 col-lg-3">
            <a class="text-white fw-bold text-decoration-none" style="font-size: 16px;" href="#resultado-evaluaciones">
                Resultado de las evaluaciones 
                agropecuarias municipales – EVAs
            </a>
        </div>
        <div class="estadisticas-ancle-btn col-12 col-sm-6 col-lg-3">
            <a class="text-white fw-bold text-decoration-none" style="font-size: 16px;" href="#plan-nacional-fomento">
                Plan Nacional de Fomento Hortofrutícola - PNFH
            </a>
        </div>
    </div>
</section>

<?php if(isset($seccion_1["titulo"])): ?>
    <section style="scroll-margin-top: 100px" id="analisis-general-balanza-comercial" class="pt-5 bg-white">
        <div class="container">
            <div class="d-flex gap-1 gap-lg-3 align-items-center flex-wrap flex-lg-nowrap">
                <div>
                    <img class="img-fluid" src="<?php echo $base_url.$seccion_1["imagen"]; ?>" alt="<?php echo $seccion_1["alt"]; ?>" title="<?php echo $seccion_1["title"]; ?>">
                </div>
                <div class="mt-2 mt-lg-5">
                    <h3 style="color: #77c324;"><?php echo $seccion_1["titulo"]; ?></h3>
                    <p><?php echo $seccion_1["subtitulo"]; ?></p>
                </div>
            </div>

            <div class="placeholder-power-bi my-5">
                <!-- Insertar aquí estadísticas -->
                <?php echo $seccion_1["texto1"]; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- Banner 2 -->
<section>
    <img class="img-fluid" src="assets/img/estadisticas-sector/banner-2.jpg" alt="">
</section>

<?php if(isset($seccion_2["titulo"])): ?>
    <section style="scroll-margin-top: 100px" id="monitoreo-precios" class="py-5 bg-light">
        <div class="container">
            <div class="d-flex gap-1 gap-lg-3 align-items-center flex-wrap flex-lg-nowrap">
                <div>
                    <img class="img-fluid" src="<?php echo $base_url.$seccion_2["imagen"]; ?>" alt="<?php echo $seccion_2["alt"]; ?>" title="<?php echo $seccion_2["title"]; ?>">
                </div>
                <div class="mt-2">
                    <h3 style="color: #77c324;"><?php echo $seccion_2["titulo"]; ?></h3>
                </div>
            </div>

            <div class="placeholder-power-bi my-5">
                <!-- Insertar aquí estadísticas -->
                <?php echo $seccion_2["texto1"]; ?>
            </div>

            <div class="placeholder-power-bi mt-5">
                <!-- Insertar aquí estadísticas -->
                <?php echo $seccion_2["texto2"]; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php if(isset($seccion_3["titulo"])): ?>
    <section style="scroll-margin-top: 100px" id="resultado-evaluaciones" class="py-5 bg-white">
        <div class="container">
            <div class="d-flex gap-1 gap-lg-3 align-items-center flex-wrap flex-lg-nowrap">
                <div>
                    <img class="img-fluid" src="<?php echo $base_url.$seccion_3["imagen"]; ?>" alt="<?php echo $seccion_3["alt"]; ?>" title="<?php echo $seccion_3["title"]; ?>">
                </div>
                <div class="mt-2">
                    <h3 style="color: #77c324;"><?php echo $seccion_3["titulo"]; ?></h3>
                </div>
            </div>

            <div class="placeholder-power-bi my-5">
                <!-- Insertar aquí estadísticas -->
                <?php echo $seccion_3["texto1"]; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- Banner 3 -->
<section>
    <img class="img-fluid" src="assets/img/estadisticas-sector/banner-3.jpg" alt="">
</section>

<?php if(isset($seccion_4["titulo"])): ?>
    <section style="scroll-margin-top: 100px" id="plan-nacional-fomento" class="py-5 bg-light">
        <div class="container">
            <div class="d-flex gap-1 gap-lg-3 align-items-center flex-wrap flex-lg-nowrap">
                <div>
                    <img class="img-fluid" src="<?php echo $base_url.$seccion_4["imagen"]; ?>" alt="<?php echo $seccion_4["alt"]; ?>" title="<?php echo $seccion_4["title"]; ?>">
                </div>
                <div class="mt-2">
                    <h3 style="color: #77c324;"><?php echo $seccion_4["titulo"]; ?></h3>
                </div>
            </div>

            <div class="placeholder-power-bi my-5">
                <!-- Insertar aquí estadísticas -->
                <?php echo $seccion_4["texto1"]; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<div class="b-height60"></div>
<section >
  <div class="container-fluid sinespa">
    <div class="b-height15"></div>
    <div class="imgfoot">
      <div class="container">
        <div class="anc85">
          <div class="box-texto-foot">
            <div class="texto-t">
              <span><?php echo $rssql->fields["titulo"]; ?></span>
              <p><?php echo $rssql->fields["subtitulo"]; ?></p>
            </div>
            <a href="<?php echo $vinculolafiliece; ?>" class="boton2"> <img src="assets/img/Grupo 4616.png"></a>
          </div>
        </div>
      </div>
      <?php $banners->MoveNext();
      if ($banners->fields["estado"] == 1) { ?>
        <a target="_blank" href="<?php echo $banners->fields["vinculo"];  ?>"> <img src="<?php echo $banners->fields["img"]; ?>" title="<?php echo $banners->fields["alt1"]; ?>" alt="<?php echo $banners->fields["alt1"]; ?>" class="back-imgboot"></a>
      <?php } ?>
    </div>
  </div>
</section>