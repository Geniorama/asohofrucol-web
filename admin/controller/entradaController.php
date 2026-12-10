<?php
class entradaController
{

	public $valor;

	public function __construct(){
		include_once("model/entradaModel.php");
	}

	public function index(){
		$user = limpia($_POST['username']);
		$clave = limpia($_POST['password']);
		// $data['secret'] = GOOGLE_CLAVE_SECRETA;
		// $data['response'] = $_POST['g-recaptcha-response'] ?? '';
		// $data['remoteip'] = $_SERVER['REMOTE_ADDR'];
		// $pave = $this->http_post('https://www.google.com/recaptcha/api/siteverify', $data);
		// $llega = json_decode($pave['content'], true);
		
		if(true == true){
			if($user != '' && $clave != ''){
				$entrando = new entradaModel();
				$rs = $entrando->verificarADM($user, $clave);
				if(!$rs->EOF){
					$_SESSION['JC_UserID'] = $rs->fields['id'];
					$_SESSION['JC_Nombre'] = $rs->fields['nombre'];
					$_SESSION['JC_Email'] = $rs->fields['email'];
					$_SESSION['JC_Grupo'] = PERFIL;
					$_SESSION['JC_Perfil'] = $rs->fields['perfil_id'];
					$_SESSION['JC_Estado'] = $rs->fields['estado'];
					$_SESSION["leytrasparencia"] = $rs->fields['leytrasparencia'];
					$_SESSION["contactenos"] = $rs->fields['contactenos'];
					$_SESSION["trabaje"] = $rs->fields['trabaje'];
					$_SESSION["fnfh"] = $rs->fields['fnfh'];
					$_SESSION["recaudo"] = $rs->fields['recaudo'];
					$_SESSION["quienes"] = $rs->fields['quienes'];
					$_SESSION["noticias"] = $rs->fields['noticias'];
					$_SESSION["pqrs"] = $rs->fields['pqrs'];
					$_SESSION["biblioteca"] = $rs->fields['biblioteca'];
					$_SESSION["comasano"] = $rs->fields['comasano'];
					$_SESSION["amigos"] = $rs->fields['amigos'];
					$_SESSION["proyectos"] = $rs->fields['proyectos'];
					$_SESSION["contenidos"] = $rs->fields['contenidos'];
					$_SESSION["home"] = $rs->fields['home'];
					$_SESSION["pnfh"] = $rs->fields['pnfh'];
					$_SESSION["certificados"] = $rs->fields['certificados'];
					$_SESSION["contabilidad"] = $rs->fields['contabilidad'];
					$_SESSION["generales"] = $rs->fields['generales'];
					$_SESSION["editor"] = $rs->fields['editor'];
					$_SESSION["creador"] = $rs->fields['creador'];
					$_SESSION["edicion_tiempo"] = $rs->fields['edicion_tiempo'];
					$_SESSION["estadisticas_sector"] = $rs->fields['estadisticas_sector'];
					$_SESSION["somos_agricultura"] = $rs->fields['somos_agricultura'];
					if($rs->fields['home'] == 1 			or $rs->fields['perfil_id'] == 100){$arrsecciones[] = 1;}
					if($rs->fields['quienes'] == 1			or $rs->fields['perfil_id'] == 100){$arrsecciones[] = 2;}
					if($rs->fields['proyectos'] == 1		|| $rs->fields['perfil_id'] == 100 || $rs->fields['perfil_id'] == 7){
						$arrsecciones[] = 3;
						$arrsecciones[] = 40; // Estadísticas del sector
						$arrsecciones[] = 50; // Somos agricultura
					}
					if($rs->fields['pnfh'] == 1			or $rs->fields['perfil_id'] == 100){$arrsecciones[] = 4;}
					if($rs->fields['fnfh'] == 1			or $rs->fields['perfil_id'] == 100){$arrsecciones[] = 5;}
					if($rs->fields['leytrasparencia'] == 1	or $rs->fields['perfil_id'] == 100){$arrsecciones[] = 6;}
					if($rs->fields['recaudo'] == 1			or $rs->fields['perfil_id'] == 100){$arrsecciones[] = 7;}
					if($rs->fields['noticias'] == 1		or $rs->fields['perfil_id'] == 100){$arrsecciones[] = 8;}
					if($rs->fields['biblioteca'] == 1		or $rs->fields['perfil_id'] == 100){$arrsecciones[] = 9;}
					if($rs->fields['contactenos'] == 1		or $rs->fields['perfil_id'] == 100){$arrsecciones[] = 10;}
					if($rs->fields['contabilidad'] == 1	or $rs->fields['perfil_id'] == 100){$arrsecciones[] = 11;}
					if($rs->fields['comasano'] == 1		or $rs->fields['perfil_id'] == 100){$arrsecciones[] = 12;}
					if($rs->fields['amigos'] == 1			or $rs->fields['perfil_id'] == 100){$arrsecciones[] = 13;}
					if($rs->fields['trabajo'] == 1			or $rs->fields['perfil_id'] == 100){$arrsecciones[] = 14;}
					if($rs->fields['ninos'] == 1			or $rs->fields['perfil_id'] == 100){$arrsecciones[] = 20;}
					if($rs->fields['mujeres'] == 1			or $rs->fields['perfil_id'] == 100){$arrsecciones[] = 30;}
					if($rs->fields['estadisticas_sector'] == 1	|| $rs->fields['perfil_id'] == 100 || $rs->fields['perfil_id'] == 7){$arrsecciones[] = 40;}
					if($rs->fields['somos_agricultura'] == 1 || $rs->fields['perfil_id'] == 100 || $rs->fields['perfil_id'] == 7){$arrsecciones[] = 50;}
					
					$_SESSION['arrsecciones'] = $arrsecciones;
					header("Location: " . PATO . "?adentro=1");
				}else{
					header("Location: " . PATO . "?error=1");
				}
			}else{
				header("Location: " . PATO . "?error=2");
			}
		}else{
			header("Location: " . PATO . "?error=3");
		}
	}

	public function salir(){
		unset($_SESSION['JC_UserID']);
		unset($_SESSION['JC_Nombre']);
		unset($_SESSION['JC_Email']);
		unset($_SESSION['JC_Grupo']);
		unset($_SESSION['JC_Estado']);
		header("Location: " . PATO);
	}

	public function http_post($url, $data){
		$data_url = http_build_query($data);
		$data_len = strlen($data_url);
		return array(
			'content' => file_get_contents(
				$url,
				false,
				stream_context_create(
					array(
						'http' => array(
							'method' => 'POST',
							'header' => "Content-Type: application/x-www-form-urlencoded\r\nConnection: close\r\nContent-Length: $data_len\r\n",
							'content' => $data_url
						)
					)
				)
			),
			'headers' => $http_response_header
		);
	}
}
