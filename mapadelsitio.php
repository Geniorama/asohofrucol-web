<?php
// Mapa del sitio: se genera desde el menú administrable (Admin > Menú del sitio)
// de la entidad activa. Si el menú cambia, esta página se actualiza sola.
$asMapaItems = isset($asNavMenus[$asNavEntidad]) ? $asNavMenus[$asNavEntidad] : array();
?>
<!-- map of the site -->
<section class="bloq-sup" >
  <div class="b-height30"></div>
  <div class="container">
    <div class="b-width85 box-center">
      <div class="row ttGrand">
        <div class="col-sm-8">
          <div class="row">
            <div class="col-4 col-md-4 align-self-center rectborder" >
              <img src="assets/img/mapa/logo.png" class="img-fluid" alt="">
            </div>
            <div class="col-8 col-md-8 align-self-center">
              <h2 class="col3naranja">Mapa del sitio</h2>
            </div>
          </div>
        </div>
        <div class="col-sm-4 align-self-center">
          <p>Aquí encontrará un panorama general de todo el contenido que podrá encontrar en nuestro sitio web.</p>
        </div>
      </div>
    </div>
  </div>
  <div class="b-height30"></div>
</section>

<section>
  <div class="container">
    <div class="b-width85 box-center">
      <?php foreach ($asMapaItems as $asMapaItem) {
        $hijos = isset($asMapaItem['hijos']) ? $asMapaItem['hijos'] : array();
        $href = as_nav_href($asMapaItem['url']);
      ?>
      <div class="as-mapa-sitio__grupo">
        <h2 class="color-who">
          <?php if ($asMapaItem['url'] !== '' && $href !== '#') { ?>
            <a class="color-who" href="<?php echo htmlspecialchars($href, ENT_QUOTES, 'UTF-8'); ?>"><?php echo as_nav_txt($asMapaItem['titulo']); ?></a>
          <?php } else { echo as_nav_txt($asMapaItem['titulo']); } ?>
        </h2>
        <?php if ($hijos) { ?>
        <div class="row">
          <?php foreach ($hijos as $asMapaHijo) {
            $hh = as_nav_href($asMapaHijo['url']);
            $blank = !empty($asMapaHijo['nueva_ventana']) ? ' target="_blank" rel="noopener"' : '';
          ?>
          <div class="col-12 col-md-4 bullet-point">
            <a class="color-n" href="<?php echo htmlspecialchars($hh, ENT_QUOTES, 'UTF-8'); ?>"<?php echo $blank; ?>>
              <img src="assets/img/mapa/bullet-who.png" class="float-left pe-3" alt="" />
              <h5 class="ps-4"><?php echo as_nav_txt($asMapaHijo['titulo']); ?></h5>
            </a>
          </div>
          <?php } ?>
        </div>
        <?php } ?>
      </div>
      <div class="b-height20"></div>
      <hr>
      <div class="b-height20"></div>
      <?php } ?>
    </div>
  </div>
  <div class="b-height40"></div>
</section>
