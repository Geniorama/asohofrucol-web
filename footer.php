<?php
// ============================================================================
// A·AS-7 · Footer administrable ASOHOFRUCOL / FNFH (G09, G10)
// Datos: inc/as-footer.php (Admin > Footer del sitio). Estilos: assets/css/footer.css
// Color institucional y logos según la entidad activa (inc/as-navegacion.php).
// ============================================================================
include_once(__DIR__ . "/inc/as-footer.php");
$asFi = $asFtr['items'];
$asFd = $asFtr['datos'];
$asFtrEnt = isset($asNavEntidad) ? $asNavEntidad : 'asohofrucol';
$asFtrOtra = ($asFtrEnt === 'fnfh') ? 'asohofrucol' : 'fnfh';
$asFtrDatosEnt = $asNavDatosEntidades[$asFtrEnt];
$asFtrColor = ($asFtrEnt === 'fnfh') ? '#008A00' : '#006C00';
$asT = function ($k) use ($asFd) { return htmlspecialchars(trim((string)$asFd[$k]), ENT_QUOTES, 'UTF-8'); };
$asTieneTxt = function ($k) use ($asFd) { return trim((string)$asFd[$k]) !== ''; };
?>
<span class="ir-arriba"><img src="assets/img/Grupo-3689.png" alt="Volver arriba"></span>
<div class="as-ftr as-ftr--<?php echo $asFtrEnt; ?>" id="as-ftr" role="contentinfo" style="--as-entidad:var(--as-color-entidad-<?php echo $asFtrEnt; ?>, <?php echo $asFtrColor; ?>);">
	<div class="as-ftr__franja" aria-hidden="true"></div>
	<div class="as-ftr__verde">
		<div class="as-ftr__in">
			<div class="as-ftr__logos">
				<div class="as-ftr__logos-inst">
					<?php
					echo as_hdr_logo($asFtrEnt, $asFtrDatosEnt['logo1'], $asFtrDatosEnt['logo1_alt'], $asFtrDatosEnt['logo1_url']);
					echo as_hdr_logo($asFtrOtra, $asFtrDatosEnt['logo2'], $asFtrDatosEnt['logo2_alt'], $asFtrDatosEnt['logo2_url']);
					?>
				</div>
				<?php if (!empty($asFi['logos'])) { ?>
				<ul class="as-ftr__logos-camp">
					<?php foreach ($asFi['logos'] as $asIt) { if ($asIt['imagen'] === '') continue; ?>
					<li><?php if ($asIt['url'] !== '') { ?><a<?php echo as_ftr_attrs($asIt); ?>><?php } ?><img src="<?php echo htmlspecialchars($asIt['imagen'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo as_nav_txt($asIt['titulo']); ?><?php echo !empty($asIt['nueva_ventana']) ? ' (abre en una pestaña nueva)' : ''; ?>"<?php echo $asIt['icono'] === 'blanco' ? ' class="is-blanco"' : ''; ?> loading="lazy"><?php if ($asIt['url'] !== '') { ?></a><?php } ?></li>
					<?php } ?>
				</ul>
				<?php } ?>
			</div>

			<div class="as-ftr__cols">
				<?php foreach (array('info' => 'titulo_info', 'transparencia' => 'titulo_transparencia') as $asSec => $asTit) { if (empty($asFi[$asSec])) continue; ?>
				<div class="as-ftr__col as-ftr__col--<?php echo $asSec; ?>">
					<?php if ($asTieneTxt($asTit)) { ?><h2 class="as-ftr__titulo"><?php echo $asT($asTit); ?></h2><?php } ?>
					<ul class="as-ftr__lista">
						<?php foreach ($asFi[$asSec] as $asIt) { ?>
						<li><a<?php echo as_ftr_attrs($asIt); ?>><?php echo as_nav_txt($asIt['titulo']); ?><?php echo as_ftr_nueva($asIt); ?></a></li>
						<?php } ?>
					</ul>
				</div>
				<?php } ?>

				<?php $asHayContacto = false; foreach (array('correo', 'telefono', 'horario', 'direccion', 'notificaciones_correo') as $asK) { if ($asTieneTxt($asK)) $asHayContacto = true; } ?>
				<?php if ($asHayContacto) { ?>
				<div class="as-ftr__col as-ftr__col--contacto">
					<?php if ($asTieneTxt('titulo_contacto')) { ?><h2 class="as-ftr__titulo"><?php echo $asT('titulo_contacto'); ?></h2><?php } ?>
					<address class="as-ftr__contacto">
						<?php if ($asTieneTxt('correo')) { ?><span><a href="mailto:<?php echo $asT('correo'); ?>"><?php echo $asT('correo'); ?></a></span><?php } ?>
						<?php if ($asTieneTxt('telefono')) { ?><span><?php echo $asT('telefono'); ?></span><?php } ?>
						<?php if ($asTieneTxt('horario')) { ?><span><?php if ($asTieneTxt('horario_titulo')) echo $asT('horario_titulo') . '<br>'; ?><?php echo nl2br($asT('horario'), false); ?></span><?php } ?>
						<?php if ($asTieneTxt('direccion')) { ?><span><?php echo nl2br($asT('direccion'), false); ?></span><?php } ?>
						<?php if ($asTieneTxt('notificaciones_correo')) { ?><span class="as-ftr__notif"><?php if ($asTieneTxt('notificaciones_titulo')) echo $asT('notificaciones_titulo') . '<br>'; ?><a href="mailto:<?php echo $asT('notificaciones_correo'); ?>"><?php echo $asT('notificaciones_correo'); ?></a></span><?php } ?>
					</address>
				</div>
				<?php } ?>

				<?php if (!empty($asFi['redes'])) { ?>
				<div class="as-ftr__col as-ftr__col--redes">
					<?php if ($asTieneTxt('titulo_redes')) { ?><h2 class="as-ftr__titulo"><?php echo $asT('titulo_redes'); ?></h2><?php } ?>
					<ul class="as-ftr__lista as-ftr__redes">
						<?php foreach ($asFi['redes'] as $asIt) { ?>
						<li><a<?php echo as_ftr_attrs($asIt); ?>><?php if ($asIt['imagen'] !== '') { ?><img class="as-ftr__ico" src="<?php echo htmlspecialchars($asIt['imagen'], ENT_QUOTES, 'UTF-8'); ?>" alt=""><?php } else { echo as_ftr_icono_red($asIt['icono']); } ?><span><?php echo as_nav_txt($asIt['titulo']); ?><?php if ($asIt['icono'] !== '' && $asIt['icono'] !== 'enlace') { ?><span class="as-sr"> (<?php echo $asIt['icono'] === 'x' ? 'X' : ucfirst($asIt['icono']); ?>)</span><?php } ?><?php echo as_ftr_nueva($asIt); ?></span></a></li>
						<?php } ?>
					</ul>
				</div>
				<?php } ?>
			</div>

			<?php if (!empty($asFi['plataformas'])) { ?>
			<div class="as-ftr__plataformas">
				<?php if ($asTieneTxt('titulo_plataformas')) { ?><h2 class="as-ftr__titulo as-ftr__titulo--linea"><?php echo $asT('titulo_plataformas'); ?></h2><?php } ?>
				<ul class="as-ftr__plat-lista">
					<?php foreach ($asFi['plataformas'] as $asIt) { ?>
					<li><a<?php echo as_ftr_attrs($asIt); ?>><?php echo as_nav_txt($asIt['titulo']); ?><?php echo as_ftr_nueva($asIt); ?></a></li>
					<?php } ?>
				</ul>
			</div>
			<?php } ?>
		</div>
	</div>

	<div class="as-ftr__legal">
		<div class="as-ftr__in">
			<?php if (!empty($asFi['legal'])) { ?>
			<ul class="as-ftr__legal-lista">
				<?php foreach ($asFi['legal'] as $asIt) { if ($asIt['url'] === '') continue; ?>
				<li><a<?php echo as_ftr_attrs($asIt); ?>><?php echo as_nav_txt($asIt['titulo']); ?><?php echo as_ftr_nueva($asIt); ?></a></li>
				<?php } ?>
			</ul>
			<?php } ?>
			<div class="as-ftr__creditos">
				<?php if ($asTieneTxt('copyright')) { ?><p><?php echo $asT('copyright'); ?></p><?php } ?>
				<?php if ($asTieneTxt('creditos_texto')) { ?><p><?php if ($asTieneTxt('creditos_url')) { ?><a href="<?php echo $asT('creditos_url'); ?>" target="_blank" rel="noopener"><?php echo $asT('creditos_texto'); ?><span class="as-sr"> (abre en una pestaña nueva)</span></a><?php } else { echo $asT('creditos_texto'); } ?></p><?php } ?>
			</div>
		</div>
	</div>
