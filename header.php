<?php
// ============================================================================
// Encabezado y megamenú diferenciado ASOHOFRUCOL / FNFH (A·AS-6: G01-G05, G11, R01, R05)
// Datos: inc/as-navegacion.php (menú administrable en Admin > Menú del sitio).
// Estilos: assets/css/megamenu.css · Comportamiento: assets/js/megamenu.js
// ============================================================================
$vinculo1 = $db->Execute("SELECT * FROM configuraciones WHERE id=13 OR id=12 OR id=10 ORDER BY id ASC");
$vinculologuin = $vinculo1->fields["vinculo"];
$vinculo1->MoveNext();
$vinculopse = $vinculo1->fields["vinculo"];
$vinculo1->MoveNext();
$vinculolafiliece = $vinculo1->fields["vinculo"];
// Obtener la ruta de la URL actual
$currentUrl = $_SERVER['REQUEST_URI'];
// Obtener el último segmento de la ruta
$segments = explode('/', trim($currentUrl, '/'));
$page = end($segments);

$asEnt = $asNavEntidad;
$asOtra = ($asEnt === 'fnfh') ? 'asohofrucol' : 'fnfh';
$asMenu = isset($asNavMenus[$asEnt]) ? $asNavMenus[$asEnt] : array();
$asDatos = $asNavDatosEntidades[$asEnt];
$asColorEnt = ($asEnt === 'fnfh') ? '#008A00' : '#006C00';
$asColorVar = '--as-color-entidad-' . $asEnt;

// Selector "Estás en:": en páginas compartidas lleva a la misma página en el otro contexto
// (/noticiasyeventos <-> /fnfh/noticiasyeventos); si la página es exclusiva, al inicio de la otra entidad.
// La URL final la resuelve inc/as-navegacion.php al recibir ?entidad=.
$asRutaActual = strtok($_SERVER['REQUEST_URI'], '?');
$asQsActual = $_GET;
unset($asQsActual['entidad']);
function as_hdr_selector_url($clave, $asRutaActual, $asQsActual, $asNavExclusivas, $asNavPagina) {
	if (isset($asNavExclusivas[$asNavPagina]) && $asNavExclusivas[$asNavPagina] !== $clave) {
		return as_nav_url('home', $clave) . ($clave === 'asohofrucol' ? '?entidad=asohofrucol' : '');
	}
	$qs = $asQsActual;
	$qs['entidad'] = $clave;
	return $asRutaActual . '?' . http_build_query($qs);
}

// ¿La opción corresponde a la página actual?
function as_hdr_es_actual($url, $asNavPagina) {
	$r = as_nav_ruta($url);
	return $r !== '' && $r === $asNavPagina && strpos((string)$url, '#') === false;
}

// Logo (imagen del CMS o recorte del logo combinado actual mientras se cargan los definitivos)
function as_hdr_logo($clave, $img, $alt, $url, $variante = 'vertical') {
	$alt = as_nav_txt($alt);
	$href = htmlspecialchars(as_nav_href($url, $clave), ENT_QUOTES, 'UTF-8');
	if ($img !== '') {
		$cont = '<img src="' . htmlspecialchars($img, ENT_QUOTES, 'UTF-8') . '" alt="' . $alt . '" class="as-logo__img">';
	} else {
		// G05: logos definitivos de Ekon 7 (SVG blanco, 10 dic). Se pueden reemplazar desde Admin > Menú del sitio.
		// Encabezado: versión horizontal (ajuste Ekon 7, 15 dic); footer: vertical.
		$v = $variante === 'horizontal' ? 'horizontal' : 'vertical';
		$asLogoSvg = array('fnfh' => '/assets/logos/logo-Fondo-' . $v . '.svg', 'asohofrucol' => '/assets/logos/logo-asohofrucol-' . $v . '.svg');
		if (isset($asLogoSvg[$clave])) {
			$cont = '<img src="' . $asLogoSvg[$clave] . '" alt="' . $alt . '" class="as-logo__img as-logo__img--' . $clave . ' as-logo__img--' . $v . '">';
		} else {
			$cont = '<span class="as-logo__recorte as-logo__recorte--' . $clave . '"><img src="/assets/img/LOGOS - Blanco.png" alt="' . $alt . '"></span>';
		}
	}
	return '<a class="as-logo" href="' . $href . '">' . $cont . '</a>';
}

