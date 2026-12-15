<?php include_once(__DIR__ . '/inc/as-plantilla-switch.php');
if (as_pp_reemplazo('somos-agricultura-tropical')) { $_GET['p'] = 'somos-agricultura-tropical'; include(__DIR__ . '/proyecto-pagina.php'); return; } ?>
<?php
$banners = $db->Execute("SELECT * FROM bannersHome WHERE seccion=6");
$rssql = $db->Execute("SELECT * FROM contenidos WHERE id=79" );
$contenidos = $db->Execute("SELECT * FROM contenidos WHERE seccion=50");
$archivosBioinsumos = $db->Execute("SELECT * FROM archivosAgricultura WHERE seccion='bioinsumos'");
$base_url = "/"; // relativo: funciona en demo y producción

$intro = [];
$seccion_1 = [];
$seccion_2 = [];
$seccion_3 = [];
$seccion_4 = [];
$seccion_5 = [];
$seccion_6 = [];
$seccion_7 = [];
$seccion_8 = [];
$seccion_9 = [];
$seccion_10 = [];
$seccion_11 = [];
$seccion_12 = [];
$seccion_13 = [];
$seccion_14 = [];
$seccion_15 = [];
$seccion_16 = [];
$seccion_17 = [];
$seccion_18 = [];
$seccion_19 = [];

$contador = 1;

// var_dump($archivosBioinsumos);

function get_values_fields($content){
    return [
        "titulo" => $content -> fields["titulo"],
        "subtitulo" => $content -> fields["subtitulo"],
        "imagen" => $content -> fields["img"],
        "alt" => $content -> fields["alt1"],
        "texto1" => $content -> fields["texto1"],
        "texto2" => $content -> fields["texto2"],
    ];
}

while (!$contenidos->EOF) {
    // $contador++;
    if($contador == 1){
        $intro = array_merge($intro, get_values_fields($contenidos));
    } elseif($contador == 2){
        $seccion_1 = array_merge($seccion_1, get_values_fields($contenidos));
    } elseif($contador == 3){
        $seccion_2 = array_merge($seccion_2, get_values_fields($contenidos));
    } elseif($contador == 4){
        $seccion_3 = array_merge($seccion_3, get_values_fields($contenidos));
    } elseif($contador == 5){
        $seccion_4 = array_merge($seccion_4, get_values_fields($contenidos));
    } elseif($contador == 6){
        $seccion_5 = array_merge($seccion_5, get_values_fields($contenidos));
    } elseif($contador == 7){
        $seccion_6 = array_merge($seccion_6, get_values_fields($contenidos));
    } elseif($contador == 8){
        $seccion_7 = array_merge($seccion_7, get_values_fields($contenidos));
    } elseif($contador == 9){
        $seccion_8 = array_merge($seccion_8, get_values_fields($contenidos));
    } elseif($contador == 10){
        $seccion_9 = array_merge($seccion_9, get_values_fields($contenidos));
    } elseif($contador == 11){
        $seccion_10 = array_merge($seccion_10, get_values_fields($contenidos));
    } elseif($contador == 12){
        $seccion_11 = array_merge($seccion_11, get_values_fields($contenidos));
    } elseif($contador == 13){
        $seccion_12 = array_merge($seccion_12, get_values_fields($contenidos));
    } elseif($contador == 14){
        $seccion_13 = array_merge($seccion_13, get_values_fields($contenidos));
    } elseif($contador == 15){
        $seccion_14 = array_merge($seccion_14, get_values_fields($contenidos));
    } elseif($contador == 16){
        $seccion_15 = array_merge($seccion_15, get_values_fields($contenidos));
    } elseif($contador == 17){
        $seccion_16 = array_merge($seccion_16, get_values_fields($contenidos));
    } elseif($contador == 18){
        $seccion_17 = array_merge($seccion_17, get_values_fields($contenidos));
    } elseif($contador == 19){
        $seccion_18 = array_merge($seccion_18, get_values_fields($contenidos));
    } elseif($contador == 20){
        $seccion_19 = array_merge($seccion_19, get_values_fields($contenidos));
    } 
    $contador++;
    $contenidos->MoveNext();
}