</div>
<script>
  document.addEventListener('DOMContentLoaded', function(){
	// Obtén todos los enlaces internos dentro de la página
	var internalLinks = document.querySelectorAll('a[href^="#"]');
	// Elemento HTML donde se mostrarán las migas de pan
	var breadcrumbContainer = document.getElementById('breadcrumb-container');
	// Itera sobre los enlaces y agrega un controlador de eventos para capturar los clics
	for (var i = 0; i < internalLinks.length; i++){
	  internalLinks[i].addEventListener('click', function(e){
		var targetId = this.getAttribute('href').substring(1); // Obtiene el ID del destino del enlace
		// Crea una solicitud AJAX para obtener el HTML de las migas de pan actualizadas
		var xhr = new XMLHttpRequest();
		xhr.open('POST', 'guardar_migas_de_pan.php', true);
		xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		xhr.onreadystatechange = function(){
		  if(xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200){
			var breadcrumbs = JSON.parse(xhr.responseText);
			// Actualiza el contenido del contenedor de migas de pan con el HTML recibido
			breadcrumbContainer.innerHTML = breadcrumbs.join('');
			// Desplázate al destino después de actualizar las migas de pan
			var targetElement = document.getElementById(targetId);
			if(targetElement){
			  targetElement.scrollIntoView({ behavior: 'smooth' });
			}
		  }
		};
		xhr.send('target=' + encodeURIComponent(targetId));
		e.preventDefault(); // Evita el comportamiento predeterminado del enlace después de enviar la solicitud AJAX
	  });
	}
  });
	// A·AS-6: el comportamiento fijo del encabezado ahora está en assets/js/megamenu.js
