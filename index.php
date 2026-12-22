<?php
error_reporting(0);
session_start();
include("config.php");
// A·AS-6: contexto ASOHOFRUCOL / FNFH y megamenú (puede redirigir: va antes de imprimir HTML)
include("inc/as-navegacion.php");

// Demo / pruebas: los enlaces guardados en la BD apuntan a producción
// (https://www.asohofrucol.com.co/...). Fuera del dominio de producción se
// reescriben a rutas relativas para no saltar a producción al navegar.
// En producción este bloque no hace nada.
if (!preg_match('/(^|\.)asohofrucol\.com\.co$/i', $_SERVER['HTTP_HOST'] ?? '')) {
	// A·AS-14: el demo queda público para la revisión del cliente; que no lo indexen.
	header('X-Robots-Tag: noindex, nofollow');
	// El patrón absorbe barras repetidas (hay rutas "dominio//<salto>/img/..." en la BD).
	ob_start(function ($html) {
		return preg_replace('#https?://(www\.)?asohofrucol\.com\.co(?:\s*/)*#i', '/', $html);
	});
}

if(isset($_GET['cto']) && $_GET['cto']=='ok'){
	require_once('admin/inc/class.phpmailer.php');
	require_once('admin/inc/class.smtp.php');
	$mail = new PHPMailer();
	if(true){//$emailSMTP
		$mail->IsSMTP();
		$mail->SMTPAuth=true;
		$mail->SMTPSecure='tls';
		$mail->Port=587;
		$mail->Host='smtp-mail.outlook.com';
		$mail->Username='no-reply@asohofrucol.com.co';
		$mail->Password='R3pl14$0h0fruc0L*';
	}else{
		$mail->IsSendmail();
	}
	$mail->SetFrom('no-reply@asohofrucol.com.co');
	//$mail->AddReplyTo("info@asohofrucol.com.co","Asohofrucol");
	$mail->AddBcc('jcjavier1978@gmail.com','Javier Cruz');			//Desarrollador, testing, comentar cuando se entrega el proyecto 
	$mail->Subject="Recepcion contacto pagina web ";
	//$mail->AltBody="To view the message, please use an HTML compatible email viewer!";
	$body = 'Información de contacto desde la pagina web<ul>';
	$notixias = 1;
	foreach($_REQUEST as $cla => $val){
		$body.='<li>'.$cla.': '.$val.'</li>';
		if($cla=='categoria'){
			if($val=='Producción, manejo fitosanitario y pos cosecha')						{$mail->AddAddress('gerencia.formulacion@asohofrucol.com.co');}
			if($val=='Certificación de Buenas Prácticas Agrícolas y predio exportador')		{$mail->AddAddress('coor.tecnico1@asohofrucol.com.co');}
			if($val=='Manejo fitosanitario')												{$mail->AddAddress('prof.agronomo1@asohofrucol.com.co');}
			if($val=='Cadenas productivas, comercialización, exportación e importaciones')	{$mail->AddAddress('prof.comercio@asohofrucol.com.co');}
			if($val=='Estadísticas del sector')												{$mail->AddAddress('prof.ejecucion@asohofrucol.com.co');$mail->AddAddress('gerencia.ejecucion@asohofrucol.com.co');}
			if($val=='Vinculación a Asohofrucol')											{$mail->AddAddress('prof.presidencia@asohofrucol.com.co');}
			if($val=='Acceso a recursos del FNFH - Formulación de proyectos')				{$mail->AddAddress('gerencia.ejecucion@asohofrucol.com.co');}
			if($val=='Recaudo o Cuota Parafiscal de Fomento Hortifrutícola')				{$mail->AddAddress('gerencia.recaudo@asohofrucol.com.co');}
			if($val=='Talento Humano')														{$mail->AddAddress('coor.thumano@asohofrucol.com.co');}
			if($val=='Eventos')																{$mail->AddAddress('aux.gremial@asohofrucol.com.co');$mail->AddAddress('prof.presidencia@asohofrucol.com.co');}
			if($val=='Contabilidad')														{$mail->AddAddress('coor.contabilidad@asohofrucol.com.co');}
			$notixias = 0;
		}
	}
	if($notixias){$mail->AddAddress('coor.comunicaciones@asohofrucol.com.co');}
	$body.='</ul>';
	$mail->MsgHTML($body);
	//$mail->AddAttachment("mailing/bg-header.jpg");
	if(!$mail->Send()){echo "Mailer Error: ".$mail->ErrorInfo;exit;}
	header("Location: /gracias");
}

if(CURRENT_FILE == 'mas_rurales.php'){include(CURRENT_FILE);exit;}

?>
<!DOCTYPE html>
<html lang="es">

