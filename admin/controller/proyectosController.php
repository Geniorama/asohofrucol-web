<?php
require_once('../vendor/autoload.php');

class proyectosController extends baseControl{

	public $valor;
	public $obj;
    
	public function __construct(){
		veraut();
		include_once("model/proyectosModel.php");
		$this->obj = new proyectosModel();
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
		include("view/proyectos_index.php");
		include("view/_footer.php");
	}

	public function ver(){
		$sale = $this->obj->ver($this->valor[0]);
		include("view/_header.php");
		include("view/proyectos_ver.php");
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
		include("view/proyectos_index.php");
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
		$x=$y=$j=$totalinsertados=$totalfallidos=0;
		if(isset($_FILES['archivo'])){
			move_uploaded_file($_FILES['archivo']['tmp_name'],'llega.xls');
			$spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load('llega.xls');
			$worksheet = $spreadsheet->getActiveSheet();
			foreach($worksheet->getRowIterator() as $row){
				$cellIterator = $row->getCellIterator();
				$cellIterator->setIterateOnlyExistingCells(FALSE);
				foreach($cellIterator as $cell){$llega[$y][$x]=utf8_decode($cell->getValue());$x++;}
				$y++;$x=0;
			}
			if($y>0){
				$lim = $this->obj->limpiar();
				foreach($llega as $k => $r){
					if($k > 0){
						$entra["programa"]=$r[0];
						if($r[0]=='Desarrollo Tecnológico'){$entra["color"]='#ffe300';}
						elseif($r[0]=='Mercadeo y Comercialización'){$entra["color"]='#00dabe';}
						else{$entra["color"]='#986dff';}
						//$entra["color"]=$r[1];
						$entra["ano"]=$r[1];
						$entra["codigo"]=$r[2];
						$entra["nombre"]=$r[3];
						$entra["ejecutor"]=$r[4];
						$entra["departamento"]=$r[5];
						$entra["n_familias"]=$r[6];
						$entra["valor"]=$r[7];
						$entra["aporte"]=$r[8];
						$entra["linea"]=$r[9];
						$ret = $this->obj->agregandoproyectos($entra);
						if($ret==1){$totalinsertados++;}
						if($ret==0){$totalfallidos++;}
					}
					$j++;
				}
			}
		}else{echo 'no hay Archivo';}
		header("Location: " . PATO . "proyectos/p2/".$totalinsertados."/".$totalfallidos."/");
		exit;
	}

	public function p2(){
		include("view/_header.php");
		include("view/proyectos2.php");
		include("view/_footer.php");
	}

   	public function agregar(){
		include("view/_header.php");
		include("view/proyectos_agregar.php");
		include("view/_footer.php");
	}

	public function agregando(){
		$entra = limpia2($_POST);
		$entra["creado"] = date("Y-m-d H:i:s");
		$ret = $this->obj->agregando($entra);
		$_SESSION["alertas"] = ($ret) ? iok() . __("Se agrego la informacion") : ierror() . __("Problema al agregar");
		header("Location: " . PATO . "proyectos/");
		exit;
	}

	public function editar(){
		$sale = $this->obj->editar($this->valor[0]);
		include("view/_header.php");
		include("view/proyectos_editar.php");
		include("view/_footer.php");
	}

	public function editando(){
		$entra = limpia2($_POST);
		$entra["editado"] = date("Y-m-d H:i:s");
		$ret = $this->obj->editando($this->valor[0], $entra);
		$_SESSION["alertas"] = ($ret) ? iok() . __("Se actualizo la informacion") : ierror() . __("Problema al editar");
		header("Location: " . PATO . "proyectos/");
		exit;
	}

	public function eliminar(){
		$ret = $this->obj->eliminar($this->valor[0]);
		$_SESSION["alertas"] = ($ret) ? iok() . __("Se elimino correctamente") : ierror() . __("Problema al eliminar");
		header("Location: " . PATO . "proyectos/");
		exit;
	}

	public function activar(){
		$entra["editado"] = date("Y-m-d H:i:s");
		$entra["estado"] = 1;
		$ret = $this->obj->editando($this->valor[0], $entra);
		$_SESSION["alertas"] = ($ret) ? iok() . __("Se Activo correctamente") : ierror() . __("Problema al Activar");
		header("Location: " . PATO . "proyectos/");
		exit;
	}

	public function desactivar(){
		$entra["editado"] = date("Y-m-d H:i:s");
		$entra["estado"] = 0;
		$ret = $this->obj->editando($this->valor[0], $entra);
		$_SESSION["alertas"] = ($ret) ? iok() . __("Se Desactivo correctamente") : ierror() . __("Problema al Desactivar");
		header("Location: " . PATO . "proyectos/");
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