$asIco = array(
	'abajo'    => '<svg class="as-ico as-ico--abajo" viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path d="M3.5 6l4.5 4.5L12.5 6" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>',
	'flecha'   => '<svg class="as-ico as-ico--flecha" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M3 10h13M11 5l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>',
	'inicio'   => '<svg class="as-ico as-ico--inicio" viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path d="M2.5 7.2L8 2.5l5.5 4.7V13a.5.5 0 0 1-.5.5H9.6V10H6.4v3.5H3a.5.5 0 0 1-.5-.5z" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round"/></svg>',
	'hoja'     => '<span class="as-hoja" aria-hidden="true"><svg viewBox="0 0 20 20" focusable="false"><path d="M6 14.5c0-5 3.2-8.3 8.5-8.5.2 5.3-3.3 8.6-8.3 8.5M6 14.5l4-4" fill="none" stroke="#fff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span>',
	'check'    => '<svg class="as-ico as-ico--check" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><circle cx="10" cy="10" r="9" fill="#fff"/><path d="M6 10.3l2.6 2.6L14 7.6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
	'intranet' => '<svg class="as-ico" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><rect x="2.5" y="2.5" width="15" height="15" rx="3" fill="none" stroke="currentColor" stroke-width="1.4"/><path d="M6 10h7M10 7l3 3-3 3M14.5 6.5v7" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>',
	'afiliese' => '<svg class="as-ico" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><circle cx="8" cy="6.5" r="3.2" fill="none" stroke="currentColor" stroke-width="1.4"/><path d="M2.5 17c.6-3.4 2.8-5.3 5.5-5.3 1.4 0 2.6.5 3.6 1.4M15 11.5v5M12.5 14h5" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>',
	'menu'     => '<svg class="as-ico as-ico--menu" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M3 6h18M3 12h18M3 18h18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
	'cerrar'   => '<svg class="as-ico as-ico--cerrar" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 5l14 14M19 5L5 19" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
);
$asPseAlt = 'PSE - Pago Seguro en Línea: pague aquí la Cuota de Fomento Hortifrutícola';
?>
<style>.as-hdr,.as-movil,.as-pse-flotante{--as-entidad:var(<?php echo $asColorVar; ?>, <?php echo $asColorEnt; ?>);}</style>
<div class="as-hdr as-hdr--<?php echo $asEnt; ?>" id="fxid" role="banner" data-entidad="<?php echo $asEnt; ?>">
	<div class="as-hdr__espacio as-hdr__espacio--selector">
		<div class="as-hdr__selector">
			<div class="as-hdr__selector-in">
				<span class="as-hdr__estas" id="as-estas-en">Estás en:</span>
				<ul class="as-selector" aria-labelledby="as-estas-en">
					<?php foreach ($asNavClaves as $asK) { $asActiva = ($asK === $asEnt); ?>
					<li class="as-selector__item<?php echo $asActiva ? ' is-activa' : ''; ?>">
						<a class="as-selector__link" href="<?php echo htmlspecialchars(as_hdr_selector_url($asK, $asRutaActual, $asQsActual, $asNavExclusivas, $asNavPagina), ENT_QUOTES, 'UTF-8'); ?>"<?php echo $asActiva ? ' aria-current="true"' : ''; ?>>
							<?php if ($asActiva) echo $asIco['check']; ?><span><?php echo as_nav_txt($asNavDatosEntidades[$asK]['nombre']); ?></span>
						</a>
					</li>
					<?php } ?>
				</ul>
			</div>
		</div>
	</div>

	<div class="as-hdr__banda">
		<div class="as-hdr__banda-in">
			<div class="as-hdr__logos">
				<?php
				echo as_hdr_logo($asEnt, $asDatos['logo1'], $asDatos['logo1_alt'], $asDatos['logo1_url'], 'horizontal');
				echo as_hdr_logo($asOtra, $asDatos['logo2'], $asDatos['logo2_alt'], $asDatos['logo2_url'], 'horizontal');
				?>
			</div>
			<div class="as-hdr__acciones">
				<div class="as-hdr__slot-buscador" id="as-slot-buscador-escritorio">
					<div class="as-buscador" id="as-buscador">
						<script async src="https://cse.google.com/cse.js?cx=51b2a43163da74718"></script>
						<div class="gcse-searchbox-only"></div>
					</div>
				</div>
				<a class="as-btn as-btn--intranet" href="<?php echo htmlspecialchars($vinculologuin, ENT_QUOTES, 'UTF-8'); ?>"><?php echo $asIco['intranet']; ?><span>Intranet</span></a>
				<a class="as-btn as-btn--afiliese" href="<?php echo htmlspecialchars($vinculolafiliece, ENT_QUOTES, 'UTF-8'); ?>"><?php echo $asIco['afiliese']; ?><span>Afíliese</span></a>
				<a class="as-pse" target="_blank" rel="noopener" href="<?php echo htmlspecialchars($vinculopse, ENT_QUOTES, 'UTF-8'); ?>" title="<?php echo $asPseAlt; ?> (abre en una pestaña nueva)">
					<img src="/assets/img/pse.png" alt="<?php echo $asPseAlt; ?>">
				</a>
			</div>
			<button type="button" class="as-hdr__hamburguesa" id="as-abrir-menu" aria-expanded="false" aria-controls="as-menu-movil">
				<span class="as-hdr__hamburguesa-ico as-hdr__hamburguesa-ico--abrir"><?php echo $asIco['menu']; ?></span>
				<span class="as-hdr__hamburguesa-ico as-hdr__hamburguesa-ico--cerrar"><?php echo $asIco['cerrar']; ?></span>
				<span class="as-hdr__hamburguesa-txt"><span class="as-txt-abrir">menú</span><span class="as-txt-cerrar">cerrar</span></span>
			</button>
		</div>
	</div>

	<div class="as-hdr__espacio as-hdr__espacio--nav">
		<div class="as-nav" role="navigation" aria-label="Menú principal <?php echo as_nav_txt($asNavDatosEntidades[$asEnt]['nombre']); ?>">
			<ul class="as-nav__lista">
			<?php foreach ($asMenu as $asI => $asItem) {
				$asTieneHijos = !empty($asItem['hijos']);
				$asEsActual = as_hdr_es_actual($asItem['url'], $asNavPagina);
				if ($asTieneHijos) foreach ($asItem['hijos'] as $asH) { if (as_hdr_es_actual($asH['url'], $asNavPagina)) $asEsActual = true; }
				$asIdPanel = 'as-panel-' . $asEnt . '-' . $asI;
			?>
				<li class="as-nav__item<?php echo $asEsActual ? ' is-actual' : ''; ?><?php echo $asTieneHijos ? ' tiene-panel' : ''; ?>">
				<?php if ($asTieneHijos) { ?>
					<button type="button" class="as-nav__boton" aria-expanded="false" aria-controls="<?php echo $asIdPanel; ?>" id="<?php echo $asIdPanel; ?>-boton">
						<span class="as-nav__txt"><?php echo as_nav_txt($asItem['titulo']); ?></span><?php echo $asIco['abajo']; ?>
					</button>
					<?php
					$asHijos = $asItem['hijos'];
					$asCols = array_chunk($asHijos, 4);
					$asConGif = ($asItem['gif'] !== '');
					$asGifHijos = false;
					foreach ($asHijos as $asH) { if (isset($asH['gif']) && $asH['gif'] !== '') $asGifHijos = true; }
					$asGifAlt = $asConGif ? ($asItem['gif_alt'] !== '' ? $asItem['gif_alt'] : html_entity_decode($asItem['titulo'], ENT_QUOTES, 'UTF-8') . ' en lengua de señas') : '';
					?>
					<div class="as-panel<?php echo ($asConGif || $asGifHijos) ? ' con-gif' : ' sin-gif'; ?> cols-<?php echo count($asCols); ?>" id="<?php echo $asIdPanel; ?>" hidden>
						<div class="as-panel__lado">
							<p class="as-panel__titulo"><?php echo as_nav_txt($asItem['titulo']); ?></p>
							<?php if ($asConGif || $asGifHijos) { ?>
							<img class="as-panel__gif" src="<?php echo htmlspecialchars($asConGif ? $asItem['gif'] : 'data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==', ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo as_nav_txt($asGifAlt); ?>" data-gif-base="<?php echo $asConGif ? htmlspecialchars($asItem['gif'], ENT_QUOTES, 'UTF-8') : ''; ?>" data-gif-base-alt="<?php echo as_nav_txt($asGifAlt); ?>"<?php echo $asConGif ? '' : ' hidden'; ?> loading="lazy">
							<?php } ?>
						</div>
						<div class="as-panel__cols">
						<?php foreach ($asCols as $asCol) { ?>
							<ul class="as-panel__col">
							<?php foreach ($asCol as $asH) { $asHActual = as_hdr_es_actual($asH['url'], $asNavPagina); ?>
								<li><a class="as-panel__link<?php echo $asHActual ? ' is-actual' : ''; ?>" href="<?php echo htmlspecialchars(as_nav_href($asH['url']), ENT_QUOTES, 'UTF-8'); ?>"<?php if (!empty($asH['gif'])) { echo ' data-gif="' . htmlspecialchars($asH['gif'], ENT_QUOTES, 'UTF-8') . '" data-gif-alt="' . as_nav_txt($asH['gif_alt'] !== '' ? $asH['gif_alt'] : html_entity_decode($asH['titulo'], ENT_QUOTES, 'UTF-8') . ' en lengua de señas') . '"'; } ?><?php echo $asHActual ? ' aria-current="page"' : ''; ?><?php echo $asH['nueva_ventana'] ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo $asIco['hoja']; ?><span class="as-panel__link-txt"><?php echo as_nav_txt($asH['titulo']); ?><?php echo $asH['nueva_ventana'] ? '<span class="as-sr"> (abre en una pestaña nueva)</span>' : ''; ?></span><?php echo $asIco['flecha']; ?></a></li>
							<?php } ?>
							</ul>
						<?php } ?>
						</div>
					</div>
				<?php } else { ?>
					<a class="as-nav__link" href="<?php echo htmlspecialchars(as_nav_href($asItem['url']), ENT_QUOTES, 'UTF-8'); ?>"<?php echo $asEsActual ? ' aria-current="page"' : ''; ?><?php echo $asItem['nueva_ventana'] ? ' target="_blank" rel="noopener"' : ''; ?>>
						<?php if ($asItem['icono'] === 'inicio') echo $asIco['inicio']; ?><span class="as-nav__txt"><?php echo as_nav_txt($asItem['titulo']); ?></span>
					</a>
				<?php } ?>
				</li>
			<?php } ?>
			</ul>
		</div>
	</div>