<head>
<?php if (!empty($asNavBase)) { // URLs /fnfh/<página>: los recursos del sitio usan rutas relativas a la raíz ?>
  <base href="/">
<?php } ?>
<?php if (!empty($asNavCanonica)) { $asCanQs = $_GET; unset($asCanQs['entidad'], $asCanQs['vista']); ?>
  <link rel="canonical" href="https://www.asohofrucol.com.co<?php echo htmlspecialchars($asNavCanonica . ($asCanQs ? '?' . http_build_query($asCanQs) : ''), ENT_QUOTES, 'UTF-8'); ?>">
<?php } ?>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap CSS -->
  <link href="assets/css/slick.css" rel="stylesheet">
  <link href="assets/css/slick-theme.css" rel="stylesheet">
  <link href="assets/css/bootstrap.min.css" rel="stylesheet">
  <!--<link href="assets/css/estilos-internas.css" rel="stylesheet">-->
  <link href="assets/css/todos.css" rel="stylesheet">
  <link href="assets/css/st-767.css" rel="stylesheet">
  <link href="assets/css/st-768-991.css" rel="stylesheet">
  <link href="assets/css/st-992-1024.css" rel="stylesheet">
  <link href="assets/css/st-1680-2000.css" rel="stylesheet">
  <link href="assets/css/st-2001-2500.css" rel="stylesheet">
  <link href="assets/css/st-2501.css" rel="stylesheet">
  <!--<link href="assets/css/st-767-int.css" rel="stylesheet">
  <link href="assets/css/st-768-991-int.css" rel="stylesheet">-->
  <link href="assets/css/new-style.css" rel="stylesheet">
  <link href="assets/css/buttons-style.css" rel="stylesheet">
  <link rel="stylesheet" href="css/jquery-jvectormap-2.0.5.css" type="text/css" media="screen" />
  <link rel="stylesheet" href="js/select2/dist/css/select2.min.css">
  <!-- Bootstrap CSS Acordeon politicas -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://getbootstrap.com/docs/5.2/assets/css/docs.css" rel="stylesheet">
  <!-- Ajustes 2026 (va después de Bootstrap 5 para que no lo pise) -->
  <link href="assets/css/ajustes-2026.css?v=11" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js"></script>

  <script src="assets/js/jquery-3.4.1.min.js"></script>
  <script src="assets/js/jquery-migrate-1.2.1.min.js"></script>

  <script type="text/javascript" src="assets/js/pdfmake/pdfmake.min.js"></script>

  <!-- Default font (Roboto) used by pdfmake-->
  <!--
  <script type="text/javascript" src="../libs/pdfmake/vfs_fonts.js"></script>
  -->
  <!-- Chinese font used by pdfmake-->
  <!--
  <script type="text/javascript" src="../libs/pdfmake/gbsn00lp_fonts.js"></script>
  -->

  <script type="text/javascript" src="assets/js/FileSaver/FileSaver.min.js"></script>
  <script type="text/javascript" src="assets/js/js-xlsx/xlsx.core.min.js"></script>

  <!-- For IE11 support include polyfills.umd.js before you include jspdf.umd.min.js and html2canvas.min.js
  <script type="text/javascript" src="../libs/jsPDF/polyfills.umd.js"></script>
  -->
  <script type="text/javascript" src="assets/js/jsPDF/jspdf.umd.min.js"></script>
  <script src="js/jcfw.js"></script>

  <script type="text/javascript" src="assets/js/html2canvas/html2canvas.min.js"></script>
  <script type="text/javascript" src="assets/js/tableExport.js"></script>
  <script src="js/jquery-jvectormap-2.0.5.min.js"></script>
  <script src="js/jquery-jvectormap-co-merc.js"></script>
  <script src="js/select2/dist/js/select2.full.min.js"></script>
  <script src="js/chart.js/Chart.js"></script>
  <script src="https://kit.fontawesome.com/7c01b05094.js" crossorigin="anonymous"></script>
  <title>Asohofrucol</title>
  <style>
:focus {
	outline: 4px solid black !important; /* Cambia el color y estilo del contorno según tus preferencias */
}
/***
 * Gov.co (https://www.gov.co) - Gobierno de Colombia
 *  - Componente: barra accesibilidad
 *  - Version: 4.0.0
 */

/* Fuente iconografica */
@font-face {
	font-family: "govco-font";
	src: url("govco-font-icons.ttf") format("truetype");
	font-weight: normal;
	font-style: normal;
}

a {text-decoration : none !important;}
.fixed-menu {width: 100%;}
@media (min-width: 768px){
	.fixed-menu {
		position: relative;
		top: 0;
		left: 0;
		width: 100%;
		z-index: 9999;
		background-color: #fff; /* ajusta el color de fondo según tus necesidades */
		/* otros estilos que desees aplicar al menú fijo */
	}
}

/* WorkSans-SemiBold */
@font-face {font-family: 'WorkSans-Medium';src: url('../assets/fonts/Work_Sans/static/WorkSans-Medium.ttf');}

/* WorkSans-Regular */
@font-face {font-family: 'WorkSans-Regular';src: url('../assets/fonts/Work_Sans/static/WorkSans-Regular.ttf');}

/* WorkSans-SemiBold */
@font-face {font-family: 'WorkSans-SemiBold';src: url('../assets/fonts/Work_Sans/static/WorkSans-SemiBold.ttf');}

/* Montserrat-SemiBold */
@font-face {font-family: 'Montserrat-SemiBold';src: url('../assets/fonts/Montserrat/Montserrat-SemiBold.ttf');}

.content-example-barra {margin-left:auto ;margin-right: auto;}

.barra-accesibilidad-letra{width: 100%;align-items: center;text-align: center;}

