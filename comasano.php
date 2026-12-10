<?php
$banners = $db->Execute("SELECT * FROM bannersHome WHERE seccion=12");
$rssql = $db->Execute("SELECT * FROM contenidos WHERE seccion=12");
$where = "";
if(isset($_POST["envio"]) && $_POST["envio"] > 0){
    if($_POST["palabra"]  != ""){$where .= " AND titulo like '%" . $_POST["palabra"] . "%'";}
    if($_POST["etiqueta"] != ""){$where .= " AND etiqueta like '" . $_POST["etiqueta"] . "'";}
}
$comasano = $db->Execute("SELECT * FROM comasano WHERE estado=1 " . $where);
$videos = $db->Execute("SELECT * FROM comasanovideos WHERE estado=1 ORDER BY orden ASC");
$archivos = $db->Execute("SELECT * FROM comasanodocumentos WHERE estado=1 ORDER BY orden ASC");
$etiquetas = $db->Execute("SELECT DISTINCT etiqueta FROM comasano");


?>
<style>
    .video-responsive {height: 0;overflow: hidden;padding-bottom: 56.25%;padding-top: 30px;position: relative;}
    .video-responsive iframe,
    .video-responsive object,
    .video-responsive embed {height: 100%;left: 0;position: absolute;top: 0;width: 100%;}
</style>
<script async src="https://www.googletagmanager.com/gtag/js?id=G-8JE9E6WFTB"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js',new Date());
    gtag('config','G-8JE9E6WFTB');
</script>

<section class="bloq-sup">
    <div class="b-height30"></div>
    <div class="box-titulo">
        <div class="container">
            <div class="b-width85 box-center">
                <div class="row ttGrand">
                    <div class="col-sm-8">
                        <div class="row">
                            <div class="col-4 text-center col-md-4 align-self-center rectborder">
                                <img src="assets/img/comasano/logo-comasano.png" class="img-fluid">
                            </div>
                            <div class="col-8 col-md-8 text-left">
                                <h2 class="color-comasano"><?php echo $rssql->fields["titulo"]; ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 align-self-center">
                        <p><?php echo $rssql->fields["subtitulo"]; ?></p>
                    </div>
                </div>
            </div><!-- 85% =======-->
        </div><!-- fin container =======-->
    </div>
    <div class="b-height30"></div>
    <img src="<?php echo $banners->fields["img"]; ?>" class="d-none d-md-block w-100">
    <img src="<?php echo $banners->fields["img"]; ?>" class="d-md-none w-100">
</section>


<!-- menu -->
<section class="menuInt menuInt-rosa">
    <div class="container-fluid p-0">
        <div class="row m-0">
            <div class="col-4 p-0">
                <a class="submenuint rosa item1" href="#recetas">Recetas</a>
            </div>
            <div class="col-4 p-0">
                <a class="submenuint rosa item2" href="#videos">Videos</a>
            </div>
            <div class="col-4 p-0">
                <a class="submenuint rosa item3" href="#documentos">Documentos</a>
            </div>
        </div>
    </div>
</section>


