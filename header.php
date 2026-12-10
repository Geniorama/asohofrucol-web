<?php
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
?>
<header class="fixed-menu" id="fxid">
<div class="menu-sup">
		<div class="container-fluid">
			<div class="row">
				<div class="col-xl-3 col-lg-2 col-3">
					<div class="icon-menu">
						<a href="https://www.asohofrucol.com.co/menu">
							<div class="manzana">
								<span class="border-icon">
									<img src="assets/img/icon-menu-solo.svg"></span>
								<div class="nav-icon">
									<div></div>
								</div>
							</div>
							<span class="text-m2">Menú</span>
						</a>
					</div>
				</div>
				<div class=" col-xl-3 col-lg-3 col-9">
					<img src="assets/img/LOGOS - Blanco.png" class="logo img-fluid">
				</div>
				<div class="col-xl-2 col-lg-4 col-0" style="margin-top: 19px;">
					<script async src="https://cse.google.com/cse.js?cx=51b2a43163da74718"></script>
					<div class="gcse-search"></div>
				</div>
				<div class="col-xl-3  col-lg-2  col-9">
					<ul class="lisup">
						<!--<li><a href="<?php echo $vinculologuin; ?>" class="lg"><img src="assets/img/iconLogin.png" class="img-fluid">Intranet</a></li>-->
						<li><button class="btn btn-warning"><a href="<?php echo $vinculologuin; ?>" class="lg"><img src="assets/img/iconLogin.png" class="img-fluid">Intranet</a></button></li>
						<li>
							<a target="_blank" href="<?php echo $vinculopse; ?>" title="Botón de PSE - Pago Seguro en Línea - para la Cuota de Fomento Hortifrutícola y el link de acceso.">
								<img src="assets/img/pse.png" alt="Botón de PSE - Pago Seguro en Línea - para la Cuota de Fomento Hortifrutícola y el link de acceso." onmouseover="this.src='assets/img/psehover.png';" onmouseout="this.src='assets/img/pse.png';" class="img-fluid" style="max-width:200px;">
							</a>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</div>
	<!--<div class="menu_bar">
		<a href="#" class="bt-menu"><span class="icon-list2"></span>Menú</a>
	</div>-->
	<nav>
		<ul class="d-lg-flex justify-content-lg-around menuprin">
			<li><a href="home">Home <span class="bolita verde1 hm"></span><?php if($page=="home"){ ?><span style="top: 0;left: 0;right: 0;bottom: 0;margin: auto;position: absolute;width: 25px;height: 25px;border-radius:20px;z-index: -1;background-color: #00B300;"></span><?php } ?></a></li>
			<li class="submenu">
				<a href="quienes-somos" class="hover-effect">Quiénes somos <span class="bolita verde1"> </span><?php if($page=="quienes-somos"){ ?><span style="top: 0;left: 0;right: 0;bottom: 0;margin: auto;position: absolute;width: 25px;height: 25px;border-radius:20px;z-index: -1;background-color: #00B300;"></span><?php } ?></a>
				<!--<ul class="children">
					<li><a href="#">SubElemento #1 <span class="icon-dot"></span></a></li>
					<li><a href="#">SubElemento #2 <span class="icon-dot"></span></a></li>
					<li><a href="#">SubElemento #3 <span class="icon-dot"></span></a></li>
				</ul>-->
			</li>
			<li><a href="proyecto" class="hover-effect2">Proyectos <span class="bolita verde1"></span><?php if($page=="proyecto"){ ?><span style="top: 0;left: 0;right: 0;bottom: 0;margin: auto;position: absolute;width: 25px;height: 25px;border-radius:20px;z-index: -1;background-color: #00B300;"></span><?php } ?></a></a></li>
			<li><a href="pnfh" class="hover-effect3">PNFH <span class="bolita verde1"></span><?php if($page=="pnfh"){ ?><span style="top: 0;left: 0;right: 0;bottom: 0;margin: auto;position: absolute;width: 25px;height: 25px;border-radius:20px;z-index: -1;background-color: #00B300;"></span><?php } ?></a></a></li>
			<li><a href="fnfh" class="hover-effect4">FNFH <span class="bolita verde1"></span><?php if($page=="fnfh"){ ?><span style="top: 0;left: 0;right: 0;bottom: 0;margin: auto;position: absolute;width: 25px;height: 25px;border-radius:20px;z-index: -1;background-color: #00B300;"></span><?php } ?></a></a></li>
			<li><a href="leyes" class="hover-effect5">Ley de Transparencia <span class="bolita verde1"></span><?php if($page=="leyes"){ ?><span style="top: 0;left: 0;right: 0;bottom: 0;margin: auto;position: absolute;width: 25px;height: 25px;border-radius:20px;z-index: -1;background-color: #00B300;"></span><?php } ?></a></a></li></a></li>
			<li><a href="recaudo" class="hover-effect6">Recaudo <span class="bolita verde1"></span><?php if($page=="recaudo"){ ?><span style="top: 0;left: 0;right: 0;bottom: 0;margin: auto;position: absolute;width: 25px;height: 25px;border-radius:20px;z-index: -1;background-color: #00B300;"></span><?php } ?></a></a></li></a></li>
			<li><a href="noticiasyeventos">Noticias y Eventos <span class="bolita verde1"></span><?php if($page=="noticiasyeventos"){ ?><span style="top: 0;left: 0;right: 0;bottom: 0;margin: auto;position: absolute;width: 25px;height: 25px;border-radius:20px;z-index: -1;background-color: #00B300;"></span><?php } ?></a></a></li></a></li>
			<li><a href="somos-agricultura-tropical">Agricultura Tropical <span class="bolita verde1"></span><?php if($page=="somos-agricultura-tropical"){ ?><span style="top: 0;left: 0;right: 0;bottom: 0;margin: auto;position: absolute;width: 25px;height: 25px;border-radius:20px;z-index: -1;background-color: #00B300;"></span><?php } ?></a></a></li></a></li>
			<li><a href="estadisticas-del-sector">Estadísticas <span class="bolita verde1"></span><?php if($page=="estadisticas-del-sector"){ ?><span style="top: 0;left: 0;right: 0;bottom: 0;margin: auto;position: absolute;width: 25px;height: 25px;border-radius:20px;z-index: -1;background-color: #00B300;"></span><?php } ?></a></a></li></a></li>
			<li><a href="biblioteca">Biblioteca <span class="bolita verde1"></span><?php if($page=="biblioteca"){ ?><span style="top: 0;left: 0;right: 0;bottom: 0;margin: auto;position: absolute;width: 25px;height: 25px;border-radius:20px;z-index: -1;background-color: #00B300;"></span><?php } ?></a></a></li></a></li>
			<li><a href="contacto">Contáctenos <span class="bolita verde1"></span><?php if($page=="contacto"){ ?><span style="top: 0;left: 0;right: 0;bottom: 0;margin: auto;position: absolute;width: 25px;height: 25px;border-radius:20px;z-index: -1;background-color: #00B300;"></span><?php } ?></a></a></li></a></li>
			<li><a href="<?php echo $vinculolafiliece; ?>" class="afil verde1">Afíliese </a></li>
		</ul>
	</nav>
  <?php
