<?php
if(preg_match("/dominio.com/i",$_SERVER["HTTP_HOST"])){
	define("MIURL","http://www.dominio.com");
	define("MIURLS","https://www.dominio.com");
	define("PATO","/admin/");
	define("PATU","/");
}else{
	define("MIURL","http://localhost");
	define("MIURLS","https://localhost");
	define("PATO","/admin/");
	define("PATU","/");
}

//   Varios
define("URLVIEW","Asohofrucol.com");
define("URLURL","Asohofrucol.com");
define("PERFIL","admin");
define("ROOT_PATH",$_SERVER["DOCUMENT_ROOT"]);
define("RPP",10);
//define("JQUERY","js/jquery-3.3.1.min.js");
define("JQUERY","js/jquery-3.4.0.min.js");
define("LOGO","img/logo.png");
define("LOGOP",PATO."img/logop.png");
define("LOGALT","IngenioSoft");
define("PATA",ROOT_PATH.PATO);
define("TEMP",PATA."../73mp0r4l/");
define("IDIOMA","esco"); // para ingles: enus
define("PPUBLICO","usuarios"); // Perfil Publico

// == VALIDADORES SEARCH CONSOLE ==
define("GOOSITEVER","");
define("BING_VALIDA","");
define("YANDEX_VER","");

// == REDES ==
define("FACEBOOK","vivaosaka");
define("INSTAGRAM","vivaosaka");
define("TWITTER","vivaosaka");
define("YOUTUBE","channel/UC0cggcP1ZyNuoopam0hz11w/featured");

//	============Google============
define("GOOGLE_ANALYTICS","UA-60740798-1");
define("GOOGLE_MAPS_API","");//
//  https://www.google.com/recaptcha/admin/site/
define("GOOGLE_CLAVE_SITIO","");
define("GOOGLE_CLAVE_SECRETA","");
define("GOOGLE_CLAVE_SITIO_V3","");
define("GOOGLE_CLAVE_SECRETA_V3","");
//define("GOOGLE_APPLICATION_CREDENTIALS","./vivaencolombia-6b6cb30e4b8c.json");
//	https://developers.google.com/recaptcha/
define("ADDTHIS","");							//ADDTHIS code, compartir

// FaceBook
define("FB_PIXEL","");
define("FB_PAGE_ID","");
define("FB_APP_ID","");
define("YOUR_SECRET","");
//define("FB_SCOPE","public_profile,email,user_birthday,user_location,user_photos");
define("FB_SCOPE","public_profile,email");


// Variables reutilizables
define("TITULO","Dominio.com");
define("SEOKEYWORDS","programacion, php, javascript, sistemas de informacion, crestron, redes, wi-fi, domotica, electroica");
define("SSEOKEYWORD","programacion, php, javascript, sistemas de informacion");
define("SEODESCRIPT","ingenioSoft.com es una compañia internacional que esta a la banguardia de todas las tecnologias que estan cambiando el mundo.");
define("SSEODESCRIP",", compañia internacional que esta a la banguardia de todas las tecnologias que estan cambiando el mundo.");
define("MONEDA","COP");
define("NOMMON","Pesos");
define("TRM",3000);
define("FIRMA","asdf1234");
define("YALE","4321fdsa");

// Datos de Servidor de correo para envio de correos en general
define("MAIL_SERVER","dominio.com");
define("MAIL_PORT","25");
define("MAIL_AUTH",true);
define("MAIL_USER","info@dominio.com");
define("MAIL_PASS","asdf1234");
define("MAIL_MAIL","info@dominio.com");
define("MAIL_NAME","dominio.com");
define("MAIL_LOGO",PATU."/img/logo.jpg");
define("MAIL_LOGO_NAME","logo.jpg");

define("JCFWV","3.0.1");