.barra-accesibilidad-letra .titulo-barra-accesibilidad{color: #000;font-family: Montserrat-SemiBold;font-size: 20px;margin: 0px;}

.barra-accesibilidad-letra .descripcion-barra-accesibilidad{color: #4B4B4B;font-family: WorkSans-Regular;font-size: 16px;margin: 0px;}

.barra-accesibilidad-govco {
	height: 143px;
	width: 48px;
	position: fixed;
	right: 0;
	top: 35%;
	background-color: #19A31A !important;
	border-radius: 10px 0px 0px 10px;
	opacity: 1;
	padding-left: 0px;
	padding-right: 0px;
	padding-top: 12px;
	padding-bottom: 20px;
	align-items: center;
	z-index: 9999; /* Valor alto para asegurar su posición */
}

.barra-accesibilidad-govco button {line-height: inherit;}

.barra-accesibilidad-govco .icon-contraste {
	background: #19A31A;
	width: 48px;
	height: 40px;
	border: none;
	outline: none;
	text-decoration: none;
}

@media screen and (max-width: 767px){
	.barra-accesibilidad-govco {
		display: flex;
		position: fixed;
		bottom: 0;
		top: unset;
		width: 100%;
		height: auto;
		padding-top: 10px;
		padding-bottom: 10px;
		flex-direction: row;
		justify-content: center;
		border-radius: 0;
		align-items: center;
	}
	.barra-accesibilidad-govco button {margin-left: 5px;margin-right: 5px;}
	.barra-accesibilidad-letra .descripcion-barra-accesibilidad {display: none;}
}

.barra-accesibilidad-govco .icon-contraste::after {
	background: #fff;
	content: "\e803";
	font-family: "govco-font";
	height: 24px;
	width: 24px;
	color: #000;
	padding-left: 4px;
	padding-right: 4px;
	padding-top: 4px;
	padding-bottom: 4px;
	border-radius: 5px;
	opacity: 1;
	position:relative;
}

.barra-accesibilidad-govco #titlecontraste {
	text-align: left;
	position: absolute;
	background: #19A31A;
	color: #fff;
	line-height: normal !important;
	font-family: WorkSans-Medium !important;
	font-size: 14px;
	margin-top: -8px;
	opacity: 0;
	width: 172px;
	height: 40px;
	border-radius: 10px 0px 0px 10px;
	padding-left: 10px;
	padding-right: 10px;
	padding-top: 10px;
	padding-bottom: 12px;
}

.barra-accesibilidad-govco  button:hover #titlecontraste{
	opacity: 1;
	visibility: visible;
	margin-left: -135px;
}

.icon-contraste:hover::after  {
  background: #fff;
  content: "\e803";
  font-family: "govco-font";
  height: 24px;
  width: 24px;
  color: #000;
  padding-left: 4px;
  padding-right: 4px;
  padding-top: 4px;
  padding-bottom: 4px;
  border-radius: 5px;
  opacity: 1;
  position:relative;
}

.icon-contraste:focus #titlecontraste {
	font-family: WorkSans-Medium !important;
	opacity: 1;
	line-height: normal!important;
	visibility: visible;
	margin-left: -136px;
	outline: 2px solid #000;
	outline-offset: 2px;
  }

.icon-contraste:focus::after  {
	background: #fff;
	content: "\e803";
	font-family: "govco-font";
	height: 24px;
	width: 24px;
	color: #000;
	padding-left: 4px;
	padding-right: 4px;
	padding-top: 4px;
	padding-bottom: 4px;
	border-radius: 5px;
	opacity: 1;
	position:relative;
}

.barra-accesibilidad-govco .icon-reducir {
	background: #19A31A;
	text-align: center;
	width: 48px;
	height: 40px;
	border: none;
	outline: none;
	text-decoration: none;
}

.barra-accesibilidad-govco .icon-reducir::after {
	background: #fff;
	content: "\ec2a";
	font-family: "govco-font";
	line-height: 0;
	height: 24px;
	width: 24px;
	color: #000;
	padding-left: 4px;
	padding-right: 4px;
	padding-top: 4px;
	padding-bottom: 4px;
	border-radius: 5px;
	opacity: 1;
	position:relative;
}

.barra-accesibilidad-govco #titledisminuir {
	text-align: left;
	position: absolute;
	background: #19A31A;
	color: #fff;
	line-height: normal !important;
	font-family: WorkSans-Medium !important;
	font-size: 14px;
	margin-top: -8px;
	opacity: 0;
	width: 172px;
	height: 40px;
	border-radius: 10px 0 0 10px;
	padding-left: 10px;
	padding-right: 10px;
	padding-top: 10px;
	padding-bottom: 12px;
}

.barra-accesibilidad-govco button:hover #titledisminuir {
	opacity: 1;
	visibility: visible;
	margin-left: -135px;
}

.icon-reducir:hover::after {
	background: #fff;
	content: "\ec2a";
	font-family: "govco-font";
	line-height: 0;
	height: 24px;
	width: 24px;
	color: #000;
	padding-left: 4px;
	padding-right: 4px;
	padding-top: 4px;
	padding-bottom: 4px;
	border-radius: 5px;
	opacity: 1;
	position:relative;
}

.icon-reducir:focus #titledisminuir {
	font-family: WorkSans-Medium !important;
	opacity: 1;
	line-height: normal!important;
	visibility: visible;
	margin-left: -136px;
	outline: 2px solid #000;
	outline-offset: 2px;
}

.icon-reducir:focus::after  {
	background: #fff;
	content: "\ec2a";
	font-family: "govco-font";
	line-height: 0;
	height: 24px;
	width: 24px;
	color: #000;
	padding-left: 4px;
	padding-right: 4px;
	padding-top: 4px;
	padding-bottom: 4px;
	border-radius: 5px;
	opacity: 1;
	position:relative;
}

