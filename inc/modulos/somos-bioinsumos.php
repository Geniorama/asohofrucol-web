<?php
// Módulo reutilizable: carrusel de fichas descargables de bioinsumos (antes dentro de somos-agricultura-tropical.php).
// Los archivos se administran en archivosAgricultura (seccion='bioinsumos'). El carrusel lo inicia footer.php (slick).
$asBioRs = $db->Execute("SELECT * FROM archivosAgricultura WHERE seccion='bioinsumos'");
$asBioE = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); };
?>
<div class="as-car-bioinsumos position-relative">
<?php while ($asBioRs && !$asBioRs->EOF) { $asBioF = $asBioRs->fields; ?>
	<div>
		<div class="as-card-file-download px-3">
			<img src="/<?php echo $asBioE(ltrim($asBioF['img'], '/')); ?>" alt="" class="img-fluid">
			<a href="/<?php echo $asBioE(ltrim($asBioF['archivo'], '/')); ?>" download class="d-block mt-3 text-decoration-none fw-bold text-dark">
				<span class="d-inline-block mr-2">Descargar</span>
				<span>
					<svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" viewBox="0 0 35 35" aria-hidden="true">
						<g transform="translate(-725 -6290)">
							<circle cx="17.5" cy="17.5" r="17.5" transform="rotate(90 -2765 3525)" style="fill:#ffd800"/>
							<g>
								<path d="m3924.145 12067.852 7.324 8-7.324 8" transform="rotate(90 5216.615 7602.238)" style="stroke-miterlimit:10;fill:none;stroke:#000;stroke-width:3px"/>
								<path d="M-23447.652-21212h-18.77" transform="rotate(90 -25116.711 4647.711)" style="fill:none;stroke:#000;stroke-width:3px"/>
							</g>
						</g>
					</svg>
				</span>
			</a>
		</div>
	</div>
<?php $asBioRs->MoveNext(); } ?>
</div>
