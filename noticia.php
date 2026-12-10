<?php
$noticias = $db->Execute("SELECT * FROM noticias WHERE id=" . $_GET["id"]);
$noticiasmas = $db->Execute("SELECT top 2* FROM noticias WHERE id!=" . $_GET["id"]);
$host = $_SERVER["HTTP_HOST"];
$url = $_SERVER["REQUEST_URI"];
?>
<meta name="description" content="Cada peso recaudado se invierte en incentivar la producción de frutas y hortalizas.">
    <meta name="keywords" content="Recaudo,Paga por PSE,Cuentas Bancarias,Leyes y Decretos de Recaudo,Pasos para paz y salvo">
<section>

    <div class="b-height30"></div>

    <div class="b-width60 box-center noticia-area">
        <div class="contenedorTop">
            <div class="contenedorAmarillo"></div>
            <div class="contenedorB">
                <div class="regresar">
                    <!-- boton flecha regresar amarillo -->
                    <div class="btn-arrow btn-arrow-left btn-arrow-blanco izquierda">
                        <a href="noticiasyeventos#noticias">
                            <i class="icon i-arrow-large-left"></i>
                        </a>
                    </div>
                    <div class="texto">
                        <span>Regresar a Noticias</span>
                    </div>
                </div>
                <div class="titulo c-subtitle-white">
                    <?php echo $noticias->fields["titulo"]; ?>
                </div>
                <div class="imagen text-center">
                    <img src="  <?php echo $noticias->fields["img"]; ?>" class="img-fluid w-md-75 w-100">
                    <div class="pieFoto">
                        <?php if ($noticias->fields["credito"] != "") { ?> <?php echo $noticias->fields["credito"];
                                                                        } ?>
                    </div>
                </div>
                <div class="redesNoticia ">
                    <div class="share">
                        <!-- boton twitter -->
                        <div class="red btn-circulo btn-circulo-negro">
                            <a href="#">
                                <i class="fa fa-share-alt" aria-hidden="true"></i>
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
                            <a onclick="javascript:window.open(this.href, '', 'menubar=no,toolbar=no,resizable=yes,scrollbars=yes,height=300,width=600');return false;" target="_blank" title="Share on Facebook" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"]); ?>&t= <?php echo $noticias->fields["titulo"]; ?>">
                                <i class="icon i-facebook"></i>
                            </a>
                        </div>
                    </div>

                    <div class="etiquetasN">
                        <span> <?php echo $noticias->fields["etiqueta"]; ?></span>
                    </div>

                </div>
                <div class="textoNoticia">
                    <?php echo $noticias->fields["texto"]; ?>
                </div>
                <div class="masNoticias">
                    <div class="b-height30"></div>
                    <div class="row">

                        <?php while (!$noticiasmas->EOF) {  ?>
                            <div class="col-md-6 wea">

                                <div class="mostaza">
                                    <div class="etiquetita"><strong><?php echo $noticiasmas->fields["etiqueta"]; ?></strong></div>
                                    <div class="texto">
                                        <?php echo $noticiasmas->fields["subtitulo"]; ?>
                                    </div>
                                    <div class="btn-arrow btn-arrow-right btn-arrow-blanco">
                                        <a href="noticia?id= <?php echo $noticiasmas->fields["id"]; ?>">
                                            <i class="icon i-arrow-large-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php $noticiasmas->MoveNext();
                        } ?>

                    </div>
                </div>
            </div>
        </div>
    </div>

</section>