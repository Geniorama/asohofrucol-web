<?php
use Shuchkin\SimpleXLSX;
class estadisticasController extends baseControl
{

	public $valor;
	public $obj;
    
	public function __construct(){
		veraut();
		include_once("model/estadisticasModel.php");
		$this->obj = new estadisticasModel();
	}

	public function index(){
		if($this->obj->cantidad() < 10001){
			$sale = $this->obj->listar();
			$msg = 1;
		}else{
			$sale = new nada();
			$msg = 2;
		}
		include("view/_header.php");
		include("view/estadisticas_index.php");
		include("view/_footer.php");
	}

	public function ver(){
		$sale = $this->obj->ver($this->valor[0]);
		include("view/_header.php");
		include("view/estadisticas_ver.php");
		include("view/_footer.php");
	}

	public function filtrar(){
		if(count($_POST) > 0){
			$llega = limpia2($_POST);
			$sale = $this->obj->filtrar($llega);
			$msg = 0;
		}else{
			if($this->obj->cantidad() < 10001){
				$sale = $this->obj->listar();
				$msg = 1;
			}else{
				$sale = new nada();
				$msg = 2;
			}
		}
		include("view/_header.php");
		include("view/estadisticas_index.php");
		include("view/_footer.php");
	}

	public function agregarareasplano(){
		include("view/_header.php");
		include("view/areas1.php");
		include("view/_footer.php");
	}

	public function agregararcaracteplano(){
		include("view/_header.php");
		include("view/caracte1.php");
		include("view/_footer.php");
	}
	
	public function agregarproyectosplano(){
		include("view/_header.php");
		include("view/proyectos1.php");
		include("view/_footer.php");
	}
	
	public function cambiarplanoproyectos(){
		ini_set('error_reporting', E_ALL);
		ini_set('display_errors', true);
		require_once 'inc/simplexlsx-master/src/SimpleXLSX.php';
		if(isset($_FILES['archivo'])){
			echo 'si hay file<br>';
			move_uploaded_file($_FILES['archivo']['tmp_name'],'llega.xls');
			if($xlsx = SimpleXLSX::parse('llega.xls', $debug = true)){
				echo 'si lo proceso<br>';
				print_r($xlsx);
				foreach ($xlsx->rows() as $r){print_r( $r );}
				$dim = $xlsx->dimension();
				echo 'dimension <br>';
				print_r($dim);
				$cols = $dim[0];
				$totalinsertados=0;
				$totalfallidos=0;
				$id=1;
				foreach ($xlsx->readRows() as $k => $r){
					echo 'ciclo '.$id.'<br>';
					if($k > 0){ // skip first row
						echo '- ';
						$entra["programa"]=$r[0];
						//if($r[0]=='Desarrollo Tecnológico'){$entra["color"]='#ffe300';}
						//elseif($r[0]=='Mercadeo y Comercialización'){$entra["color"]='#00dabe';}
						//else{$entra["color"]='#986dff';}
						$entra["color"]=$r[1];
						$entra["ano"]=$r[2];
						$entra["codigo"]=$r[3];
						$entra["nombre"]=$r[4];
						$entra["ejecutor"]=$r[5];
						$entra["departamento"]=$r[6];
						$entra["valor"]=$r[7];
						$entra["aporte"]=$r[8];
						$entra["linea"]=$r[9];
						$ret = $this->obj->agregandoproyectos($entra);
						if($ret==1){$totalinsertados++;}
						if($ret==0){$totalfallidos++;}
					}
					$id++;
				}
			}else{
				echo SimpleXLSX::parseError();
			}
		}else{
			echo 'no hay file';
		}
		//header("Location: " . PATO . "estadisticas/p2/".$totalinsertados."/".$totalfallidos."/");
		exit;
	}

	public function p2(){
		include("view/_header.php");
		include("view/proyectos2.php");
		include("view/_footer.php");
	}

	public function cambiarplanoareas(){
		ini_set('error_reporting', E_ALL);
		ini_set('display_errors', true);
		require_once 'inc/simplexlsx-master/src/SimpleXLSX.php';
		if(isset($_FILES['file'])){
			if($xlsx = SimpleXLSX::parse($_FILES['file']['tmp_name'])){
				$dim = $xlsx->dimension();
				$cols = $dim[0];
				$totalinsertados=0;
				$totalfallidos=0;
				$id=1;
				$this->obj->truncararea();
				foreach ($xlsx->readRows() as $k => $r){
					//      if($k == 0) continue; // skip first row
					$entra["id"]=$id;
					$entra["ano"]=$r[0];
					$entra["departamento"]=$r[1];
					$entra["linea"]=$r[2];
					$entra["area"]=$r[3];
					$entra["intervalo"]=$r[4];
					$ret = $this->obj->agregandoarea($entra);
					if($ret==1){$totalinsertados++;}
					if($ret==0){$totalfallidos++;}
					$id++;
				}
			}else{
				echo SimpleXLSX::parseError();
			}
		}
		include("view/_header.php");
		include("view/areas1.php");
		include("view/_footer.php");
	}

