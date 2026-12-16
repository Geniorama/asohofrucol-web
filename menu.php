<?php
$vinculos = $db->Execute("SELECT * FROM configuraciones");
$f = 0;
while (!$vinculos->EOF) {
	$arrvinculos[$f] = $vinculos->fields["vinculo"];
	$arrnombres[$f] = $vinculos->fields["nombre"];
	if ($f == 7 or $f == 8) {
		$arrvinculos[$f] = $vinculos->fields["archivo"];
	}
	$f++;
	$vinculos->MoveNext();
}
?>
<header>
	<div class="container-fluid">
		<div class="row">
			<div class="col-lg-4 col-3">
				<div class="icon-menu">
					<a href="home">
						<div class="manzana"><span class="border-icon"><img src="assets/img/icon-menu2.svg"></span></div>
						<span class="text-m2 texto-menu-int">Cerrar</span>
					</a>
				</div>
			</div>
			<div class="col-lg-4 col-9"><img src="assets/img/LOGOS---Blanco2.png" class="logo img-fluid"></div>
		</div>
	</div>
	<div class="b-height10"></div>
	<div class="container">
		<div class="b-width85 box-center">
			<form class="form-int">
				<input type="text" class="buscamenu" name="" placeholder="Buscar">
				<span class="icon">
					<img src="assets/img/iconSearch.png" class="img-fluid">
				</span>
			</form>
		</div>
	</div>
</header>