session_start();
if(isset($_SESSION['breadcrumbs']) && count($_SESSION['breadcrumbs'])>10){
	$elimina_la_primera = array_shift($_SESSION['breadcrumbs']);
	//session_unset();session_destroy();$_SESSION = array();exit;
	// Sale del script d
}
// Verifica si existe un array en $_SESSION para almacenar las páginas visitadas
if(!isset($_SESSION['breadcrumbs'])){$_SESSION['breadcrumbs'] = array();}
// Obtén la URL actual
$current_page = $_SERVER['REQUEST_URI'];
// Elimina el carácter "/" al comienzo de la URL
$current_page = ltrim($current_page, '/');
// Ignora las URLs que contienen estas extensiones de archivo
$ignored_extensions = array('.js', '.css', '.png', '.jpg', '.jpeg', '.gif', '.ico', '.svg', '.pdf', '.doc', '.docx','ttf','woff','map');
$ignored = false;
foreach($ignored_extensions as $extension){if(strpos($current_page, $extension) !== false){$ignored = true;break;}}
// Agrega la página actual al array de breadcrumbs si no se ignora
if(!$ignored){array_push($_SESSION['breadcrumbs'], $current_page);}
// Si hay más de una página en el recorrido, muestra las migas de pan
if(count($_SESSION['breadcrumbs']) > 1){
	echo '<div class="breadcrumb" id="breadcrumb-container">';
	// Itera sobre las páginas visitadas
	foreach($_SESSION['breadcrumbs'] as $index => $page){
		// Comprueba si es la página actual
		$is_current = ($index === count($_SESSION['breadcrumbs']) - 1);
		// Muestra el enlace de la página
		if($is_current){
			echo '<span style="color: green;">' . $page . '</span>';
		}else{
			echo '<a href="' . $page . '" style="color: gray; text-decoration: none;">' . $page . '</a>';
		}
		// Agrega el separador "/" si no es la última página
		if(!$is_current){echo '<span style="color: gray;">&nbsp;/&nbsp;</span>';}
	}
	echo '</div>';
}
?>
</header>