.barra-accesibilidad-govco .icon-aumentar {
	background: #19A31A;
	text-align: center;
	width: 48px;
	height: 40px;
	border: none;
	outline: none;
	text-decoration: none;
}
.barra-accesibilidad-govco .icon-restaurar {
	background: #19A31A;
	text-align: center;
	width: 48px;
	height: 40px;
	border: none;
	outline: none;
	text-decoration: none;
}

.barra-accesibilidad-govco .icon-aumentar::after {
	background: #fff;
	content: "\ec29";
	font-family: "govco-font";
	line-height: 0;
	height: 24px;
	width: 24px;
	color: #000;
	padding-left: 4px;
	padding-right: 4px;
	padding-top: 4px;
	padding-bottom: 4px;
	border-radius: 5px;
	opacity: 1;
	position:relative;
}

.barra-accesibilidad-govco .icon-restaurar::after {
	background: #fff;
	content: "\E96D";
	font-family: "govco-font";
	line-height: 0;
	height: 24px;
	width: 24px;
	color: #000;
	padding-left: 4px;
	padding-right: 4px;
	padding-top: 4px;
	padding-bottom: 4px;
	border-radius: 5px;
	opacity: 1;
	position:relative;
}

.barra-accesibilidad-govco #titleaumentar {
	text-align: left;
	position: absolute;
	background: #19A31A;
	color: #fff;
	line-height: normal !important;
	font-family: WorkSans-Medium !important;
	font-size: 14px;
	margin-top: -8px;
	opacity: 0;
	width: 172px;
	height: 40px;
	border-radius: 10px 0 0 10px;
	padding-left: 10px;
	padding-right: 10px;
	padding-top: 10px;
	padding-bottom: 12px;
}

.barra-accesibilidad-govco #titlerestaurar {
	text-align: left;
	position: absolute;
	background: #19A31A;
	color: #fff;
	line-height: normal !important;
	font-family: WorkSans-Medium !important;
	font-size: 14px;
	margin-top: -8px;
	opacity: 0;
	width: 172px;
	height: 40px;
	border-radius: 10px 0 0 10px;
	padding-left: 10px;
	padding-right: 10px;
	padding-top: 10px;
	padding-bottom: 12px;
}

.barra-accesibilidad-govco button:hover #titleaumentar {
	opacity: 1;
	visibility: visible;
	margin-left: -135px;
}

.barra-accesibilidad-govco button:hover #titlerestaurar {
	opacity: 1;
	visibility: visible;
	margin-left: -135px;
}

.icon-aumentar:hover::after {
	background: #fff;
	content: "\ec29";
	font-family: "govco-font";
	line-height: 0;
	height: 24px;
	width: 24px;
	color: #000;
	padding-left: 4px;
	padding-right: 4px;
	padding-top: 4px;
	padding-bottom: 4px;
	border-radius: 5px;
	opacity: 1;
	position:relative;
}
.icon-restaurar:hover::after  {
	background: #fff;
	content: "\E96D";
	font-family: "govco-font";
	line-height: 0;
	height: 24px;
	width: 24px;
	color: #000;
	padding-left: 4px;
	padding-right: 4px;
	padding-top: 4px;
	padding-bottom: 4px;
	border-radius: 5px;
	opacity: 1;
	position:relative;
}

.icon-aumentar:focus #titleaumentar {
	font-family: WorkSans-Medium !important;
	opacity: 1;
	line-height: normal!important;
	visibility: visible;
	margin-left: -136px;
	outline: 2px solid #000;
	outline-offset: 2px;
}

.icon-restaurar:focus #titlerestaurar {
	font-family: WorkSans-Medium !important;
	opacity: 1;
	line-height: normal!important;
	visibility: visible;
	margin-left: -136px;
	outline: 2px solid #000;
	outline-offset: 2px;
}

.icon-aumentar:focus::after  {
	background: #fff;
	content: "\ec29";
	font-family: "govco-font";
	line-height: 0;
	height: 24px;
	width: 24px;
	color: #000;
	padding-left: 4px;
	padding-right: 4px;
	padding-top: 4px;
	padding-bottom: 4px;
	border-radius: 5px;
	opacity: 1;
	position:relative;
}

.icon-restaurar:focus::after  {
	background: #fff;
	content: "\E96D";
	font-family: "govco-font";
	line-height: 0;
	height: 24px;
	width: 24px;
	color: #000;
	padding-left: 4px;
	padding-right: 4px;
	padding-top: 4px;
	padding-bottom: 4px;
	border-radius: 5px;
	opacity: 1;
	position:relative;
}

.active-barra-accesibilidad-govco {
	background-color: #19A31A !important;
}

.active-barra-accesibilidad-govco.icon-aumentar::after {
	background: #fff;
	content: "\ec29";
	font-family: "govco-font";
	line-height: 0;
	height: 24px;
	width: 24px;
	color: #000;
	padding-left: 4px;
	padding-right: 4px;
	padding-top: 4px;
	padding-bottom: 4px;
	border-radius: 5px;
	opacity: 1;
	position:relative;
}

.active-barra-accesibilidad-govco.icon-restaurar::after {
	background: #fff;
	content: "\E96D";
	font-family: "govco-font";
	line-height: 0;
	height: 24px;
	width: 24px;
	color: #000;
	padding-left: 4px;
	padding-right: 4px;
	padding-top: 4px;
	padding-bottom: 4px;
	border-radius: 5px;
	opacity: 1;
	position:relative;
}