?>

<style>
    .as-car-casos-exito .description h3{
    color: #77c324;
    font-size: 21px;
    margin-bottom: 20px;
    }

    .as-car-casos-exito .description ul{
        text-align: left;
    }

    .as-car-casos-exito .description > ul{
        padding-left: 0px !important;
    }

    .as-car-casos-exito .description img{
    width: 100% !important;
    height: auto !important;
    }

    .as-car-casos-exito .description > ul > li{
        margin-bottom: 20px !important;
        position: relative;
        padding-left: 30px;
    }

    .as-car-casos-exito .description > ul > li::before{
        content: "";
        position: absolute;
        left: 0;
        top: 15px;
        transform: translateY(-50%);
        width: 24px;
        height: 24px;
        background-image: url('http://localhost/web_asohofrucol/assets/img/somos-agricultura/path-4894@2x.png');
        background-size: contain;
        background-repeat: no-repeat;
        
    }
    
    .as-car-casos-exito .description > ul > li > strong{
        margin-bottom: 17px !important;
        display: inline-block;
    }

    .as-car-casos-exito .description > ul > li > ul{
        list-style: disc;
        padding-left: 0px !important;
    }

    .as-car-casos-exito .description > ul > li > ul > li{
        margin-bottom: 10px !important;
    }

    .as-car-casos-exito .description > ul > li > ul > li::marker{
        color: #77c324 !important;
    }

    .as-car-casos-exito .description > ul > li > ul > li > strong {
        color: #717e86 !important;
    }
    /* #717e86 */
</style>

<?php if(isset($intro["titulo"])): ?>
    <section class="bloq-sup">
        <div class="b-height30"></div>
        <div class="box-titulo" style="background: white; background-image: none !important; height: auto;">
            <div class="container">
                <div class="b-width85 box-center">
                    <div class="row ttGrand">
                        <div class="col-sm-6">
                            <div class="row">
                                <div class="col-4 col-md-4 align-self-center rectborder">
                                    <div
                                        class="rounded-circle d-flex justify-content-center align-items-center"
                                        style="background-color: #77c324; padding: 10px; width: 122px; height: 122px;">
                                        <img src="assets/img/somos-agricultura/icono-somos-agricultura.svg" class="img-fluid">
                                    </div>
                                </div>
                                <div class="col-8 col-md-8 align-self-center">
                                    <h4 class="fw-bold">Modelo productivo</h4>
                                    <h2 style="color: #77c324;" class="intVerde1"><?php echo $intro['titulo']; ?></h2>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 align-self-center">
                            <p>
                                <?php echo $intro['subtitulo']; ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div> <!-- fin container -->
        </div>
        <div class="b-height30"></div>
        <a target="_blank" href="#">
            <img src="<?php echo $base_url.$intro["imagen"] ?>" alt="<?php echo $intro['alt1']; ?>" title="<?php echo $intro['alt1']; ?>" class="d-block w-100">
        </a>
    </section>
<?php endif; ?>