<!-- titulo -->
<section class="titulos">
    <a id="recetas"></a>
    <div class="b-height60"></div>
    <div class="container">
        <div class="b-width80 box-center">
            <div class="intitulo middle">
                <img src="assets/img/comasano/title-recetas.png" class="img-fluid">
                <div class="texto align-middle">
                    <h2 class="color-comasano">Recetas </h2>
                </div>
                <form id="formulario1" method="post" class="form-int mt-4" action="comasano#recetas">
                    <div class="row justify-content-center align-items-center">
                        <div class="col-sm-4">
                            <select name="etiqueta" id="etiqueta">
                                <option value="">Todos</option>
                                <?php while(!$etiquetas->EOF){ ?>
                                    <option value="<?php echo $etiquetas->fields["etiqueta"]; ?>" <?php if($etiquetas->fields["etiqueta"] == $_POST["etiqueta"]){echo "selected";} ?>><?php echo $etiquetas->fields["etiqueta"]; ?></option>
                                <?php $etiquetas->MoveNext();
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-8">
                            <div class="d-flex justify-content-center align-items-center filter-comesano flex-column flex-sm-row">
                                <input type="text" value="<?php if(isset($_POST["palabra"])){echo $_POST["palabra"];} ?>" name="palabra" id="palabra" placeholder="Palabra clave" />
                                <!--<a href="#" class="bg-comasano">Buscar<i class="icon i-arrow-large-right"></i></a>-->
                                <div class="btn-rectangulo btn-rectangulo-rosado m-0">
                                    <a href="javascript:{}" onclick="document.getElementById('formulario1').submit();">
                                        <span class=" text-white">Buscar</span>
                                        <i class="icon i-arrow-large-right text-white"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="envio" id="envio" value="1">
                </form>
            </div>
        </div>
    </div>
    <div class="b-height10"></div>
</section>


<!-- Recetas -->
<section>
    <div class="container">
        <div class="b-width80 box-center">
            <div class="slide-recetas">
                <?php while(!$comasano->EOF){ ?>
                    <div class="grandparent-receta">
                        <div class="row pt-4 parent-receta">
                            <?php if(!$comasano->EOF){ ?>
                                <div class="col-12 col-sm-6 pt-4 pt-sm-0 child-receta">
                                    <img src="<?php echo $comasano->fields["img"]; ?>" alt="<?php echo $comasano->fields["titulo"]; ?>" class="img-fluid" />
                                    <div class="bg-comasano">
                                        <div class="d-flex justify-content-between px-3 pt-2">
                                            <div class="d-flex">
                                                <div class="d-flex align-items-center">
                                                    <img width="20" height="auto" src="assets/img/comasano/tiempo-estimado.png" alt="">
                                                    <p class="m-0  ml-2 tamarillo font-dosis"><?php echo $comasano->fields["minutos"]; ?> mins</p>
                                                </div>
                                                <div class="d-flex align-items-center ml-4">
                                                    <img width="20" height="auto" src="assets/img/comasano/porciones.png" alt="">
                                                    <p class="m-0  ml-2 tamarillo font-dosis"><?php echo $comasano->fields["porciones"]; ?> porciones</p>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <a href="#">
                                                    <div class="btn-like">
                                                        <button role="button"><img src="assets/img/like-black.svg" alt="" /></button>
                                                    </div>
                                                </a>
                                                <a href="#" class="ml-2"><img width="17" height="auto" src="assets/img/comasano/share-button.png" alt="" /></a>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between px-3 align-items-center pt-3">
                                            <div class="title-receta"><h4 class="text-white"><?php echo $comasano->fields["titulo"]; ?></h4></div>
                                            <div class="btn-arrow btn-arrow-right btn-arrow-amarillo">
                                                <a href="interna-receta?id=<?php echo $comasano->fields["id"]; ?>"> <i class="icon i-arrow-large-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                            <?php $comasano->MoveNext();
                            if(!$comasano->EOF){ ?>
                                <div class="col-12 col-sm-6 pt-4 pt-sm-0 child-receta">
                                    <img src="<?php echo $comasano->fields["img"]; ?> " alt="" class="img-fluid">
                                    <div class="bg-comasano">
                                        <div class="d-flex justify-content-between px-3 pt-2">
                                            <div class="d-flex">
                                                <div class="d-flex align-items-center">
                                                    <img width="20" height="auto" src="assets/img/comasano/tiempo-estimado.png" alt="">
                                                    <p class="m-0  ml-2 tamarillo font-dosis"><?php echo $comasano->fields["minutos"]; ?> mins</p>
                                                </div>
                                                <div class="d-flex align-items-center ml-4">
                                                    <img width="20" height="auto" src="assets/img/comasano/porciones.png" alt="">
                                                    <p class="m-0  ml-2 tamarillo font-dosis"><?php echo $comasano->fields["porciones"]; ?> porciones</p>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <a href="#">
                                                    <div class="btn-like">
                                                        <button role="button"><img src="assets/img/like-black.svg" alt="" /></button>
                                                    </div>
                                                </a>
                                                <a href="#" class="ml-2">
                                                    <img width="17" height="auto" src="assets/img/comasano/share-button.png" alt="">
                                                </a>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between px-3 align-items-center pt-3">
                                            <div class="title-receta">
                                                <h4 class="text-white"><?php echo $comasano->fields["titulo"]; ?></h4>
                                            </div>
                                            <div class="btn-arrow btn-arrow-right btn-arrow-amarillo">
                                                <a href="interna-receta?id=<?php echo $comasano->fields["id"]; ?>"> <i class="icon i-arrow-large-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                        <div class="row pt-4 parent-receta">
                            <?php $comasano->MoveNext();
                            if(!$comasano->EOF){ ?>
                                <div class="col-12 col-sm-6 pt-4 pt-sm-0 child-receta">
                                    <img src="<?php echo $comasano->fields["img"]; ?> " alt="" class="img-fluid">
                                    <div class="bg-comasano">
                                        <div class="d-flex justify-content-between px-3 pt-2">
                                            <div class="d-flex">
                                                <div class="d-flex align-items-center">
                                                    <img width="20" height="auto" src="assets/img/comasano/tiempo-estimado.png" alt="">
                                                    <p class="m-0  ml-2 tamarillo font-dosis"><?php echo $comasano->fields["minutos"]; ?> mins</p>
                                                </div>
                                                <div class="d-flex align-items-center ml-4">
                                                    <img width="20" height="auto" src="assets/img/comasano/porciones.png" alt="">
                                                    <p class="m-0  ml-2 tamarillo font-dosis"><?php echo $comasano->fields["porciones"]; ?> porciones</p>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <a href="#">
                                                    <div class="btn-like">
                                                        <button role="button"><img src="assets/img/like-black.svg" alt="" /></button>
                                                    </div>
                                                </a>
                                                <a href="#" class="ml-2">
                                                    <img width="17" height="auto" src="assets/img/comasano/share-button.png" alt="">
                                                </a>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between px-3 align-items-center pt-3">
                                            <div class="title-receta">
                                                <h4 class="text-white"><?php echo $comasano->fields["titulo"]; ?></h4>
                                            </div>
                                            <div class="btn-arrow btn-arrow-right btn-arrow-amarillo">
                                                <a href="interna-receta?id=<?php echo $comasano->fields["id"]; ?>"> <i class="icon i-arrow-large-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                            <?php $comasano->MoveNext();
                            if(!$comasano->EOF){
                            ?>
                                <div class="col-12 col-sm-6 pt-4 pt-sm-0 child-receta">
                                    <img src="<?php echo $comasano->fields["img"]; ?> " alt="" class="img-fluid">
                                    <div class="bg-comasano">
                                        <div class="d-flex justify-content-between px-3 pt-2">
                                            <div class="d-flex">
                                                <div class="d-flex align-items-center">
                                                    <img width="20" height="auto" src="assets/img/comasano/tiempo-estimado.png" alt="">
                                                    <p class="m-0  ml-2 tamarillo font-dosis"><?php echo $comasano->fields["minutos"]; ?> mins</p>
                                                </div>
                                                <div class="d-flex align-items-center ml-4">
                                                    <img width="20" height="auto" src="assets/img/comasano/porciones.png" alt="">
                                                    <p class="m-0  ml-2 tamarillo font-dosis"><?php echo $comasano->fields["porciones"]; ?> porciones</p>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <a href="#">
                                                    <div class="btn-like">
                                                        <button role="button"><img src="assets/img/like-black.svg" alt="" /></button>
                                                    </div>
                                                </a>
                                                <a href="#" class="ml-2">
                                                    <img width="17" height="auto" src="assets/img/comasano/share-button.png" alt="">
                                                </a>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between px-3 align-items-center pt-3">
                                            <div class="title-receta">
                                                <h4 class="text-white"><?php echo $comasano->fields["titulo"]; ?></h4>
                                            </div>
                                            <div class="btn-arrow btn-arrow-right btn-arrow-amarillo">
                                                <a href="interna-receta?id=<?php echo $comasano->fields["id"]; ?>"> <i class="icon i-arrow-large-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                <?php $comasano->MoveNext();} ?>
            </div>
        </div>
    </div>
</section>



<!-- Videos -->
<section id="videos">
    <div class="container">
        <div class="b-width80 box-center">
            <div class="col-sm-12">
                <div class="b-height15"></div>
                <div class="intitulo middle">
                    <img src="assets/img/comasano/img-video.png" class="img-fluid">
                    <div class="texto align-middle">
                        <h2 class="color-comasano">Videos </h2>
                    </div>
                </div>
                <div class="subtInt">
                    <hr class="hr-comasano">
                </div>
                <div class="b-height15"></div>
            </div>
            <div class="slide-recetas">
                <?php $e = 0;
                while(!$videos->EOF){ ?>
                    <div class="grandparent-videos">
                        <div class="row pt-4 parent-videos">
                            <?php if(!$videos->EOF){
                                $arrvideo[$e] = $videos->fields["vinculo"]; ?>

                                <div class="col-12 col-sm-6 pt-4 pt-sm-0 child-videos">
                                    <div class="position-relative">
                                        <img src="<?php echo $videos->fields["img"]; ?>" alt="" class="img-fluid">
                                        <a href="#" data-slide="1" class="btn-play-video" data-toggle="modal" data-target="#exampleModalCenter<?php echo $e;  ?>"><img src="assets/img/comasano/play-video.png" alt=""></a>
                                    </div>
                                    <div class="bg-comasano">
                                        <div class="d-flex justify-content-between px-3 align-items-center pt-1">

                                            <div class="title-receta">
                                                <h4 class="text-white"><?php echo $videos->fields["titulo"]; ?></h4>
                                            </div>
                                            <div class="btn-arrow btn-arrow-right btn-arrow-amarillo">
                                                <a data-slide="1" data-toggle="modal" data-target="#exampleModalCenter<?php echo $e;  ?>"> <i class="icon i-arrow-large-right"></i></a>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                            <?php $videos->MoveNext();
                            $e++;
                            if(!$videos->EOF){
                                $arrvideo[$e] = $videos->fields["vinculo"]; ?>
                                <div class="col-12 col-sm-6 pt-4 pt-sm-0 child-videos">
                                    <div class="position-relative">
                                        <img src="<?php echo $videos->fields["img"]; ?>" alt="" class="img-fluid">
                                        <a data-slide="1" class="btn-play-video" data-toggle="modal" data-target="#exampleModalCenter<?php echo $e;  ?>"><img src="assets/img/comasano/play-video.png" alt=""></a>
                                    </div>
                                    <div class="bg-comasano">
                                        <div class="d-flex justify-content-between px-3 align-items-center pt-1">

                                            <div class="title-receta">
                                                <h4 class="text-white"><?php echo $videos->fields["titulo"]; ?></h4>
                                            </div>
                                            <div class="btn-arrow btn-arrow-right btn-arrow-amarillo">
                                                <a data-slide="1" data-toggle="modal" data-target="#exampleModalCenter<?php echo $e;  ?>"> <i class="icon i-arrow-large-right"></i></a>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>


                        <div class="row pt-4 parent-videos">

                            <?php $videos->MoveNext();
                            $e++;
                            if(!$videos->EOF){
                                $arrvideo[$e] = $videos->fields["vinculo"];
                            ?>
                                <div class="col-12 col-sm-6 pt-4 pt-sm-0 child-videos">
                                    <div class="position-relative">
                                        <img src="<?php echo $videos->fields["img"]; ?>" alt="" class="img-fluid">
                                        <a href="#" data-slide="1" class="btn-play-video" data-toggle="modal" data-target="#exampleModalCenter<?php echo $e;  ?>"><img src="assets/img/comasano/play-video.png" alt=""></a>
                                    </div>
                                    <div class="bg-comasano">
                                        <div class="d-flex justify-content-between px-3 align-items-center pt-1">

                                            <div class="title-receta">
                                                <h4 class="text-white"><?php echo $videos->fields["titulo"]; ?></h4>
                                            </div>
                                            <div class="btn-arrow btn-arrow-right btn-arrow-amarillo">
                                                <a data-slide="1" data-toggle="modal" data-target="#exampleModalCenter<?php echo $e;  ?>"> <i class="icon i-arrow-large-right"></i></a>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                            <?php $videos->MoveNext();
                            $e++;
                            if(!$videos->EOF){
                                $arrvideo[$e] = $videos->fields["vinculo"];
                            ?>
                                <div class="col-12 col-sm-6 pt-4 pt-sm-0 child-videos">
                                    <div class="position-relative">
                                        <img src="<?php echo $videos->fields["img"]; ?>" alt="" class="img-fluid">
                                        <a href="#" data-slide="1" class="btn-play-video" data-toggle="modal" data-target="#exampleModalCenter<?php echo $e;  ?>"><img src="assets/img/comasano/play-video.png" alt=""></a>
                                    </div>
                                    <div class="bg-comasano">
                                        <div class="d-flex justify-content-between px-3 align-items-center pt-1">

                                            <div class="title-receta">
                                                <h4 class="text-white"><?php echo $videos->fields["titulo"]; ?></h4>
                                            </div>
                                            <div class="btn-arrow btn-arrow-right btn-arrow-amarillo">
                                                <a data-slide="1" data-toggle="modal" data-target="#exampleModalCenter<?php echo $e;  ?>"> <i class="icon i-arrow-large-right"></i></a>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>

                    </div>
                <?php $e++;
                    $videos->MoveNext();
                } ?>
            </div>
        </div>
    </div>
</section>


<!-- formatos -->
<section id="documentos">
    <div class="b-height60"></div>
    <div class="container">
        <div class="b-width80 box-center">
            <div class="col-sm-12">
                <div class="b-height15"></div>
                <div class="subtInt">
                    <h2 class="">Documentos</h2>
                    <span class="lineInt bg-comasano"></span>
                </div>
            </div>
            <!-- colapsables -->
            <div class="mt-5">

                <?php $r = 0;
                while(!$archivos->EOF){ ?>
                    <div class="c-coll collTnt collTnt-naranja <?php if($r == 0){ ?>bordertop <?php } ?>">
                        <div class="row align-items-center sinespa">
                            <div class="col-2 col-sm-1 align-self-center sinespa text-center">
                                <img src="assets/img/comasano/hoja-rosada.png" class="img-fluid">
                            </div>
                            <div class="col-5 col-sm-8 align-self-center sinespa">
                                <p class="font-size-25"><strong><?php echo $archivos->fields["titulo"]; ?></strong></p>
                            </div>
                            <div class="col-5 col-sm-3 justify-content-end sinespa d-flex">
                                <div class="btn-circulo btn-circulo-rosado">
                                    <a target="_blank" href="<?php if($archivos->fields["vinculo"] != ""){
                                                                    echo $archivos->fields["vinculo"];
                                                                }else{
                                                                    echo $archivos->fields["archivo"];
                                                                } ?>">
                                        <i class="icon i-arrow-short-down"></i>
                                    </a>
                                </div>
                                <div class="btn-circulo btn-circulo-masmenos btn-circulo-rosado">
                                    <button role="button" class="btn-coll" data-targetcoll="botonplus<?php echo $archivos->fields["id"]; ?>"></button>
                                </div>
                            </div>
                        </div>
                        <div id="botonplus<?php echo $archivos->fields["id"]; ?>" class="contenido mostrarInt" style="visibility: visible;">
                            <div class="b-height15"></div>
                            <div class="row">
                                <div class="col-12 col-sm-6 text-center">
                                    <img src="<?php echo $archivos->fields["img"]; ?>" alt="" class="img-fluid">
                                </div>
                                <div class="col-12 col-sm-6 vertical-middle d-flex align-items-center">
                                    <p class="line-height-30">
                                        <?php echo $archivos->fields["texto"]; ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php $r++;
                    $archivos->MoveNext();
                } ?>


            </div>
        </div><!-- 80% =======-->
    </div><!-- fin container =======-->
    <div class="b-height60"></div>
</section>
<div class="b-height30"></div>


<!-- footer -->
<section>
    <div class="container-fluid sinespa">
        <div class="b-height15"></div>
        <div class="imgfoot">
            <div class="container">
                <div class="anc85">
                    <div class="box-texto-foot">
                        <div class="texto-t">
                            <span>Trabajamos<br>para fortalecer</span>
                            <p>el sector <br>hortifrutícola</p>
                        </div>
                        <a href="#" class="boton2"> <img src="assets/img/Grupo 4616.png"></a>
                    </div>
                </div>
            </div>
            <img src="assets/img/quieneSomos/backfoot-qs.png" class="back-imgboot">
        </div>
    </div>
</section>
<div class="clearfix"></div>


<?php for ($e1 = 0; $e1 < count($arrvideo); $e1++){ ?>
    <div class="modal fade" id="exampleModalCenter<?php echo $e1;  ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-88 mh-60" role="document">
            <div class="modal-content">
                <div class="modal-body p-0 position-relative">
                    <button type="button" class="close position-absolute btn-close-modal-videos" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <div class="video-responsive">
                        <iframe width="560" height="315" src="<?php echo $arrvideo[$e1]; ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php } ?>