.active-barra-accesibilidad-govco.icon-reducir::after {
	background: #fff;
	content: "\ec2a";
	font-family: "govco-font";
	line-height: 0;
	height: 24px;
	width: 24px;
	color: #000;
	padding-left: 4px;
	padding-right: 4px;
	padding-top: 4px;
	padding-bottom: 4px;
	border-radius: 5px;
	opacity: 1;
	position:relative;
}

.active-barra-accesibilidad-govco.icon-contraste::after {
	background: #fff;
	content: "\e803";
	font-family: "govco-font";
	height: 24px;
	width: 24px;
	color: #000;
	padding-left: 4px;
	padding-right: 4px;
	padding-top: 4px;
	padding-bottom: 4px;
	border-radius: 5px;
	opacity: 1;
	position:relative;
}

.modo_oscuro-govco {
	width: 100%;
	font-weight: bold;
	text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
	background-color: #000;
	color: #fff;
	filter: invert(100%); /* Invierte los colores de las imágenes */
}

.modo_claro-govco {
	width: 100%;
	background-color: #fff;
}

.modo_claro-govco  .titulo-barra-accesibilidad{
	color: #000;
	font-family: Montserrat-SemiBold;
	font-size: 20px;
	margin: 0px;
}

.modo_claro-govco  .descripcion-barra-accesibilidad{
	color: #4B4B4B;
	font-family: WorkSans-Regular;
	font-size: 16px;
	margin: 0px;
}

.select2-results__message {color: red !important;}

.breadcrumb {
	background-color: #eaeef0;
	font-weight: 500;
	padding: 12px;
	overflow: hidden; /* Añadido */
	white-space: nowrap; /* Añadido */
}

@media screen and (max-width: 768px){
	.breadcrumb {margin-top: 55px;}
}
.hover-effect {position: relative;}

.hover-effect:before {
	content: "";
	display: none;
	position: absolute;
	/*top: -100px;*/
	top: 25px;
	left: 50%;
	transform: translateX(-50%);
	width: 100px;
	height: 100px;
	background-image: url(Quienes-Somos.gif);
	background-repeat: no-repeat;
	background-size: cover;
	background-position: center center; /* Ajusta la posición del fondo */
	border: 3px solid white;
	border-radius: 50%;
	box-sizing: border-box;
	padding: 5px; /* Espacio adicional dentro del círculo */
	z-index: 9999;
}

.hover-effect:hover:before {display: block;}

.hover-effect2 {position: relative;}

.hover-effect2:before {
	content: "";
	display: none;
	position: absolute;
	top: 25px;
	left: 50%;
	transform: translateX(-50%);
	width: 100px;
	height: 100px;
	background-image: url(Proyectos.gif);
	background-repeat: no-repeat;
	background-size: cover;
	background-position: center center; /* Ajusta la posición del fondo */
	border: 3px solid white;
	border-radius: 50%;
	box-sizing: border-box;
	padding: 5px; /* Espacio adicional dentro del círculo */
	z-index: 9999;
}

.hover-effect2:hover:before {display: block;}

.hover-effect3 {position: relative;}

.hover-effect3:before {
	content: "";
	display: none;
	position: absolute;
	top: 25px;
	left: 50%;
	transform: translateX(-50%);
	width: 100px;
	height: 100px;
	background-image: url(PNFH.gif);
	background-repeat: no-repeat;
	background-size: cover;
	background-position: center center; /* Ajusta la posición del fondo */
	border: 3px solid white;
	border-radius: 50%;
	box-sizing: border-box;
	padding: 5px; /* Espacio adicional dentro del círculo */
	z-index: 9999;
}

.hover-effect3:hover:before {display: block;}

.hover-effect4 {position: relative;}

.hover-effect4:before {
	content: "";
	display: none;
	position: absolute;
	top: 25px;
	left: 50%;
	transform: translateX(-50%);
	width: 100px;
	height: 100px;
	background-image: url(FNFH.gif);
	background-repeat: no-repeat;
	background-size: cover;
	background-position: center center; /* Ajusta la posición del fondo */
	border: 3px solid white;
	border-radius: 50%;
	box-sizing: border-box;
	padding: 5px; /* Espacio adicional dentro del círculo */
	z-index: 9999;
}

.hover-effect4:hover:before {display: block;}

.hover-effect5 {position: relative;}

.hover-effect5:before {
	content: "";
	display: none;
	position: absolute;
	top: 25px;
	left: 50%;
	transform: translateX(-50%);
	width: 100px;
	height: 100px;
	background-image: url(Ley-de-transparencia.gif);
	background-repeat: no-repeat;
	background-size: cover;
	background-position: center center; /* Ajusta la posición del fondo */
	border: 3px solid white;
	border-radius: 50%;
	box-sizing: border-box;
	padding: 5px; /* Espacio adicional dentro del círculo */
	z-index: 9999;
}

.hover-effect5:hover:before {display: block;}

.hover-effect6 {position: relative;}

.hover-effect6:before {
	content: "";
	display: none;
	position: absolute;
	top: 25px;
	left: 50%;
	transform: translateX(-50%);
	width: 100px;
	height: 100px;
	background-image: url(Recaudo.gif);
	background-repeat: no-repeat;
	background-size: cover;
	background-position: center center; /* Ajusta la posición del fondo */
	border: 3px solid white;
	border-radius: 50%;
	box-sizing: border-box;
	padding: 5px; /* Espacio adicional dentro del círculo */
	z-index: 9999;
}

.hover-effect6:hover:before {display: block;}

