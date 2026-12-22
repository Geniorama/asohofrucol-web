<?php
$idnoticia = (int) $_GET["id"]; // entero: evita inyección SQL por el parámetro id
$noticias = $db->Execute("SELECT * FROM noticias WHERE id=" . $idnoticia);
$noticiasmas = $db->Execute("SELECT top 2* FROM noticias WHERE id!=" . $idnoticia);
include_once("inc/as-encabezado.php");
$asEnc = as_encabezado_color($noticias->fields["color_encabezado"] ?? ''); // AD03: color propio de la publicación
$host = $_SERVER["HTTP_HOST"];
$url = $_SERVER["REQUEST_URI"];
?>
<meta name="description" content="Cada peso recaudado se invierte en incentivar la producción de frutas y hortalizas.">
    <meta name="keywords" content="Recaudo,Paga por PSE,Cuentas Bancarias,Leyes y Decretos de Recaudo,Pasos para paz y salvo">
<section>

    <div class="b-height30"></div>

    <div class="b-width60 box-center noticia-area">
        <div class="contenedorTop<?php echo $asEnc["clase"]; ?>">
            <div class="contenedorAmarillo"<?php echo $asEnc["estilo"]; ?>></div>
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
<?php // G07 (QA Diego): botones de compartir funcionales e independientes de Font Awesome; sin icono duplicado ni etiqueta vacía
$asCompUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$asCompTit = trim(strip_tags(html_entity_decode((string)$noticias->fields["titulo"], ENT_QUOTES, 'UTF-8')));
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
<?php if (trim(strip_tags((string)$noticias->fields["etiqueta"])) !== '') { ?>
          <div class="etiquetasN">
            <span><?php echo $noticias->fields["etiqueta"]; ?></span>
          </div>
<?php } ?>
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