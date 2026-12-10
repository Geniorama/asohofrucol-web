<?php
$boletines = $db->Execute("SELECT * FROM boletines WHERE id=" . $_GET["id"]);
?>

<section>
    <div class="b-width60 box-center noticia-area">
        <div class="contenedorTop">
            <div class="contenedorB">
                <div class="regresar">
                    <div class="btn-arrow btn-arrow-left btn-arrow-blanco izquierda">
                        <a href="biblioteca#boletines"><i class="icon i-arrow-large-left"></i></a>
                    </div>
                    <div class="texto"><span>Regresar a Boletines</span></div>
                </div>
                <div class="textoNoticia">
                    <?php echo $boletines->fields["texto"]; ?>
                </div>
            </div>
        </div>
    </div>
</section>