<section>
    <div class="d-flex text-center flex-wrap">
        <div class="estadisticas-ancle-btn col-12 col-sm-6 col-lg-2">
            <a class="text-white fw-bold text-decoration-none" style="font-size: 16px;" href="#nuestro-modelo">
                Nuestro modelo
            </a>
        </div>
        <div class="estadisticas-ancle-btn col-12 col-sm-6 col-lg-2" >
            <a class="text-white fw-bold text-decoration-none" style="font-size: 16px;" href="#pilares">
                Criterios del modelo productivo
            </a>
        </div>
        <div class="estadisticas-ancle-btn col-12 col-sm-6 col-lg-2">
            <a class="text-white fw-bold text-decoration-none" style="font-size: 16px;" href="#trayectoria">
                Trayectoria del modelo
            </a>
        </div>
        <div class="estadisticas-ancle-btn col-12 col-sm-6 col-lg-2">
            <a class="text-white fw-bold text-decoration-none" style="font-size: 16px;" href="#aprenda">
                Aprenda a preparar los bioinsumos
            </a>
        </div>
        <div class="estadisticas-ancle-btn col-12 col-sm-6 col-lg-2">
            <a class="text-white fw-bold text-decoration-none" style="font-size: 16px;" href="#casos">
                Casos de éxito
            </a>
        </div>
        <div class="estadisticas-ancle-btn col-12 col-sm-6 col-lg-2">
            <a class="text-white fw-bold text-decoration-none" style="font-size: 16px;" href="#somos-agricultura">
                Somos Agricultura Tropical en TV
            </a>
        </div>
    </div>
</section>