@media (max-width: 768px){
	#gif-container {display: block !important;margin: 0 auto;}
}

/* Estilos adicionales */
#gif-container img {
	width: 100%;
	height: 100%;
	border-radius: 50%;
}
.invalido {
	border: solid 1px red !important;
}

/* Página estadisticas */
    .estadisticas-ancle-btn{
      display:  flex;
      justify-content: center;
      align-items: center;
      background-color: #77c324;
      padding: 20px 30px;
      width: 100%;
    }

    .estadisticas-ancle-btn:hover{
      background-color: #FFFFFF;
    }

    .estadisticas-ancle-btn:hover a{
      color: #77c324 !important;
    }

    .placeholder-power-bi{
      width: 100%;
      height: auto;
      aspect-ratio: 16/9;
      background-color: #CCC;
    }

    .placeholder-power-bi iframe {
      width: 100%;
      height: 100%;
      border: none;
      background-color: #CCC;
      aspect-ratio: 16/9;
    }

    :root{
      --as-yellow: #ffb000;
      --as-blue: #5e98ff;
      --as-green: #77c324;
      --as-purple: #8c6dff;
    }

    /* Pagina Somos agricultura */
    .as-card-article__box-image{
      border-bottom: 6px solid; 
    }

    .as-card-article.yellow{
      .as-card-article__box-image{
        border-color: var(--as-yellow);
      }

      .as-card-article__heading__title{
        color: var(--as-yellow);
      }

      .btn-arrow-amarillo a:before{
        background-color: var(--as-yellow);
      }
    }

    .as-card-article.blue{
      .as-card-article__box-image{
        border-color: var(--as-blue);
      }

      .as-card-article__heading__title{
        color: var(--as-blue);
      }

      .btn-arrow-azul a:before{
        background-color: var(--as-blue);
      }
    }

    .as-card-article.green{
      .as-card-article__box-image{
        border-color: var(--as-green);
      }

      .as-card-article__heading__title{
        color: var(--as-green);
      }

      .btn-arrow-verde a:before{
        background-color: var(--as-green);
      }
    }

    .as-card-article.purple{
      .as-card-article__box-image{
        border-color: var(--as-purple);
      }

      .as-card-article__heading__title{
        color: var(--as-purple);
      }
    }

    .as-card-article__body__list li{
      margin-bottom: 15px;
    }

    .as-car-bioinsumos a:hover{
      opacity: .5;
    }

    .as-car-bioinsumos img{
      width: 100% !important;
    }

    .as-arrow{
      background: none;
      border: none;
      width: 50px;
      height: 50px;
      z-index: 2;
      position: absolute;
      top: calc(50% - 50px);
    }

    .as-arrow:hover{
      opacity: .5;
    }

    .as-arrow.slick-disabled{
      opacity: 0;
    }

    .as-arrow svg{
      width: 3em;
      height: 3em;
    }

    .as-arrow svg path{
      fill: #707070;
    }

    .as-next-arrow{
      right: -70px;
    }

    .as-prev-arrow{
      left: -70px;
    }

    .as-btn:hover{
      opacity: .5;
    }
    
    .as-list-green{
      list-style: disc;
      color: #717e86;
      line-height: 2em;
      li::marker{
        color: var(--as-green);
      }
    }

    .as-dots{
      width: 100%;
      display: flex;
      gap: 10px;
      z-index: 2;
      /* margin-bottom: 20px; */
      margin-top: 30px;
      justify-content: center;
      align-items: center;
      padding: 0;
      .slick-active{
        button{
          opacity: .5;
        }
      }
      button{
        background: none;
        border: none;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background-color: #ccc;
        color: #ccc;
      }
      button:hover{
        opacity: .5;
      }
    }

    @media screen and (max-width: 768px) {
      .as-next-arrow{
        right: -40px;
      }
      .as-prev-arrow{
        left: -40px;
      }
      
    }

    html, body{
      overflow-x: hidden;
    }
</style>
<!-- Ajustes medianos 2026: va al final para ganar sobre Bootstrap 5 del CDN -->
<link href="assets/css/ajustes-medianos.css?v=11" rel="stylesheet">
<!-- A·AS-6: encabezado y megamenú diferenciado -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="assets/css/megamenu.css?v=10" rel="stylesheet">
<link href="assets/css/footer.css?v=4" rel="stylesheet">
<?php
// G08: colores editables desde el CMS (tabla "colores", ver sql/2026-12-colores-cms.sql).
// Si la tabla aún no existe o un valor no es un color válido, se usan los colores originales del CSS.
$asColores = @$db->Execute("SELECT clave, valor FROM colores WHERE estado=1");
if ($asColores && !$asColores->EOF) {
	$asVars = '';
	while (!$asColores->EOF) {
		$asClave = preg_replace('/[^a-z0-9\-]/', '', strtolower($asColores->fields['clave']));
		$asValor = trim($asColores->fields['valor']);
		if ($asClave !== '' && preg_match('/^#[0-9a-fA-F]{6}$/', $asValor)) {
			$asVars .= '--as-color-' . $asClave . ':' . $asValor . ';';
		}
		$asColores->MoveNext();
	}
	if ($asVars !== '') echo '<style>:root{' . $asVars . '}</style>' . "\n";
}
?>
</head>
<body class="pagina-<?php echo htmlspecialchars(basename(CURRENT_FILE, '.php')); ?><?php if (isset($asVars) && strpos($asVars, '--as-color-eventos:') !== false) echo ' as-color-eventos-activo'; ?>">
<div class="barra-accesibilidad-govco" id="barrarxid">
	<button id="botoncontraste" class="icon-contraste" onclick="cambiarContexto()"><span id="titlecontraste">Contraste</span></button>
	<button id="botonaumentar" class="icon-aumentar" onclick="aumentarTamanio('aumentar')"><span id="titleaumentar">Aumentar letra</span></button>
	<button id="botonrestaurar" class="icon-restaurar" onclick="restaurarTamanio()"><span id="titlerestaurar">Restaurar letra</span></button>
	<button id="botondisminuir" class="icon-reducir" onclick="disminuirTamanio('disminuir')"><span id="titledisminuir">Reducir letra</span></button>