	public function cambiarplanocaracte(){
		ini_set('error_reporting', E_ALL);
		ini_set('display_errors', true);
		require_once 'inc/simplexlsx-master/src/SimpleXLSX.php';
		if(isset($_FILES['file'])){
			if($xlsx = SimpleXLSX::parse($_FILES['file']['tmp_name'])){
				$dim = $xlsx->dimension();
				$cols = $dim[0];
				$totalinsertados=0;
				$totalfallidos=0;
				$id=1;
				$this->obj->truncarcarac();
				foreach ($xlsx->readRows() as $k => $r){
					//      if($k == 0) continue; // skip first row
					$entra["col1"]=$r[0];
					$entra["col2"]=$r[1];
					$entra["col3"]=$r[2];
					$entra["col4"]=$r[3];
					$entra["col5"]=$r[4];
					$entra["col6"]=$r[5];
					$entra["col7"]=$r[6];
					$entra["col8"]=$r[7];
					$entra["col9"]=$r[8];
					$entra["col10"]=$r[9];
					$entra["col11"]=$r[10];
					$ret = $this->obj->agregandocarac($entra);
					if($ret==1){$totalinsertados++;}
					if($ret==0){$totalfallidos++;}
					$id++;
				}
			}else{
				echo SimpleXLSX::parseError();
			}
		}
		include("view/_header.php");
		include("view/caracte1.php");
		include("view/_footer.php");
	}


	public function agregando(){
		$entra = limpia2($_POST);
		$entra["creado"] = date("Y-m-d H:i:s");
		$ret = $this->obj->agregando($entra);
		$_SESSION["alertas"] = ($ret) ? iok() . __("Se agrego la informacion") : ierror() . __("Problema al agregar");
		header("Location: " . PATO . "estadisticas/");
		exit;
	}

	public function editar(){
		$sale = $this->obj->editar($this->valor[0]);
		include("view/_header.php");
		include("view/estadisticas_editar.php");
		include("view/_footer.php");
	}

   	public function agregar(){
		include("view/_header.php");
		include("view/estadisticas_agregar.php");
		include("view/_footer.php");
	}

	public function editando(){
		$entra = limpia2($_POST);
		$entra["editado"] = date("Y-m-d H:i:s");
		$ret = $this->obj->editando($this->valor[0], $entra);
		$_SESSION["alertas"] = ($ret) ? iok() . __("Se actualizo la informacion") : ierror() . __("Problema al editar");
		header("Location: " . PATO . "estadisticas/");
		exit;
	}

	public function eliminar(){
		$ret = $this->obj->eliminar($this->valor[0]);
		$_SESSION["alertas"] = ($ret) ? iok() . __("Se elimino correctamente") : ierror() . __("Problema al eliminar");
		header("Location: " . PATO . "estadisticas/");
		exit;
	}

	public function activar(){
		$entra["editado"] = date("Y-m-d H:i:s");
		$entra["estado"] = 1;
		$ret = $this->obj->editando($this->valor[0], $entra);
		$_SESSION["alertas"] = ($ret) ? iok() . __("Se Activo correctamente") : ierror() . __("Problema al Activar");
		header("Location: " . PATO . "estadisticas/");
		exit;
	}

	public function desactivar(){
		$entra["editado"] = date("Y-m-d H:i:s");
		$entra["estado"] = 0;
		$ret = $this->obj->editando($this->valor[0], $entra);
		$_SESSION["alertas"] = ($ret) ? iok() . __("Se Desactivo correctamente") : ierror() . __("Problema al Desactivar");
		header("Location: " . PATO . "estadisticas/");
		exit;
	}

	public function descargar(){
		$rs = $this->obj->ver($this->valor[0]);
		header("Content-length: " . $rs->fields[$this->valor[1] . "_size"]);
		header("Content-type: " . $rs->fields[$this->valor[1] . "_type"]);
		header("Content-Disposition: attachment; filename=" . $rs->fields[$this->valor[1] . "_name"]); //inline
		echo $rs->fields[$this->valor[1]];
		exit;
	}


}
