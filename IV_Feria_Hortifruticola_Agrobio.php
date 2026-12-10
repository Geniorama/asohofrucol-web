<?php
$eventos = $db->Execute("SELECT * FROM eventos WHERE id='60'"); /*para actualizar solo cambie el ID por el del evento creado */
$banners = $db->Execute("SELECT * FROM bannersHome WHERE seccion=8");
$rssql = $db->Execute("SELECT * FROM contenidos WHERE seccion=8");
?>

<style>
  /*CONFIGURACIÓN GENERAL*/

  :root {
    --color-evento: #fffdf6;
    /*Cambiar color barra*/
    --color-titulo: #1b9a69;
    /*Cambiar color del título*/
    --color-redes: #1b9a69;
    /* color iconos redes */
    --color-redes-hover: #fff;
    /* color icono hover */
  }

  body {
    overflow-x: hidden;
  }

  /*configura contenedores, ancho Banda de color*/

  .contenedorTop {
    position: relative;
    overflow: hidden;
  }

  .contenedorAzul {
    position: absolute;
    top: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 100vw;
    height: clamp(140px, 25vw, 280px);
    background: linear-gradient(135deg,
        var(--color-evento),
        #01491b); /*degradado del color*/
    z-index: 0;
  }

  .contenedorB {
    position: relative;
    z-index: 1;
  }

  /*Contenedor central (imagen y formulario)*/

  .contenido-evento {
    max-width: 900px;
    margin: 0 auto;
    padding: 0 18px;
    box-sizing: border-box;
  }

  /*Cofiguración imagen*/

  .imagen {
    margin-top: -90px;
  }

  .imagen img {
    width: 100%;
    display: block;
    border-radius: 0;
    box-shadow: none;
  }

  /*Alineación titulo*/
  .colevent {
    text-align: center;
    font-weight: 700;
    font-size: clamp(22px, 3vw, 34px);
    margin: 20px 0 10px;
    color: var(--color-titulo);
  }

  /*Configuración Redes*/
  .redesNoticia {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 12px;
    margin: 10px 0 20px;
    /* menos espacio vertical */
    flex-wrap: wrap;
  }

  /*BOTON CIRCULAR*/
  .redesNoticia a {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    border: 2px solid var(--color-redes);
    background: transparent;
    transition: all .25s ease;
    position: relative;
    overflow: hidden;
  }

  /*ICONOS*/
  .redesNoticia img {
    width: 32px;
    /* más proporción visual */
    height: 32px;
    object-fit: contain;
    transition: opacity .25s ease;
    filter: none !important;
    /* ← evita que se vuelvan blancos */
  }

  /* imagen hover superpuesta */
  .redesNoticia img.hover {
    position: absolute;
    opacity: 0;
  }

  /*Acción del hover*/
  .redesNoticia a:hover {
    background: var(--color-redes);
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(0, 0, 0, .15);
  }

  .redesNoticia a:hover img.normal {
    opacity: 0;
  }

  .redesNoticia a:hover img.hover {
    opacity: 1;
  }

  /*Solucionar Iconos en Blanco*/
  .redesNoticia .btn-circulo img,
  .redesNoticia .btn-circulo-negro img {
    filter: none !important;
    -webkit-filter: none !important;
    opacity: 1 !important;
  }


  /*Formato card formulario*/
  .form-card {
    background: #fff;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
  }

  .form-wrapper iframe {
    width: 100%;
    height: 80vh;
    min-height: 720px;
    border: none;
    border-radius: 10px;
  }

  /*Resposive*/

  @media (max-width:768px) {
    .imagen {
      margin-top: -50px;
    }

    .form-wrapper iframe {
      height: 90vh;
    }

    .redesNoticia {
      justify-content: center;
    }
  }
</style>

<!--imagen, titulo, redes-->

<section>

  <div class="contenedorTop">
    <div class="contenedorAzul"></div>

    <div class="contenedorB">

      <div class="contenido-evento">

        <div class="regresar">
          <div class="btn-arrow btn-arrow-left btn-arrow-blanco izquierda">
            <a href="noticiasyeventos#eventos">
              <i class="icon i-arrow-large-left"></i>
            </a>
          </div>
          <div class="texto">
            <span>Regresar a Eventos</span>
          </div>
        </div>

        <div class="b-height30"></div>

        <!-- imagen -->
        <div class="imagen">
          <img src="<?php echo $eventos->fields["img"]; ?>">
        </div>

        <!-- titulo -->
        <h2 class="colevent"><?php echo $eventos->fields["titulo"]; ?></h2>

        <!-- redes -->
        <div class="redesNoticia">

          <div class="btn-circulo btn-circulo-negro">
            <a href="https://www.facebook.com/Asohofrucol?locale=es_LA" target="_blank" class="hovfac">
              <img src="assets/img/redes1.png" class="icon normal">
              <img src="assets/img/redes1-n.png" class="icon hover">
            </a>
          </div>

          <div class="btn-circulo btn-circulo-negro">
            <a href="https://www.instagram.com/asohofrucol/" target="_blank" class="hovinst">
              <img src="assets/img/redes2.png" class="icon normal">
              <img src="assets/img/redes2-n.png" class="icon hover">
            </a>
          </div>

          <div class="btn-circulo btn-circulo-negro">
            <a href="https://x.com/Asohofrucol" target="_blank" class="hovtwt">
              <img src="assets/img/redes3.png" class="icon normal">
              <img src="assets/img/redes3-n.png" class="icon hover">
            </a>
          </div>

          <div class="btn-circulo btn-circulo-negro">
            <a href="https://youtube.com/@asohofrucolfnfh?si=71hvaPnqytuvHf7t" target="_blank" class="hovyou">
              <img src="assets/img/redes4.png" class="icon normal">
              <img src="assets/img/redes4-n.png" class="icon hover">
            </a>
          </div>

          <div class="btn-circulo btn-circulo-negro">
            <a href="https://www.tiktok.com/@asohofrucol?is_from_webapp=1&sender_device=pc" target="_blank" class="hovttok">
              <img src="assets/img/redes5.png" class="icon normal">
              <img src="assets/img/redes5-n.png" class="icon hover">
            </a>
          </div>

          <div class="btn-circulo btn-circulo-negro">
            <a href="https://whatsapp.com/channel/0029Vb2Y3Zq90x2wfYC7YQ1L" target="_blank" class="hovwapp">
              <img src="assets/img/redes6.png" class="icon normal">
              <img src="assets/img/redes6-n.png" class="icon hover">
            </a>
          </div>

        </div>

      </div>
    </div>
  </div>

</section>

<!--Formulario-->

<section>

  <div class="contenido-evento">

    <div class="form-card">

      <div class="form-wrapper">
        <iframe
          src="https://forms.cloud.microsoft/Pages/ResponsePage.aspx?id=zfn1k32xd0eRJ_Yfpqy-Wr4mVshWXbJJrDEJcvaxYAxUM0xSRE1LVkZVUDU0Q0dLNzJYRU5PUE9VUC4u"
          title="Formulario de Microsoft Forms"
          loading="lazy"
          allowfullscreen
          referrerpolicy="no-referrer">
        </iframe>
      </div>
      <p style="text-align:center;margin-top:15px;">
        Si no puede ingresar al formulario,
        <a href="https://forms.cloud.microsoft/Pages/ResponsePage.aspx?id=zfn1k32xd0eRJ_Yfpqy-Wr4mVshWXbJJrDEJcvaxYAxUM0xSRE1LVkZVUDU0Q0dLNzJYRU5PUE9VUC4u" target="_blank">
          registrese aquí
        </a>.
      </p>

    </div>
  </div>
</section>

<div class="b-height30"></div>

<!--Footer-->
<section>
  <div class="container-fluid sinespa">
    <div class="b-height15"></div>

    <div class="imgfoot">
      <div class="container">
        <div class="anc85">

          <div class="box-texto-foot">
            <div class="texto-t">
              <span><?php $rssql->MoveNext();
                    echo $rssql->fields["titulo"]; ?></span>
              <p><?php echo $rssql->fields["subtitulo"]; ?></p>
            </div>
          </div>

        </div>
      </div>

      <img src="<?php $banners->MoveNext();
                echo $banners->fields["img"]; ?>" class="back-imgboot">

    </div>
  </div>
</section>