</div>
<?php
if(CURRENT_FILE == 'menu.php'){
	include(CURRENT_FILE);
}else{
	include("header.php");
	include(CURRENT_FILE);
	include("footer.php");
}
?>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/slick.min.js"></script>
<script src="assets/js/carruseles.js"></script>
<script src="assets/js/main.js"></script>
<script src="assets/js/new-main.js"></script>
<script src="assets/js/megamenu.js?v=6"></script>
<?php if (!empty($asNavBase)) { ?>
<script>
// Con <base href="/"> los enlaces "#ancla" apuntarían al inicio: se quedan en la página actual.
document.addEventListener('click', function (e) {
	if (e.defaultPrevented || !e.target.closest) return;
	var a = e.target.closest('a[href^="#"]');
	if (!a || (a.target && a.target !== '_self')) return;
	e.preventDefault();
	var h = a.getAttribute('href');
	if (h.length > 1) location.hash = h;
});
</script>
<?php } ?>
<script>
document.addEventListener("keyup", detectTabKey);

function detectTabKey(e){
	if(e.keyCode == 9){
		if(document.getElementById("botoncontraste").classList.contains("active-barra-accesibilidad-govco")){
			document.getElementById("botoncontraste").classList.toggle("active-barra-accesibilidad-govco");
		}
		if(document.getElementById("botonaumentar").classList.contains("active-barra-accesibilidad-govco")){
			document.getElementById("botonaumentar").classList.toggle("active-barra-accesibilidad-govco");
		}
		if(document.getElementById("botondisminuir").classList.contains("active-barra-accesibilidad-govco")){
			document.getElementById("botondisminuir").classList.toggle("active-barra-accesibilidad-govco");
		}
	}
}

function cambiarContexto(){
	var botoncontraste = document.getElementById("botoncontraste");
	var botonaumentar = document.getElementById("botonaumentar");
	var botondisminuir = document.getElementById("botondisminuir");
	if(!botoncontraste.classList.contains("active-barra-accesibilidad-govco")){
		botoncontraste.classList.toggle("active-barra-accesibilidad-govco");
		document.getElementById("titleaumentar").style.display="";
		document.getElementById("titledisminuir").style.display="";
		document.getElementById("titlecontraste").style.display="none";
	}
	if(botondisminuir.classList.contains("active-barra-accesibilidad-govco")){botondisminuir.classList.remove("active-barra-accesibilidad-govco");}
	if(botonaumentar.classList.contains("active-barra-accesibilidad-govco")){botonaumentar.classList.remove("active-barra-accesibilidad-govco");}
	if($("html").hasClass("modo_oscuro-govco")){
		$("html").removeClass("modo_oscuro-govco");
		$("html").addClass("modo_claro-govco");
	}else{
		$("html").removeClass("modo_claro-govco");
		$("html").addClass("modo_oscuro-govco");
	}
}

function disminuirTamanio(operador){
	var botoncontraste = document.getElementById("botoncontraste");
	var botonaumentar = document.getElementById("botonaumentar");
	var botondisminuir = document.getElementById("botondisminuir");
	if(!botondisminuir.classList.contains("active-barra-accesibilidad-govco")){
		botondisminuir.classList.toggle("active-barra-accesibilidad-govco");
		document.getElementById("titleaumentar").style.display="";
		document.getElementById("titledisminuir").style.display="none";
		document.getElementById("titlecontraste").style.display="";
	}
	if(botonaumentar.classList.contains("active-barra-accesibilidad-govco")){botonaumentar.classList.remove("active-barra-accesibilidad-govco");}
	if(botoncontraste.classList.contains("active-barra-accesibilidad-govco")){botoncontraste.classList.remove("active-barra-accesibilidad-govco");}
	var div1 = document.body;
	var texto = div1.getElementsByTagName("p");
	for(let element of texto){
		const total = tamanioElemento(element);
		const nuevoTamanio = (operador === 'aumentar' ? (total + 1) : (total - 1)) + 'px';
		element.style.fontSize = nuevoTamanio;
	}
	var texto = div1.getElementsByTagName("span");
	for(let element of texto){
		const total = tamanioElemento(element);
		const nuevoTamanio = (operador === 'aumentar' ? (total + 1) : (total - 1)) + 'px';
		element.style.fontSize = nuevoTamanio;
	}
	var texto = div1.getElementsByTagName("h1");
	for(let element of texto){
		const total = tamanioElemento(element);
		const nuevoTamanio = (operador === 'aumentar' ? (total + 1) : (total - 1)) + 'px';
		element.style.fontSize = nuevoTamanio;
	}
	var texto = div1.getElementsByTagName("h2");
	for(let element of texto){
		const total = tamanioElemento(element);
		const nuevoTamanio = (operador === 'aumentar' ? (total + 1) : (total - 1)) + 'px';
		element.style.fontSize = nuevoTamanio;
	}
	var texto = div1.getElementsByTagName("h3");
	for(let element of texto){
		const total = tamanioElemento(element);
		const nuevoTamanio = (operador === 'aumentar' ? (total + 1) : (total - 1)) + 'px';
		element.style.fontSize = nuevoTamanio;
	}
	var texto = div1.getElementsByTagName("h4");
	for(let element of texto){
		const total = tamanioElemento(element);
		const nuevoTamanio = (operador === 'aumentar' ? (total + 1) : (total - 1)) + 'px';
		element.style.fontSize = nuevoTamanio;
	}
	var texto = div1.getElementsByTagName("strong");
	for(let element of texto){
		const total = tamanioElemento(element);
		const nuevoTamanio = (operador === 'aumentar' ? (total + 1) : (total - 1)) + 'px';
		element.style.fontSize = nuevoTamanio;
	}
	var texto = div1.getElementsByTagName("a");
	for(let element of texto){
		const total = tamanioElemento(element);
		const nuevoTamanio = (operador === 'aumentar' ? (total + 1) : (total - 1)) + 'px';
		element.style.fontSize = nuevoTamanio;
	}
	var texto = div1.getElementsByTagName("li");
	for(let element of texto){
		const total = tamanioElemento(element);
		const nuevoTamanio = (operador === 'aumentar' ? (total + 1) : (total - 1)) + 'px';
		element.style.fontSize = nuevoTamanio;
	}
}

