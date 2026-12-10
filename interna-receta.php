<?php
$recetas = $db->Execute("SELECT * FROM comasano WHERE id=" . $_GET["id"]);
$recetasmas = $db->Execute("SELECT top 2 * FROM comasano WHERE id!=" . $_GET["id"]);

$host = $_SERVER["HTTP_HOST"];
$url = $_SERVER["REQUEST_URI"];


?>
<div class="bg-gray">
</div>
<section>
    <div class="container">
        <div class="b-width80 box-center">
            <div class="d-flex align-items-center mt-5">
                <div class="btn-arrow btn-arrow-left btn-arrow-rosado">
                    <a href="comasano">
                        <i class="icon i-arrow-large-left"></i>
                    </a>
                </div>
                <p class="regresar-receta">Regresar recetas</p>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="subtInt">
                        <h2 class="text-black "><?php echo $recetas->fields["titulo"]; ?></h2>
                        <span class="lineInt bg-comasano"></span>
                    </div>
                    <div class="d-flex align-items-center my-4">
                        <div class="d-flex align-items-center">
                            <img width="20" heigth="auto" src="assets/img/comasano/tiempo-estimado-pink2.png" alt="">
                            <p class="m-0 ml-2 color-int-comasano">
                                <?php echo $recetas->fields["minutos"]; ?> mins
                            </p>
                        </div>
                        <div class="d-flex align-items-center ml-4">
                            <img width="20" heigth="auto" src="assets/img/comasano/porciones-pink.png" alt="">
                            <p class="m-0 ml-2 color-int-comasano">
                                <?php echo $recetas->fields["porciones"]; ?> porciones
                            </p>
                        </div>
                    </div>
                    <div class="main-image-int-receta pr-0 pr-sm-3">
                        <img src="<?php echo $recetas->fields["img"]; ?>" alt="<?php echo $recetas->fields["titulo"]; ?>" class="img-fluid">
                        <div class="caption-img-int-receta text-right pt-2">
                            <span class="color-int-comasano">Foto cortesía <?php echo $recetas->fields["credito"]; ?></span>
                            <hr class="mt-1">
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-end pr-0 pr-sm-3 flex-wrap">
                        <div class="etiqueta mr-0 mr-sm-3 mb-2 mb-sm-0">
                            <span> <?php echo $recetas->fields["etiqueta"]; ?></span>
                        </div>
                        <div class="social-network-receta d-flex">
                            <div class="btn-circulo btn-circulo-negro">
                                <a onclick="javascript:window.open(this.href, '', 'menubar=no,toolbar=no,resizable=yes,scrollbars=yes,height=300,width=600');return false;" target="_blank" title="Share on Facebook" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"]); ?>&t=<?php echo $recetas->fields["titulo"]; ?>">
                                    <i class="icon i-facebook"></i>
                                </a>
                            </div>
                            <div class="btn-circulo btn-circulo-negro">
                                <a href="#">
                                    <i class="icon i-instagram"></i>
                                </a>
                            </div>
                            <div class="btn-circulo btn-circulo-negro">
                                <a href="https://twitter.com/share?url=<?php echo urlencode($_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"]); ?>&via=TWITTER_HANDLE&text=<?php echo $recetas->fields["titulo"]; ?>" onclick="javascript:window.open(this.href, '', 'menubar=no,toolbar=no,resizable=yes,scrollbars=yes,height=300,width=600');return false;" target="_blank" title="Share on Twitter">
                                    <i class="icon i-twitter"></i>
                                </a>
                            </div>
                            <div class="btn-circulo d-flex share-button-receta">
                                <a href="#">
                                    <img src="assets/img/comasano/share-button-receta.png" alt="">
                                </a>
                                <span>68</span>
                            </div>
                        </div>
                    </div>
                    <div class="ingredientes-preparacion mt-5">
                        <h4>Ingredientes</h4>
                        <ul class="list-ingredientes">
                            <?php echo $recetas->fields["ingredientes"]; ?>
                        </ul>
                        <h4 class="mt-5">Preparación </h4>
                        <ol class="list-preparacion">
                            <?php echo $recetas->fields["texto"]; ?>
                        </ol>
                    </div>
                    <div class="containt-etiquetas my-5">
                        <div class="row">

                            <?php while (!$recetasmas->EOF) { ?>
                                <div class="col-12 col-sm-6 pt-3">
                                    <div class="bg-comasano text-white p-4 position-relative">
                                        <span><?php echo $recetasmas->fields["etiqueta"]; ?></span>
                                        <p><?php echo $recetasmas->fields["titulo"]; ?></p>
                                        <div class="btn-arrow btn-arrow-right btn-arrow-blanco position-absolute position-etiqueta">
                                            <a href="interna-receta?id=<?php echo $recetasmas->fields["id"]; ?>">
                                                <i class="icon i-arrow-large-right"></i>
                                            </a>
                                        </div>
                                    </div>

                                </div>
                            <?php $recetasmas->MoveNext();
                            } ?>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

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