<?php
// Migas de pan jerárquicas (Inicio / Categoría / Página), según el menú del sitio.
// Antes eran un historial de navegación en sesión que se acumulaba ("home / fnfh / home / ...")
// y escribía la URL sin escapar.
$asMigas = array();
if ($asNavPagina !== 'home' && $asNavPagina !== '') {
	$asMigaHallada = null;
	$asMenusBusqueda = array($asEnt => $asMenu) + $asNavMenus;
	foreach ($asMenusBusqueda as $asMk => $asMItems) {
		foreach ($asMItems as $asMI) {
			if (!empty($asMI['hijos'])) {
				foreach ($asMI['hijos'] as $asMH) {
					if (as_hdr_es_actual($asMH['url'], $asNavPagina)) { $asMigaHallada = array($asMI, $asMH); break 3; }
				}
			} elseif (as_hdr_es_actual($asMI['url'], $asNavPagina)) { $asMigaHallada = array(null, $asMI); break 2; }
		}
	}
	$asMigas[] = array('titulo' => 'Inicio', 'url' => as_nav_url('home', $asEnt));
	if ($asMigaHallada) {
		if ($asMigaHallada[0]) $asMigas[] = array('titulo' => html_entity_decode($asMigaHallada[0]['titulo'], ENT_QUOTES, 'UTF-8'), 'url' => '');
		$asMigas[] = array('titulo' => html_entity_decode($asMigaHallada[1]['titulo'], ENT_QUOTES, 'UTF-8'), 'url' => '');
	} else {
		$asMigas[] = array('titulo' => ucfirst(str_replace(array('-', '_'), ' ', $asNavPagina)), 'url' => '');
	}
}
if ($asMigas) { ?>
<nav class="breadcrumb as-migas" id="breadcrumb-container" aria-label="Ruta de navegación">
	<ol>
	<?php foreach ($asMigas as $asMi => $asMiga) { $asMigaUltima = ($asMi === count($asMigas) - 1); ?>
		<li><?php if ($asMigaUltima) { ?><span aria-current="page"><?php echo htmlspecialchars($asMiga['titulo'], ENT_QUOTES, 'UTF-8'); ?></span><?php } elseif ($asMiga['url'] !== '') { ?><a href="<?php echo htmlspecialchars($asMiga['url'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($asMiga['titulo'], ENT_QUOTES, 'UTF-8'); ?></a><?php } else { ?><span><?php echo htmlspecialchars($asMiga['titulo'], ENT_QUOTES, 'UTF-8'); ?></span><?php } ?></li>
	<?php } ?>
	</ol>
</nav>
<?php }
?>
</div>

<?php // Menú para celular: categorías y opciones en vertical (sin GIF), con PSE e Intranet / Afíliese ?>
<div class="as-movil" id="as-menu-movil" hidden>
	<div class="as-movil__in">
		<div class="as-movil__slot-buscador" id="as-slot-buscador-movil"></div>
		<a class="as-movil__pse" target="_blank" rel="noopener" href="<?php echo htmlspecialchars($vinculopse, ENT_QUOTES, 'UTF-8'); ?>">
			<span class="as-pse-ico"><img src="/assets/img/pse.png" alt=""></span>
			<span>PAGUE AQUÍ - Cuota de Fomento<span class="as-sr"> (PSE, abre en una pestaña nueva)</span></span>
		</a>
		<div role="navigation" aria-label="Menú principal <?php echo as_nav_txt($asNavDatosEntidades[$asEnt]['nombre']); ?> (celular)">
		<ul class="as-movil__lista">
		<?php foreach ($asMenu as $asI => $asItem) {
			$asTieneHijos = !empty($asItem['hijos']);
			$asIdSub = 'as-sub-' . $asEnt . '-' . $asI;
		?>
			<li class="as-movil__item">
			<?php if ($asTieneHijos) { ?>
				<button type="button" class="as-movil__cat" aria-expanded="false" aria-controls="<?php echo $asIdSub; ?>">
					<span><?php echo as_nav_txt($asItem['titulo']); ?></span><?php echo $asIco['abajo']; ?>
				</button>
				<ul class="as-movil__sub" id="<?php echo $asIdSub; ?>" hidden>
				<?php foreach ($asItem['hijos'] as $asH) { ?>
					<li><a class="as-movil__link" href="<?php echo htmlspecialchars(as_nav_href($asH['url']), ENT_QUOTES, 'UTF-8'); ?>"<?php echo $asH['nueva_ventana'] ? ' target="_blank" rel="noopener"' : ''; ?><?php echo as_hdr_es_actual($asH['url'], $asNavPagina) ? ' aria-current="page"' : ''; ?>><?php echo $asIco['hoja']; ?><span><?php echo as_nav_txt($asH['titulo']); ?></span><?php echo $asIco['flecha']; ?></a></li>
				<?php } ?>
				</ul>
			<?php } else { ?>
				<a class="as-movil__cat" href="<?php echo htmlspecialchars(as_nav_href($asItem['url']), ENT_QUOTES, 'UTF-8'); ?>"<?php echo $asItem['nueva_ventana'] ? ' target="_blank" rel="noopener"' : ''; ?>><span><?php echo as_nav_txt($asItem['titulo']); ?></span><?php echo $asIco['flecha']; ?></a>
			<?php } ?>
			</li>
		<?php } ?>
		</ul>
		</div>
		<div class="as-movil__botones">
			<a class="as-btn as-btn--intranet" href="<?php echo htmlspecialchars($vinculologuin, ENT_QUOTES, 'UTF-8'); ?>"><?php echo $asIco['intranet']; ?><span>Intranet</span></a>
			<a class="as-btn as-btn--afiliese" href="<?php echo htmlspecialchars($vinculolafiliece, ENT_QUOTES, 'UTF-8'); ?>"><?php echo $asIco['afiliese']; ?><span>Afíliese</span></a>
		</div>
	</div>
</div>

<a class="as-pse-flotante" target="_blank" rel="noopener" href="<?php echo htmlspecialchars($vinculopse, ENT_QUOTES, 'UTF-8'); ?>" aria-label="<?php echo $asPseAlt; ?> (abre en una pestaña nueva)">
	<span class="as-pse-ico"><img src="/assets/img/pse.png" alt=""></span>
</a>