function aumentando(x){
	var t=tamanioElemento(x)+1;if(t<65){x.style.fontSize = t.toString()+'px';}
}
function aumentarTamanio(operador){
	var botoncontraste = document.getElementById("botoncontraste");
	var botonaumentar = document.getElementById("botonaumentar");
	var botondisminuir = document.getElementById("botondisminuir");
	if(!botonaumentar.classList.contains("active-barra-accesibilidad-govco")){
		botonaumentar.classList.toggle("active-barra-accesibilidad-govco");
		document.getElementById("titleaumentar").style.display="none";
		document.getElementById("titledisminuir").style.display="";
		document.getElementById("titlecontraste").style.display="";
	}
	if(botondisminuir.classList.contains("active-barra-accesibilidad-govco")){botondisminuir.classList.remove("active-barra-accesibilidad-govco");}
	if(botoncontraste.classList.contains("active-barra-accesibilidad-govco")){botoncontraste.classList.remove("active-barra-accesibilidad-govco");}
	var tx2 = document.getElementsByTagName("span");	for(var ee2 of tx2){aumentando(ee2);}
	var tx3 = document.getElementsByTagName("h1");		for(var ee3 of tx3){aumentando(ee3);}
	var tx4 = document.getElementsByTagName("h2");		for(var ee4 of tx4){aumentando(ee4);}
	var tx5 = document.getElementsByTagName("h3");		for(var ee5 of tx5){aumentando(ee5);}
	var tx6 = document.getElementsByTagName("h4");		for(var ee6 of tx6){aumentando(ee6);}
	var tx7 = document.getElementsByTagName("strong");	for(var ee7 of tx7){aumentando(ee7);}
	var tx8 = document.getElementsByTagName("a");		for(var ee8 of tx8){aumentando(ee8);}
	var tx9 = document.getElementsByTagName("li");		for(var ee9 of tx9){aumentando(ee9);}
	var tx1 = document.getElementsByTagName("p");		for(var ee1 of tx1){aumentando(ee1);}
}

function restaurarTamanio(){
	var botoncontraste = document.getElementById("botoncontraste");
	var botonaumentar = document.getElementById("botonaumentar");
	var botondisminuir = document.getElementById("botondisminuir");
	if(botondisminuir.classList.contains("active-barra-accesibilidad-govco")){botondisminuir.classList.remove("active-barra-accesibilidad-govco");}
	if(botonaumentar.classList.contains("active-barra-accesibilidad-govco")){botonaumentar.classList.remove("active-barra-accesibilidad-govco"); }
	if(botoncontraste.classList.contains("active-barra-accesibilidad-govco")){botoncontraste.classList.remove("active-barra-accesibilidad-govco");}
	var texto1 = document.getElementsByTagName("p");		for(let ee of texto1){ee.style.fontSize = '';}
	var texto2 = document.getElementsByTagName("span");		for(let ee of texto2){ee.style.fontSize = '';}
	var texto3 = document.getElementsByTagName("h1");		for(let ee of texto3){ee.style.fontSize = '';}
	var texto4 = document.getElementsByTagName("h2");		for(let ee of texto4){ee.style.fontSize = '';}
	var texto5 = document.getElementsByTagName("h3");		for(let ee of texto5){ee.style.fontSize = '';}
	var texto6 = document.getElementsByTagName("h4");		for(let ee of texto6){ee.style.fontSize = '';}
	var texto7 = document.getElementsByTagName("strong");	for(let ee of texto7){ee.style.fontSize = '';}
	var texto8 = document.getElementsByTagName("a");		for(let ee of texto8){ee.style.fontSize = '';}
	var texto9 = document.getElementsByTagName("li");		for(let ee of texto9){ee.style.fontSize = '';}
}

function tamanioElemento(element){
	var tamanioParrafo = window.getComputedStyle(element,null).getPropertyValue('font-size');
	return parseFloat(tamanioParrafo);
}
</script>
</body>
</html>
