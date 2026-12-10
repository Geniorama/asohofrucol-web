<?php
$version = explode(".",phpversion());define("PHPVER",($version[0] * 10000 + $version[1] * 100 + $version[2]));

if(preg_match("/dominio.com/i",$_SERVER["HTTP_HOST"])){
	define("MIURL","http://localhost");
	define("MIURLS","https://localhost");
	define("PATO","/usuarios/");
	define("PATU","/");
}else{
	define("MIURL","http://localhost");
	define("MIURLS","https://localhost");
	define("PATO","/basicosistema/usuarios/");
	define("PATU","/basicosistema/");
}

//   Varios
define("URLVIEW","Dominio.com");
define("URLURL","dominio.com");
define("PERFIL","usuarios");
define("ROOT_PATH",$_SERVER["DOCUMENT_ROOT"]);
define("RPP",10);
define("JQUERY",PATU."js/jquery-3.4.0.min.js");
define("LOGO",PATU."img/logo.png");
define("LOGOP","/basicosistema/admin/img/logop.png");
define("LOGALT","IngenioSoft");
define("PATA",ROOT_PATH.PATO);
define("TEMP",PATA."../73mp0r4l/");
define("IDIOMA","esco"); // para ingles: enus, para español: esco

//	============Google============
//	https://developers.google.com/recaptcha/
define("GOOGLE_CLAVE_SITIO","");
define("GOOGLE_CLAVE_SECRETA","");
define("GOOGLE_ANALYTICS","");						//GOGGLE Analytics
define("GOOSITEVER","");						//google-site-verification
define("FB_APP_ID","0"); 							// facebook fb:app_id
define("BING_VALIDA","");					//BING msvalidate.01
define("YANDEX_VER","");						//YANDEX verificacion
define("ADDTHIS","");							//ADDTHIS code, compartir

// Variables reutilizables
define("TITULO","Dominio.com");
define("SEOKEYWORDS","programacion, php, javascript, sistemas de informacion, crestron, redes, wi-fi, domotica, electroica");
define("SSEOKEYWORD","programacion, php, javascript, sistemas de informacion");
define("SEODESCRIPT","ingenioSoft.com es una compañia internacional que esta a la banguardia de todas las tecnologias que estan cambiando el mundo.");
define("SSEODESCRIP",", compañia internacional que esta a la banguardia de todas las tecnologias que estan cambiando el mundo.");
define("FIRMA","asdf1234");
define("YALE","4321fdsa");
$uuid = uniqid();

// Datos de PagosOnLine
define("POL_PRUEBA",1);	// Configurar el pago en modo prueba 1, para quitar el modo prueba se deja en cero 0.
define("POL_LLAVE","10a477913d0");
define("POL_ID","11400");
define("POL_MONEDA","COP");

// Datos de PayPal
define("PP_PRUEBA",1);	// Configurar el pago en modo prueba 1, para quitar el modo prueba se deja en cero 0.
define("PP_BUSINESS","jcjavier@yahoo.com");
define("PP_CURRENCY_CODE","USD");
define("PP_ALT","PayPal - La forma más segura y fácil de pagar en línea"); //PayPal - The safer, easier way to pay online
define("PP_NN","wYgQT7n_j7HmNluCEmnmA7pl7jw3JJJJYxqETBrY5gwwesHdTBvdRxYC_7C");
//Utilice el siguiente código personal de identidad al configurar Transferencia de datos de pago en su sitio Web

// FaceBook
define("FB_APP_ID", "");
define("YOUR_SECRET", "");
define("FB_SCOPE","public_profile,email,user_birthday,user_location,user_photos");

// Datos de Servidor de correo para envio de correos en general
define("MAIL_SERVER","Dominio.com");
define("MAIL_PORT","25");
define("MAIL_AUTH",1);
define("MAIL_USER","info@dominio.com");
define("MAIL_PASS","asdf1234");
define("MAIL_MAIL","info@dominio.com");
define("MAIL_NAME","Dominio.com");
define("MAIL_LOGO",PATA."/img/logo.jpg");
define("MAIL_LOGO_NAME","logo.jpg");