<?php if(isset($seccion_1["titulo"])): ?>
    <section id="nuestro-modelo" style="margin-top: 90px; scroll-margin-top: 100px;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12 col-lg-6">
                    <div class="d-flex gap-lg-4 flex-wrap flex-lg-nowrap px-4">
                        <div>
                            <img style="min-width: 100px;" class="img-fluid" src="assets/img/somos-agricultura/grupo-3904.jpg" alt="">
                        </div>
                        <div class="mt-lg-5">
                            <h4 class="fw-bold" style="color: #77c324; font-size: 44px;"><?php echo $seccion_1["titulo"] ?></h4>
                            <p><?php echo $seccion_1["texto1"] ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="px-4">
                        <img class="img-fluid" src="<?php echo $base_url.$seccion_1["imagen"] ?>" alt="<?php echo $seccion_1["alt1"] ?>">
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<section style="scroll-margin-top: 100px;" id="pilares" class="py-5">
    <?php if(isset($seccion_2["titulo"])): ?>
        <div class="container">
        <div class="d-flex gap-lg-4 flex-wrap flex-lg-nowrap px-4">
            <div>
                <img style="min-width: 100px;" class="img-fluid" src="assets/img/somos-agricultura/grupo-7251.jpg" alt="">
            </div>
            <div class="mt-lg-5">
                <h4 class="fw-bold" style="color: #77c324; font-size: 44px;"><?php echo $seccion_2["titulo"] ?></h4>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="container-fluid mt-5 px-5">
        <div class="as-car-pilares">
            <!-- Item -->
            <?php if(isset($seccion_3["titulo"])): ?>
                <div class="px-3 item">
                    <div class="as-card-article yellow bg-light">
                        <div class="as-card-article__box-image" style="border: none;">
                            <img src="<?php echo $base_url.$seccion_3["imagen"] ?>" class="as-card-article__box-image__image w-100" src="" alt="">
                        </div>
                        <div class="as-card-article__box-content p-4">
                            <div class="as-card-article__heading">
                                <h5 class="as-card-article__heading__title fw-bold mb-0"><?php echo $seccion_3["titulo"] ?></h5>
                                <span class="as-card-article__heading__subtitle font-italic"><?php echo $seccion_3["subtitulo"] ?></span>
                            </div>

                            <div class="as-card-article__body mt-5">
                                <?php 
                                    echo $seccion_3["texto1"];
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Item -->
            <?php if(isset($seccion_4["titulo"])): ?>
                <div class="px-3 item">
                    <div class="as-card-article blue bg-light">
                        <div class="as-card-article__box-image" style="border: none;">
                            <img src="<?php echo $base_url.$seccion_4["imagen"] ?>" class="as-card-article__box-image__image w-100" src="" alt="">
                        </div>
                        <div class="as-card-article__box-content p-4">
                            <div class="as-card-article__heading">
                                <h5 class="as-card-article__heading__title fw-bold mb-0"><?php echo $seccion_4["titulo"] ?></h5>
                                <span class="as-card-article__heading__subtitle font-italic"><?php echo $seccion_4["subtitulo"] ?></span>
                            </div>

                            <div class="as-card-article__body mt-5">
                                <?php 
                                    echo $seccion_4["texto1"];
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Item -->
            <?php if(isset($seccion_5["titulo"])): ?>
                <div class="px-3 item">
                    <div class="as-card-article green bg-light">
                        <div class="as-card-article__box-image" style="border: none;">
                            <img src="<?php echo $base_url.$seccion_5["imagen"] ?>" class="as-card-article__box-image__image w-100" src="" alt="">
                        </div>
                        <div class="as-card-article__box-content p-4">
                            <div class="as-card-article__heading">
                                <h5 class="as-card-article__heading__title fw-bold mb-0"><?php echo $seccion_5["titulo"] ?></h5>
                                <span class="as-card-article__heading__subtitle font-italic"><?php echo $seccion_5["subtitulo"] ?></span>
                            </div>

                            <div class="as-card-article__body mt-5">
                                <?php echo $seccion_5["texto1"] ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Item -->
            <?php if(isset($seccion_6["titulo"])): ?>
                <div class="px-3 item">
                    <div class="as-card-article purple bg-light">
                        <div class="as-card-article__box-image" style="border: none;">
                            <img src="<?php echo $base_url.$seccion_6["imagen"] ?>" class="as-card-article__box-image__image w-100" src="" alt="">
                        </div>
                        <div class="as-card-article__box-content p-4">
                            <div class="as-card-article__heading">
                                <h5 class="as-card-article__heading__title fw-bold mb-0"><?php echo $seccion_6["titulo"] ?></h5>
                                <span class="as-card-article__heading__subtitle font-italic"><?php echo $seccion_6["subtitulo"] ?></span>
                            </div>

                            <div class="as-card-article__body mt-5">
                                <?php echo $seccion_6["texto1"] ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section style="background-color: #ffd800; scroll-margin-top: 100px" id="trayectoria" class="py-5">
    <div class="container">
        <?php if(isset($seccion_7["titulo"])): ?>
            <div class="d-none d-md-flex gap-lg-4 flex-wrap flex-lg-nowrap px-4">
                <div>
                    <img style="min-width: 100px;" class="img-fluid" src="assets/img/somos-agricultura/grupo-7223.jpg" alt="">
                </div>
                <div class="mt-lg-5">
                    <h4 class="fw-bold" style="color: white; font-size: 44px;"><?php echo $seccion_7["titulo"] ?></h4>
                </div>
            </div>
        <?php endif; ?>
        <!-- Imagen Desktop -->
        <?php if(isset($seccion_8["imagen"])): ?>
            <img class="img-fluid mt-4 d-none d-lg-block mx-auto" src="<?php echo $base_url.$seccion_8["imagen"] ?>" alt="<?php echo $seccion_8["alt"] ?>">
        <?php endif; ?>

        <!-- Imagen Mobile -->
        <?php if(isset($seccion_9["imagen"])): ?>
            <img class="img-fluid mt-4 d-lg-none mx-auto" src="<?php echo $base_url.$seccion_9["imagen"] ?>" alt="<?php echo $seccion_9["alt"] ?>">
        <?php endif; ?>
    </div>
</section>

<?php if(isset($seccion_10["titulo"])): ?>
    <section>
        <div style="background-color: #77c324;" class="row align-items-center">
            <div class="col-12 col-lg-6 px-0">
                <img style="object-fit: cover;" class="w-100 h-100" src="<?php echo $base_url.$seccion_10["imagen"] ?>" alt="<?php echo $seccion_10["alt"] ?>">
            </div>
            <div class="col-12 col-lg-6">
                <div style="max-width: 550px;" class="p-5 h-100">
                    <p style="font-size: 35px; line-height: 1.2em;" class="fw-bold text-white">
                        "<span class="text-dark"><?php echo $seccion_10["titulo"] ?></span>
                        <span><?php echo $seccion_10["subtitulo"] ?></span>"
                    </p>

                    <p class="font-italic fw-bold mt-2">
                        <!-- Texto sin etiquetas HTML -->
                        <?php echo strip_tags($seccion_10["texto1"]) ?>
                    </p>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- Preparación Bioinsumos -->