<div class="container-fluid sinespa">
	<div class="box-row sinespa">
		<div class="col-box">
			<a href="quienes-somos" class="box-menu-colores BackintVerde1 btqs hover-effect">
				<img src="assets/img/menu/menu-1.svg" class="img-fluid">
				<p class="text-center">Quiénes somos</p>
			</a>
		</div>
		<div class="col-box">
			<a href="proyecto" class="box-menu-colores backmentaint pyt hover-effect2">
				<img src="assets/img/menu/menu-2.svg" class="img-fluid">
				<p class="text-center">Proyectos</p>
			</a>
		</div>
		<div class="col-box">
			<a href="pnfh" class="box-menu-colores backlimon pn hover-effect3">
				<img src="assets/img/menu/menu-3.svg" class="img-fluid">
				<p class="text-center">PNFH</p>
			</a>
		</div>
		<div class="col-box">
			<a href="/fnfh/quienes-somos" class="box-menu-colores backnarj fn hover-effect4">
				<img src="assets/img/menu/menu-4.svg" class="img-fluid">
				<p class="text-center">FNFH</p>
			</a>
		</div>
		<div class="col-box">
			<a href="leyes" class="box-menu-colores backmorado lty hover-effect5">
				<img src="assets/img/menu/menu-5.svg" class="img-fluid">
				<p class="text-center">Ley de Transparencia</p>
			</a>
		</div>
		<div class="col-box">
			<a href="recaudo" class="box-menu-colores naranja2 rd hover-effect6">
				<img src="assets/img/menu/menu-6.svg" class="img-fluid">
				<p class="text-center">Recaudo</p>
			</a>
		</div>
		<div class="col-box">
			<a href="noticiasyeventos" class="box-menu-colores amll2 nye">
				<img src="assets/img/menu/menu-7.svg" class="img-fluid">
				<p class="text-center">Noticias y Eventos</p>
			</a>
		</div>
		<div class="col-box">
			<a href="biblioteca" class="box-menu-colores bakrojo bbt">
				<img src="assets/img/menu/menu-8.svg" class="img-fluid">
				<p class="text-center">Biblioteca</p>
			</a>
		</div>
		<div class="col-box">
			<a href="contacto" class="box-menu-colores back-color-contacto cts">
				<img src="assets/img/menu/menu-9.svg" class="img-fluid">
				<p class="text-center">Contáctenos</p>
			</a>
		</div>
		<div class="col-box">
			<div class="bafilie verde1">
				<div class="d-flex justify-content-around">
					<!-- boton ver completo verde -->
					<div class="c-btnagrandar d-flex align-items-center">
						<p class="ttalili">Afíliese</p>
						<div class="btn-arrow btn-arrow-right btn-arrow-verde">
							<a href="<?php echo $arrvinculos[12]; ?>">
								<i class="icon i-arrow-large-right"></i>
							</a>
						</div>
					</div>
				</div>

			</div>
		</div>
	</div>
	<div class="row sinespa">
		<div class="col-lg-7 sinespa">
			<div class="row">
				<div class="col-sm-4">
					<div class="sub-box">
						<a href="estadisticas-del-sector"><img src="assets/img/menu/estadisticas-sector.svg" class="img-fluid"></a>
						<p class="text-center"><a href="estadisticas-del-sector" style="color:black;text-decoration:none;">Estadísticas del sector</a></p>
					</div>
				</div>
				<div class="col-sm-4">
					<div class="sub-box">
						<a href="somos-agricultura-tropical"><img src="assets/img/menu/somos-agricultura.svg" class="img-fluid"></a>
						<p class="text-center"><a href="somos-agricultura-tropical" style="color:black;text-decoration:none;">Somos Agricultura Tropical</a></p>
					</div>
				</div>
				<div class="col-sm-4">
					<div class="sub-box">
						<a href="comasano"><img src="assets/img/menu/submenu1-02.svg" class="img-fluid"></a>
						<p class="text-center"><a href="comasano" style="color:black;text-decoration:none;">Coma Sano Viva Sano</a></p>
					</div>
				</div>
				<div class="col-sm-4">
					<div class="sub-box">
						<a href="mujeres"><img src="img/icon-menu-mujeres.png" class="img-fluid"></a>
						<p class="text-center" style="padding-top:3px;"><a href="mujeres" style="color:black;text-decoration:none;">Mujeres</a></p>
					</div>
				</div>
				<div class="col-sm-4">
					<div class="sub-box">
						<a href="ninos"><img src="img/icon-menu-ninos.png" class="img-fluid"></a>
						<p class="text-center" style="padding-top:10px;"><a href="ninos" style="color:black;text-decoration:none;">Niños</a></p>
					</div>
				</div>
				<div class="col-sm-4">
					<div class="sub-box">
						<a href="lamigos"> <img src="assets/img/menu/submenu2-03.svg" class="img-fluid"></a>
						<p class="text-center"><a href="lamigos" style="color:black;text-decoration: none;">Amigos del Fondo</a></p>
					</div>
				</div>
				<div class="col-sm-4">
					<div class="sub-box">
						<a href="<?php echo $arrvinculos[1]; ?>"> <img src="assets/img/menu/submenu3-04.svg" class="img-fluid"></a>
						<p class="text-center"><a style="color:black;text-decoration: none;" href="<?php echo $arrvinculos[1]; ?>"> Trabaje con nosotros</a></p>
					</div>
				</div>
				<div class="col-sm-4">
					<div class="sub-box">
						<a href="<?php echo $arrvinculos[2]; ?>"> <img src="assets/img/menu/submenu4-05.svg" class="img-fluid"></a>
						<p class="text-center"><a style="color:black;text-decoration: none;" href="<?php echo $arrvinculos[2]; ?>">Certificados</a></p>
					</div>
				</div>
				<div class="col-sm-4">
					<div class="sub-box">
						<a href="contabilidad"> <img src="assets/img/menu/submenu5-06.svg" class="img-fluid"></a>
						<p class="text-center"><a href="contabilidad" style="color:black;text-decoration: none;"> Contabilidad</a></p>
					</div>
				</div>
				<div class="col-sm-4">
					<div class="sub-box">
						<a href="<?php echo $arrvinculos[3]; ?>"> <img src="assets/img/menu/submenu6-07.svg" class="img-fluid"></a>
						<p class="text-center"><a style="color:black;text-decoration: none;" href="<?php echo $arrvinculos[3]; ?>">PQRS y Felicitaciones</a></p>
					</div>
				</div>
			</div>
		</div>
		<div class="col-md sinespa align-self-center">
			<div class="box-red-text">
				<p>Paute con<br>Nosotros</p>
				<div class="btn-arrow btn-arrow-right btn-arrow-rojo">
					<a href="biblioteca#pautaconm"><i class="icon i-arrow-large-right"></i></a>
				</div>
			</div>
		</div>
		<div class="col-md sinespa align-self-center">
			<div class="b-height20 mobil"></div>
			<div class="btn-rectangulo btn-rectangulo-invertido-verde pse-menu-comp">
				<a target="_blank" href="<?php echo $arrvinculos[11]; ?>">
					<img src="assets/img/menu/icon-pse-menu.png" class="img-fluid">
					<span>PSE</span>
					<i class="icon i-arrow-large-right"></i>
				</a>
			</div>
			<div class="btn-rectangulo btn-rectangulo-verde login-menu-comp">
				<a href="<?php echo $arrvinculos[9]; ?>">
					<img src="assets/img/iconLogin.png" class="img-fluid">
					<span class="text-white">Intranet</span>
					<i class="icon i-arrow-large-right text-white"></i>
				</a>
			</div>

		</div>
	</div>
	<div class="b-height10"></div>
	<div class="row sinespa">
		<div class="col-sm-2 sinespa pc"><img src="/assets/img/menu/img-back-menu-1.png" class="img-fluid" /></div>
		<div class="col-sm-3">
			<div class="b-height45"></div>
			<div class="texto-foot-menu">
				<p>Síganos en</p>
				<ul class="redes-menu-cpmt">
					<li><a href="#"><img src="assets/img/menu/f-menu.png"></a></li>
					<li><a href="#"><img src="assets/img/menu/i-menu.png"></a></li>
					<li><a href="#"><img src="assets/img/menu/t-menu.png"></a></li>
					<li><a href="#"><img src="assets/img/menu/y-menu.png"></a></li>
				</ul>
			</div>
		</div>
		<div class="col-sm-5">
			<div class="b-height45"></div>
			<div class="texto-foot-menu2">
				<a href="mapadelsitio">MAPA DEL SITIO</a>
				<a href="<?php echo $arrvinculos[7]; ?>">POLÍTICA DE PROTECCIÓN DE DATOS</a>
				<a href="<?php echo $arrvinculos[8]; ?>">TÉRMINOS DE USO DEL SITIO WEB</a>
			</div>
		</div>
		<div class="col-sm-2 sinespa pc"><img src="/assets/img/menu/img-back-menu-2.png" class="img-fluid"></div>
	</div>
	<div class="mobil text-center"><img src="/assets/img/menu/img-back-menu-3.png" class="img-fluid"></div>
</div>
