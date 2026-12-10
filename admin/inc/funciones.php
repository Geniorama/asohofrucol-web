<?php
// Necesita db y config
function __($a){
	/*  //Posible funcion de traducion de textos
		include_once('inc/googletranslate.php');
		$tradu = new GoogleTranslate();
		$a = $tradu->translate('en','es',$a);
	*/
	return $a;
}
function mayus($t){
	$t = strtoupper($t);
	$letras1 = array("á", "é", "í", "ó", "ú", "ñ", "à", "è", "ì", "ò", "ù");
	$letras2 = array("Á", "É", "Í", "Ó", "Ù", "Ñ", "Á", "É", "Í", "Ó", "Ù");
	$t = str_replace($letras1, $letras2, $t);
	return $t;
}
function minus($t){
	$t = strtolower($t);
	$letras1 = array("Á", "É", "Í", "Ó", "Ù", "Ñ", "Á", "É", "Í", "Ó", "Ù");
	$letras2 = array("á", "é", "í", "ó", "ú", "ñ", "à", "è", "ì", "ò", "ù");
	$t = str_replace($letras1, $letras2, $t);
	return $t;
}
function urlliza($cadena){
	$cadena=str_replace(' ','-',trim(ucwords(strtolower(normaliza($cadena)))));
	return $cadena;
}
function normaliza($cadena){
	//if(!is_unicode($cadena))$cadena=utf8_encode($cadena);
	$cadena=str_replace(array('á','à','ä','â','ª','Á','À','Â','Ä'),array('a','a','a','a','a','a','a','a','a'),$cadena);
	$cadena=str_replace(array('é','è','ë','ê','É','È','Ê','Ë'),array('e','e','e','e','e','e','e','e'),$cadena);
	$cadena=str_replace(array('í','ì','ï','î','Í','Ì','Ï','Î'),array('i','i','i','i','i','i','i','i'),$cadena);
	$cadena=str_replace(array('ó','ò','ö','ô','Ó','Ò','Ö','Ô'),array('o','o','o','o','o','o','o','o'),$cadena);
	$cadena=str_replace(array('ú','ù','ü','û','Ú','Ù','Û','Ü'),array('u','u','u','u','u','u','u','u'),$cadena);
	$cadena=str_replace(array('ñ','Ñ','ç','Ç'),array('n','n','c','c'),$cadena);
	$cadena=str_replace(array('$',',','.',';','(',')','/'),array('','','','','','',''),$cadena);
	return $cadena;
}
function base64_encode_url($string){return str_replace(['+','/','='], ['-','_',''], base64_encode($string));}						//php7
function base64_decode_url($string){return base64_decode(str_replace(['-','_'], ['+','/'], $string));}								//php7
function base64url_encode($data){return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');}										//php < 7
function base64url_decode($data){return base64_decode(str_pad(strtr($data, '-_', '+/'), strlen($data) % 4, '=', STR_PAD_RIGHT));}	//php < 7
function edad($fecha){
	list($Y,$m,$d) = explode("-",$fecha);
	return( date("md") < $m.$d ? date("Y")-$Y-1 : date("Y")-$Y );
}
function limpia($var){ // Limpia Strings
	$sale=$var;
	if(is_array($var)){$ya=0;$sale=array();while(!$ya){$sale[key($var)]=limpia(current($var));next($var);if(!key($var))$ya=1;}}
	if(is_string($var)){$malo = array("\\",";","\"","\'","'");$sale=str_replace($malo,"",strip_tags(trim($var)));}
	return $sale;
}
  function TildesHtml($cadena) 
    { 
        return str_replace(array("á","é","í","ó","ú","ñ","Á","É","Í","Ó","Ú","Ñ"),
                                         array("&aacute;","&eacute;","&iacute;","&oacute;","&uacute;","&ntilde;",
                                                    "&Aacute;","&Eacute;","&Iacute;","&Oacute;","&Uacute;","&Ntilde;"), $cadena);     
    }
function limpia2($arr){ // Limpia Arrays
	$ya=0;$arr2=array();while(!$ya){$arr2[key($arr)]=TildesHtml(current($arr));next($arr);if(!key($arr))$ya=1;}return $arr2;
return $arr;
}
function limpia3($arr){
	$ya=0;$arr2=array();while(!$ya){$arr2[key($arr)]=limpia(normaliza(urldecode(current($arr))));next($arr);if(!key($arr))$ya=1;}return $arr2;
}
function txtmes($a){
	if($a==1)$e='Enero';if($a==2)$e='Febrero';if($a==3)$e='Marzo';if($a==4)$e='Abril';if($a==5)$e='Mayo';if($a==6)$e='Junio';
	if($a==7)$e='Julio';if($a==8)$e='Agosto';if($a==9)$e='Septiembre';if($a==10)$e='Octubre';if($a==11)$e='Noviembre';if($a==12)$e='Diciembre';
	return $e;
}
function ffecha($a){
	$dia = substr($a,8,2);
	$mes = substr($a,5,2);
	$ano = substr($a,0,4);
	return $dia." de ".txtmes($mes)." de ".$ano;
}
function iok(){return '<img src="'.PATU.'img/ok2.png" border="0" class="ijc" /> ';}
function ierror(){return '<img src="'.PATU.'img/error2.png" border="0" class="ijc" /> ';}
function iadmira(){return '<img src="'.PATU.'img/admiracion2.png" border="0" class="ijc" /> ';}
function iinterro(){return '<img src="'.PATU.'img/interrogacion2.png" border="0" class="ijc" /> ';}
function veraut($a=1){
	if(!isset($_SESSION['JC_UserID']) || $_SESSION['JC_UserID']<1 || $_SESSION['JC_Grupo']!=PERFIL){
		if($a==2){echo "<script>window.location.reload();</script>";exit;}else{header("Location: ".PATO);exit;}
	}
}
function ifaut(){
	if(isset($_SESSION['JC_UserID']) && $_SESSION['JC_UserID']>0 && $_SESSION['JC_Grupo']==PERFIL){return true;}else{return false;}
}
function isImage($tempFile){
	$size = getimagesize($tempFile);if(isset($size) && $size[0] && $size[1] && $size[0] * $size[1] > 0){return true;}else{return false;}
}
function imgresize($src,$dst,$width,$height,$crop=0){
	if(!list($w,$h) = getimagesize($src)) return "Unsupported picture type";$type = strtolower(substr(strrchr($src,"."),1));
	if($type == 'jpeg') $type = 'jpg';
	switch($type){
		case 'bmp': $img = imagecreatefromwbmp($src); break;
		case 'gif': $img = imagecreatefromgif($src); break;
		case 'jpg': $img = imagecreatefromjpeg($src); break;
		case 'png': $img = imagecreatefrompng($src); break;
		default : return "Unsupported picture type!";
	}
	$x=0;$y=0;
	if($crop==1){
		if($w < $width or $h < $height) return false;
		$ratio=max($width/$w,$height/$h);$x=($w-$width/$ratio)/2;$w=$width/$ratio;$h=$height/$ratio;
	}elseif($crop==2){
		$ratio=max($width/$w,$height/$h);$nw=$w*$ratio;$nh=$h*$ratio;$x=($nw-$w)/2;$y=($nh-$h)/2;$w=$w/$ratio;$h=$h/$ratio;
	}elseif($crop==3){
		$ratio=max($width/$w,$height/$h);$x=($w-$width/$ratio)/2;$y=($h-$height/$ratio)/2;$w=$width/$ratio;$h=$height/$ratio;
	}else{
		if($w < $width and $h < $height) return false;
		$ratio = min($width/$w, $height/$h);$width=$w*$ratio;$height=$h*$ratio;
	}
	$new = imagecreatetruecolor($width, $height);
	if($type == "gif" or $type == "png"){
		imagecolortransparent($new,imagecolorallocatealpha($new,0,0,0,127));imagealphablending($new,false);imagesavealpha($new,true);
	}
	imagecopyresampled($new, $img, 0, 0, $x, $y, $width, $height, $w, $h);
	switch($type){
		case 'bmp': imagewbmp($new, $dst); break;
		case 'gif': imagegif($new, $dst); break;
		case 'jpg': imagejpeg($new, $dst); break;
		case 'png': imagepng($new, $dst); break;
	}
	return true;
}
function imggps(){
	if ( !empty($exif['GPSLongitude']) && !empty($exif['GPSLatitude']) ) {
		$d = (float) $exif['GPSLongitude'][0];
		$m = exif_float($exif['GPSLongitude'][1] );
		$s = exif_float( $exif['GPSLongitude'][2] );
		 
		$gps_longitude = (float) $d + $m/60 + $s/3600;
		if ( $exif['GPSLongitudeRef'] == 'W')
			$gps_longitude = -$gps_longitude;
		 
		$d = $exif['GPSLatitude'][0];
		$m = exif_float($exif['GPSLatitude'][1] );
		$s = exif_float( $exif['GPSLatitude'][2] );
		 
		$gps_latitude = (float) $d + $m/60 + $s/3600;
		if ( $exif['GPSLatitudeRef'] == 'S')
			$gps_latitude = -$gps_latitude;
	}
}
function stripAttributes($s, $allowedattr = array()) {
	if (preg_match_all("/<[^>]*\\s([^>]*)\\/*>/msiU", $s, $res, PREG_SET_ORDER)){
		foreach ($res as $r){
			$tag = $r[0];
			$attrs = array();
			preg_match_all("/\\s.*=(['\"]).*\\1/msiU", " " . $r[1], $split, PREG_SET_ORDER);
			foreach($split as $spl){$attrs[]=$spl[0];}
			$newattrs = array();
			foreach($attrs as $a){
				$tmp = explode("=", $a);
				if (trim($a) != "" && (!isset($tmp[1]) || (trim($tmp[0]) != "" && !in_array(strtolower(trim($tmp[0])), $allowedattr)))){}else{$newattrs[]=$a;}
			}
			$attrs = implode(" ", $newattrs);
			$rpl = str_replace($r[1], $attrs, $tag);
			$s = str_replace($tag, $rpl, $s);
		}
	}
	return $s;
}
function gpsdistancia($lat1,$lon1,$lat2,$lon2,$didi=9000){
//function gpsdistancia($a,$b,$c,$d){
//$lat1=4.909116249765456;	$lon1=-74.02582470419566;	$lat2=4.909400716315054;	$lon2=-74.02267379760741;
	$lat1=$lat1*1;$lon1=$lon1*1;$lat2=$lat2*1;$lon2=$lon2*1;
	if($didi<=400){$lat1=$lat1+0.002;$lon1=$lon1+0.002;}
	if($didi>400 && $didi<=1000){$lat1=$lat1+0.005;$lon1=$lon1+0.0045;}
	if($didi>1000 && $didi<=4000){$lat1=$lat1+0.0061;$lon1=$lon1+0.0091;}
	if($didi>4000 && $didi<=5500){$lat1=$lat1+0.04;$lon1=$lon1+0.045;}
	if($didi>5500){$lat1=$lat1+0.05;$lon1=$lon1+0.055;}
	$ds=0;

	$radio=6378;$dlat=deg2rad($lat2-$lat1);$dlon=deg2rad($lon2-$lon1);$lat1=deg2rad($lat1);$lon1=deg2rad($lon1);$lat2=deg2rad($lat2);$lon2=deg2rad($lon2);

	//Fórmula del Haversine 1
	$a=sin($dlat/2)*sin($dlat/2)+cos($lat1)*cos($lat2)*sin($dlon/2)*sin($dlon/2);$c=2*atan2(sqrt($a),sqrt(1-$a));
	$d1=$radio*$c*1000;

	//Fórmula del Haversine 2
	$deg=rad2deg(acos((sin($lat1)*sin($lat2))+(cos($lat1)*cos($lat2)*cos($lon1-$lon2))));
	$d2=$deg * 111133.84; // 1 grado = 111.13384 km, basándose en el diametro promedio de la Tierra (12.735 km)

	//vincentyGreatCircleDistance Formula
	$a=pow(cos($lat2)*sin($dlon),2)+pow(cos($lat1)*sin($lat2)-sin($lat1)*cos($lat2)*cos($dlon),2);
	$b=sin($lat1)*sin($lat2)+cos($lat1)*cos($lat2)*cos($dlon);$angle=atan2(sqrt($a),$b);
	$d3=$angle*$radio*1000;

	//ley esférica de los cosenos
	$d4k=($radio*acos(cos($lat1)*cos($lat2)*cos($dlon)+sin($lat1)*sin($lat2)));
	$d4=$d4k*1000;

	if($d1>$ds){$ds=$d1;}if($d2>$ds){$ds=$d2;}if($d3>$ds){$ds=$d3;}if($d4>$ds){$ds=$d4;}
	//echo $d3;exit;
	return $ds;
}
function puntoesinterno($punto,$figura){
	$latn=-90;$lats=90;$lnge=-200;$lngo=200;
	foreach($figura as $ppv){
		if($ppv['lat']>$latn){$latn=$ppv['lat'];}if($ppv['lat']<$lats){$lats=$ppv['lat'];}
		if($ppv['lng']>$lnge){$lnge=$ppv['lng'];}if($ppv['lng']<$lngo){$lngo=$ppv['lng'];}
	}
	return ($punto['lat']<=$latn && $punto['lat']>=$lats && $punto['lng']<=$lnge && $punto['lng']>=$lngo)?true:false;
}
function puntoesinterno0($punto,$figura){
	$intersections=0; 
	foreach($figura as $ppv){if($punto == $ppv){return true;}}
	$kan=count($figura);
	for($i=1;$i<$kan;$i++){
		$vertex1=$figura[$i-1]; 
		$vertex2=$figura[$i];
		if(
			$vertex1['lng'] == $vertex2['lng'] and $vertex1['lng'] == $punto['lng'] and
			$punto['lat'] > min($vertex1['lat'], $vertex2['lat']) and $punto['lat'] < max($vertex1['lat'], $vertex2['lat'])
		){return true;}
		if(
			$punto['lng'] > min($vertex1['lng'], $vertex2['lng']) and $punto['lng'] <= max($vertex1['lng'], $vertex2['lng']) and
			$punto['lat'] <= max($vertex1['lat'], $vertex2['lat']) and $vertex1['lng'] != $vertex2['lng']
		){
			$xinters=($punto['lng'] - $vertex1['lng']) * ($vertex2['lat'] - $vertex1['lat']) / ($vertex2['lng'] - $vertex1['lng']) + $vertex1['lat']; 
			if($xinters == $punto['lat']){return true;}
			if($vertex1['lat'] == $vertex2['lat'] || $punto['lat'] <= $xinters){$intersections++;}
		} 
	} 
	if($intersections % 2 != 0){return true;}else{return false;}
}
function gootr($desde, $toto, $text){
	require_once 'vendor/autoload.php';
	$translationServiceClient = new Google\Cloud\Translate\V3\TranslationServiceClient();
	$projectId = 'vivaencolombia';
	$contents = [$text];
	$formattedParent = $translationServiceClient->locationName($projectId,'global');
	try {
		$response = $translationServiceClient->translateText($contents,$toto,$formattedParent);
		foreach($response->getTranslations() as $translation){
			return $translation->getTranslatedText();
		}
	} finally {
		$translationServiceClient->close();
	}
}
