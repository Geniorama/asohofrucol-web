<?php
$version = explode(".",phpversion());define("PHPVER",($version[0] * 10000 + $version[1] * 100 + $version[2]));

if(preg_match("/Dominio.com/i",$_SERVER["HTTP_HOST"])){
	define("MIURL","http://localhost");
	define("MIURLS","https://localhost");
	define("PATO","/basicosistema/");
	define("PATU","/basicosistema/");
}else{
	define("MIURL","http://localhost");
	define("MIURLS","https://localhost");
	define("PATO","/basicosistema/");
	define("PATU","/basicosistema/");
}

//   Varios
define("URLVIEW","Dominio.com");
define("PERFIL","usuarios");
define("ROOT_PATH",$_SERVER["DOCUMENT_ROOT"]);
define("RPP",10);
define("JQUERY","js/jquery-3.4.0.min.js");
define("LOGO","img/logo.png");
define("PATA",ROOT_PATH.PATO);
define("TEMP",PATA."73mp0r4l/");
define("IDIOMA","esco"); // para ingles: enus, para español: esco

// == VALIDADORES SEARCH CONSOLE ==
define("GOOSITEVER","4itCBIAFwAJj2eMzHRO1_rtqhWwQYhA5H3zgZy0TDvQ");
define("BING_VALIDA","281191DA4D56B0DB99DC2ED21270BAE5");
define("YANDEX_VER","c8c279d4826ca611");

// == REDES ==
define("FACEBOOK","vivaosaka");
define("INSTAGRAM","vivaosaka");
define("TWITTER","vivaosaka");
define("YOUTUBE","channel/UC0cggcP1ZyNuoopam0hz11w/featured");

//	============Google============
define("GOOGLE_ANALYTICS","UA-60740798-1");
define("GOOGLE_MAPS_API","AIzaSyCtB8BYcxLx0WZ0M4pb1CrcOkKZhvq1jbc");//AIzaSyAMzOzQGf06nKMU3Adf9Q1tUkiOfnRuaak
//  https://www.google.com/recaptcha/admin/site/
define("GOOGLE_CLAVE_SITIO","6LdxQSkUAAAAALTDysO6oeALeoTcQQQKzh_TgrIS");
define("GOOGLE_CLAVE_SECRETA","6LdxQSkUAAAAALfo0b0GAey3P_Vco_t2NKLl2ojH");
define("GOOGLE_CLAVE_SITIO_V3","6LeUCN8UAAAAAJU53h_UBDhjJ3jV1QDICFEnHIYp");
define("GOOGLE_CLAVE_SECRETA_V3","6LeUCN8UAAAAANY5XaAQMXWsRWaGG6bw6ji3uAdN");
//define("GOOGLE_APPLICATION_CREDENTIALS","./vivaencolombia-6b6cb30e4b8c.json");
//	https://developers.google.com/recaptcha/
define("ADDTHIS","");							//ADDTHIS code, compartir

// FaceBook
define("FB_PIXEL","854469175025479");
define("FB_PAGE_ID","1565016807069929");
define("FB_APP_ID", "112958333830352");
define("YOUR_SECRET", "8437e356e0c307777f91b0e411251e8e");
//define("FB_SCOPE","public_profile,email,user_birthday,user_location,user_photos");
define("FB_SCOPE","public_profile,email");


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
define("PP_NN","wYgQT7n_j7HmNluCEmnmA7pl7jw3PYIYYxqETBrY5gwweJJJTBvdRxYC_7C");
//Utilice el siguiente código personal de identidad al configurar Transferencia de datos de pago en su sitio Web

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