</script>

<script>
    jQuery(function ($) {
      $('.as-car-bioinsumos').slick({
		infinite: false,
		slidesToShow: 4,
		slidesToScroll: 1,
		arrows: true,
		dots: true,
		dotsClass: 'as-dots',
		nextArrow: `
		<button class="as-arrow as-next-arrow">
			<svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" enable-background="new 0 0 128 128" height="512" viewBox="0 0 128 128" width="512"><path id="Right_Arrow_4_" d="m44 108c-1.023 0-2.047-.391-2.828-1.172-1.563-1.563-1.563-4.094 0-5.656l37.172-37.172-37.172-37.172c-1.563-1.563-1.563-4.094 0-5.656s4.094-1.563 5.656 0l40 40c1.563 1.563 1.563 4.094 0 5.656l-40 40c-.781.781-1.805 1.172-2.828 1.172z"/></svg>
		</button>`,
		prevArrow: `
		<button class="as-arrow as-prev-arrow">
			<svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" enable-background="new 0 0 128 128" height="512" viewBox="0 0 128 128" width="512"><path id="Left_Arrow_4_" d="m84 108c-1.023 0-2.047-.391-2.828-1.172l-40-40c-1.563-1.563-1.563-4.094 0-5.656l40-40c1.563-1.563 4.094-1.563 5.656 0s1.563 4.094 0 5.656l-37.172 37.172 37.172 37.172c1.563 1.563 1.563 4.094 0 5.656-.781.781-1.805 1.172-2.828 1.172z"/></svg>
		</button>`,
		responsive: [
			{
				breakpoint: 1024,
				settings: {
					slidesToShow: 2,
				}
			},

			{
				breakpoint: 600,
				settings: {
					slidesToShow: 1.2,
					arrows: false,
				}
			}
		]
	  })

	  // Carrusel pilares
	  $('.as-car-pilares').slick({
		infinite: false,
		slidesToShow: 4,
		slidesToScroll: 1,
		arrows: true,
		nextArrow: `
		<button class="as-arrow as-next-arrow">
			<svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" enable-background="new 0 0 128 128" height="512" viewBox="0 0 128 128" width="512"><path id="Right_Arrow_4_" d="m44 108c-1.023 0-2.047-.391-2.828-1.172-1.563-1.563-1.563-4.094 0-5.656l37.172-37.172-37.172-37.172c-1.563-1.563-1.563-4.094 0-5.656s4.094-1.563 5.656 0l40 40c1.563 1.563 1.563 4.094 0 5.656l-40 40c-.781.781-1.805 1.172-2.828 1.172z"/></svg>
		</button>`,
		prevArrow: `
		<button class="as-arrow as-prev-arrow">
			<svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" enable-background="new 0 0 128 128" height="512" viewBox="0 0 128 128" width="512"><path id="Left_Arrow_4_" d="m84 108c-1.023 0-2.047-.391-2.828-1.172l-40-40c-1.563-1.563-1.563-4.094 0-5.656l40-40c1.563-1.563 4.094-1.563 5.656 0s1.563 4.094 0 5.656l-37.172 37.172 37.172 37.172c1.563 1.563 1.563 4.094 0 5.656-.781.781-1.805 1.172-2.828 1.172z"/></svg>
		</button>`,
		responsive: [
			{
				breakpoint: 1024,
				settings: {
					slidesToShow: 2,
				}
			},

			{
				breakpoint: 600,
				settings: {
					slidesToShow: 1,
				}
			}
		]
	  })
	  // Carrusel casos de exito
	  $('.as-car-casos-exito').slick({
		infinite: false,
		slidesToShow: 3,
		slidesToScroll: 1,
		arrows: true,
		nextArrow: `
		<button class="as-arrow as-next-arrow">
			<svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" enable-background="new 0 0 128 128" height="512" viewBox="0 0 128 128" width="512"><path id="Right_Arrow_4_" d="m44 108c-1.023 0-2.047-.391-2.828-1.172-1.563-1.563-1.563-4.094 0-5.656l37.172-37.172-37.172-37.172c-1.563-1.563-1.563-4.094 0-5.656s4.094-1.563 5.656 0l40 40c1.563 1.563 1.563 4.094 0 5.656l-40 40c-.781.781-1.805 1.172-2.828 1.172z"/></svg>
		</button>`,
		prevArrow: `
		<button class="as-arrow as-prev-arrow">
			<svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" enable-background="new 0 0 128 128" height="512" viewBox="0 0 128 128" width="512"><path id="Left_Arrow_4_" d="m84 108c-1.023 0-2.047-.391-2.828-1.172l-40-40c-1.563-1.563-1.563-4.094 0-5.656l40-40c1.563-1.563 4.094-1.563 5.656 0s1.563 4.094 0 5.656l-37.172 37.172 37.172 37.172c1.563 1.563 1.563 4.094 0 5.656-.781.781-1.805 1.172-2.828 1.172z"/></svg>
		</button>`,
		responsive: [
			{
				breakpoint: 1024,
				settings: {
					slidesToShow: 2,
				}
			},
			{
				breakpoint: 600,
				settings: {
					slidesToShow: 1,
				}
			}
		]
	  	}) 
    });
</script>