<section style="scroll-margin-top: 100px;" id="aprenda" class="py-5">
    <div class="container">
        <?php if(isset($seccion_11["titulo"])): ?>
        <div class="row align-items-center">
           
                <div class="col-12 col-md-6">
                    <div class="d-flex gap-lg-4 flex-wrap flex-lg-nowrap px-4">
                        <div>
                            <img style="min-width: 100px;" class="img-fluid" src="<?php echo $base_url.$seccion_11["imagen"] ?>" alt="<?php echo $seccion_11["alt"] ?>">
                        </div>
                        <div class="mt-lg-5">
                            <h4 class="fw-bold" style="color: #77c324; font-size: 44px;"><?php echo $seccion_11["titulo"] ?></h4>
                        </div>
                    </div>
                </div>
           
            <div class="col-12 col-md-6">
                <div class="px-4 px-lg-5">
                    <p class="mt-lg-5">
                        <?php echo $seccion_11["texto1"] ?>
                    </p>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="mt-5">
            <div class="as-car-bioinsumos position-relative">
                <?php foreach($archivosBioinsumos as $archivo): ?>
                    <div>
                        <div class="as-card-file-download px-3">
                            <img src="<?php echo $base_url.$archivo["img"] ?>" alt="" class="img-fluid">
                            <a href="<?php echo $base_url.$archivo["archivo"] ?>" download class="d-block mt-3 text-decoration-none fw-bold text-dark">                            
                                <span class="d-inline-block mr-2">Descargar</span>
                                <span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" viewBox="0 0 35 35">
                                        <g data-name="Grupo 7257" transform="translate(-725 -6290)">
                                            <circle data-name="Elipse 349" cx="17.5" cy="17.5" r="17.5" transform="rotate(90 -2765 3525)" style="fill:#ffd800"/>
                                            <g data-name="Grupo 1405">
                                                <path data-name="Trazado 453" d="m3924.145 12067.852 7.324 8-7.324 8" transform="rotate(90 5216.615 7602.238)" style="stroke-miterlimit:10;fill:none;stroke:#000;stroke-width:3px"/>
                                                <path data-name="Trazado 629" d="M-23447.652-21212h-18.77" transform="rotate(90 -25116.711 4647.711)" style="fill:none;stroke:#000;stroke-width:3px"/>
                                            </g>
                                        </g>
                                    </svg>
                                </span>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section style="scroll-margin-top: 100px;" id="casos" class="py-5">
    <?php if(isset($seccion_12["titulo"])): ?>
        <div class="container">
            <div class="d-flex gap-lg-4 flex-wrap flex-lg-nowrap justify-content-center justify-content-lg-between align-items-center">
                <div class="d-flex gap-lg-4 flex-wrap flex-lg-nowrap px-4">
                    <div>
                        <img style="min-width: 100px;" class="img-fluid" src="<?php echo $base_url.$seccion_12["imagen"] ?>" alt="<?php echo $seccion_12["alt"] ?>">
                    </div>
                    <div class="mt-lg-5">
                        <h4 class="fw-bold" style="color: #77c324; font-size: 44px;"><?php echo $seccion_12["titulo"] ?></h4>
                    </div>
                </div>
                <p style="color: #717e86; font-size: 16px; margin-bottom: -2rem;" class="font-italic fw-bold"><?php echo strip_tags($seccion_12["texto1"]) ?></p>
            </div>
        </div>
    <?php endif; ?>
    <div style="max-width: 1600px;" class="container-fluid mt-5 px-5">
        <div class="as-car-casos-exito">
            <?php if(isset($seccion_13["titulo"])): ?>
                <div>
                    <div style="background-color: #f2f6f7;" class="text-center mx-3">
                        <div style="background-color: #ffb000;" class="px-5 py-3 text-white">
                            <h5 style="font-size: 14px; letter-spacing: 0.43px;" class="fw-bold"><?php echo $seccion_13["subtitulo"] ?></h5>
                            <h3 style="font-family: 'Noto Serif', serif; font-size: 30px;" class="m-0 font-italic fw-bold"><?php echo $seccion_13["titulo"] ?></h3>
                        </div>
                        <div class="py-2">
                            <img class="img-fluid mx-auto" src="<?php echo $base_url.$seccion_13["imagen"] ?>" alt="<?php echo $seccion_13["alt"] ?>">
                        </div>
                        <div class="bg-white p-4 border description">
                            <?php echo $seccion_13["texto1"] ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if(isset($seccion_14["titulo"])): ?>
                <div>
                    <div style="background-color: #f2f6f7;" class="text-center mx-3">
                        <div style="background-color: #77c324;" class="px-5 py-3 text-white">
                            <h5 style="font-size: 14px; letter-spacing: 0.43px;" class="fw-bold"><?php echo $seccion_14["subtitulo"] ?></h5>
                            <h3 style="font-family: 'Noto Serif', serif; font-size: 30px;" class="m-0 font-italic fw-bold"><?php echo $seccion_14["titulo"] ?></h3>
                        </div>
                        <div class="py-2">
                            <img class="img-fluid mx-auto" src="assets/img/somos-agricultura/caso-2-top.png" alt="">
                        </div>
                        <div class="bg-white p-4 border description">
                            <?php echo $seccion_14["texto1"] ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if(isset($seccion_15["titulo"])): ?>
                <div>
                    <div style="background-color: #f2f6f7;" class="text-center mx-3">
                        <div style="background-color: #8c6dff;" class="px-5 py-3 text-white">
                            <h5 style="font-size: 14px; letter-spacing: 0.43px;" class="fw-bold"><?php echo $seccion_15["subtitulo"] ?></h5>
                            <h3 style="font-family: 'Noto Serif', serif; font-size: 30px;" class="m-0 font-italic fw-bold"><?php echo $seccion_15["titulo"] ?></h3>
                        </div>
                        <div class="py-2">
                            <img style="max-width: 296px;" class="img-fluid mx-auto" src="assets/img/somos-agricultura/caso-3-top.png" alt="">
                        </div>
                        <div class="bg-white p-4 border description">
                            <?php echo $seccion_15["texto1"] ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section style="scroll-margin-top: 150px;" id="somos-agricultura">
    <?php if(isset($seccion_16["titulo"])): ?>
        <div class="container">
            <div class="d-flex gap-lg-4 flex-wrap flex-lg-nowrap px-4">
                <div>
                    <img style="min-width: 100px;" class="img-fluid" src="<?php echo $base_url.$seccion_16["imagen"] ?>" alt="<?php echo $seccion_16["alt"] ?>">
                </div>
                <div class="mt-lg-5">
                    <h4 class="fw-bold" style="color: #77c324; font-size: 44px;"><?php echo $seccion_16["titulo"] ?></h4>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="container-fluid mt-5">
        <div class="row px-5">
            <?php if(isset($seccion_17["titulo"])): ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="as-card-article yellow bg-white h-100">
                        <div class="as-card-article__box-image">
                            <a href="<?php echo strip_tags($seccion_17["texto1"]) ?>" target="_blank">
                                <img src="<?php echo $base_url.$seccion_17["imagen"] ?>" class="as-card-article__box-image__image w-100" src="" alt="<?php echo $seccion_17["alt"] ?>">
                            </a>
                        </div>
                        <div class="as-card-article__box-content p-4">
                            <div class="as-card-article__heading">
                                <h5 class="as-card-article__heading__title fw-bold mb-0"><?php echo $seccion_17["titulo"] ?></h5>
                                <span class="as-card-article__heading__subtitle fw-bold d-inline-block mt-2"><?php echo $seccion_17["subtitulo"] ?></span>
                                <div class="btn-arrow btn-arrow-right btn-arrow-amarillo m-0">
                                    <a href="<?php echo strip_tags($seccion_17["texto1"]) ?>" target="_blank" class="text-decoration-none"><i class="icon i-arrow-large-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if(isset($seccion_18["titulo"])): ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="as-card-article blue bg-white h-100">
                        <div class="as-card-article__box-image">
                            <a href="<?php echo strip_tags($seccion_18["texto1"]) ?>" target="_blank">
                                <img src="<?php echo $base_url.$seccion_18["imagen"] ?>" class="as-card-article__box-image__image w-100" src="" alt="<?php echo $seccion_18["alt"] ?>">
                            </a>
                        </div>
                    <div class="as-card-article__box-content p-4">
                        <div class="as-card-article__heading">
                            <h5 class="as-card-article__heading__title fw-bold mb-0"><?php echo $seccion_18["titulo"] ?></h5>
                            <span class="as-card-article__heading__subtitle fw-bold d-inline-block mt-2"><?php echo $seccion_18["subtitulo"] ?></span>
                            <div class="btn-arrow btn-arrow-right btn-arrow-azul m-0">
                                <a href="<?php echo strip_tags($seccion_18["texto1"]) ?>" target="_blank" class="text-decoration-none"><i class="icon i-arrow-large-right"></i></a>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if(isset($seccion_19["titulo"])): ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="as-card-article green bg-white h-100">
                        <div class="as-card-article__box-image">
                            <a href="<?php echo strip_tags($seccion_19["texto1"]) ?>" target="_blank">
                                <img src="<?php echo $base_url.$seccion_19["imagen"] ?>" class="as-card-article__box-image__image w-100" src="" alt="<?php echo $seccion_19["alt"] ?>">
                            </a>
                        </div>
                        <div class="as-card-article__box-content p-4">
                            <div class="as-card-article__heading">
                                <h5 class="as-card-article__heading__title fw-bold mb-0"><?php echo $seccion_19["titulo"] ?></h5>
                                <span class="as-card-article__heading__subtitle fw-bold d-inline-block mt-2"><?php echo $seccion_19["subtitulo"] ?></span>
                                <div class="btn-arrow btn-arrow-right btn-arrow-verde m-0">
                                    <a href="<?php echo strip_tags($seccion_19["texto1"]) ?>" target="_blank" class="text-decoration-none"><i class="icon i-arrow-large-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="text-center my-5">
            <h6 class="fw-bold" style="font-size: 44px; color: #77c324;">¿Quiere implementar este <br> modelo en su cultivo?</h6>
            <a class="d-inline-block px-5 py-2 text-white fw-bold text-decoration-none mt-4 as-btn" href="contacto" target="_blank" style="background-color: #13cd34; font-size: 24px; border-radius: 50px;">Contáctenos</a>
        </div>
    </div>
</section>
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

<script>
    const itemsList = document.querySelectorAll('.as-car-pilares .item');

    if(itemsList){
        itemsList.forEach((item, index) => {
            const position = index + 1
            const list = item.querySelector('ul')
            list.style.paddingLeft = "0px"
            
            // Agregar iconos para items li en carrusel pilares
            list.querySelectorAll('li').forEach(li => {
                li.style.marginBottom = '12px';
                const liText = li.innerText
                const liContent = `
                <span class="as-card-article__icon-list mr-1 d-inline-block">
                    <img class="img-fluid" src="${
                        position == 1 ? "assets/img/somos-agricultura/item-amarillo.jpg" : 
                        position == 2 ? "assets/img/somos-agricultura/item-azul.jpg" :
                        position == 3 ? "assets/img/somos-agricultura/item-verde.jpg" : 
                        "assets/img/somos-agricultura/item-morado.jpg"
                    }" alt="">
                </span>
                <span>${liText}</span>`;

                li.innerHTML = `${liContent}`;
            });
        });
    }
</script>