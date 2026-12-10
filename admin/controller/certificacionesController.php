<?php
class certificacionesController extends baseControl {

	public $valor;
	public $obj;

	public function __construct(){
		veraut();
		include_once("model/certificacionesModel.php");$this->obj = new certificacionesModel();
	}

	public function index(){
		if($this->obj->cantidad()<10001){$sale = $this->obj->listar();$msg=1;}else{$sale=new nada();$msg=2;}
		include("view/_header.php");
		include("view/certificaciones_index.php");
		include("view/_footer.php");
	}

	public function ver(){
		$sale = $this->obj->ver($this->valor[0]);
		include("view/_header.php");
		include("view/certificaciones_ver.php");
		include("view/_footer.php");
	}

	public function filtrar(){
		if(count($_POST)>0){
			$llega = limpia2($_POST);
			$sale = $this->obj->filtrar($llega);$msg=0;
		}else{
			if($this->obj->cantidad()<10001){$sale = $this->obj->listar();$msg=1;}else{$sale=new nada();$msg=2;}
		}
		include("view/_header.php");
		include("view/certificaciones_index.php");
		include("view/_footer.php");
	}

	public function agregar(){
		include("view/_header.php");
		include("view/certificaciones_agregar.php");
		include("view/_footer.php");
	}

	public function agregando(){

		$entra = limpia2($_POST);
		$entra["creado"]=date("Y-m-d H:i:s");
		$ret = $this->obj->agregando($entra);
        
        
$fileData = $_FILES['img'];
$fileDatacolor = $_FILES['imghome'];
             
        	$tempFile = $fileData['tmp_name'];
		$fileTypes = array('jpg', 'jpeg', 'gif', 'png', 'svg');
		$fileParts = pathinfo($fileData['name']);
		if (in_array(strtolower($fileParts['extension']), $fileTypes) && filesize($tempFile) > 0) {
			move_uploaded_file($tempFile, '../img/certificados/' .  $ret->fields["id"] . '.' . $fileParts['extension']);
			$entra2['img'] = PATU . 'img/certificados/' . $ret->fields["id"] . '.' . $fileParts['extension'];
		}
        
        
        
            	$tempFile2 = $fileDatacolor['tmp_name'];
		$fileTypes = array('jpg', 'jpeg', 'gif', 'png', 'svg');
		$fileParts = pathinfo($fileDatacolor['name']);
		if (in_array(strtolower($fileParts['extension']), $fileTypes) && filesize($tempFile2) > 0) {
			move_uploaded_file($tempFile2, '../img/certificados/' .  $ret->fields["id"] . 'home.' . $fileParts['extension']);
			$entra2['imghome'] = PATU . 'img/certificados/' . $ret->fields["id"] . 'home.' . $fileParts['extension'];
		}
                
        
         $reted = $this->obj->editando($ret->fields["id"],$entra2);
        

		$_SESSION["alertas"]=($ret)?iok().__("Se agrego la informacion"):ierror().__("Problema al agregar");
		header("Location: ".PATO."certificaciones/");exit;
	}

	public function editar(){
		$sale = $this->obj->editar($this->valor[0]);
		include("view/_header.php");
		include("view/certificaciones_editar.php");
		include("view/_footer.php");
	}

	public function editando(){

		$entra = limpia2($_POST);
		$entra["editado"]=date("Y-m-d H:i:s");
        
        
        $fileData = $_FILES['img'];
$fileDatacolor = $_FILES['imghome'];
             
        	$tempFile = $fileData['tmp_name'];
		$fileTypes = array('jpg', 'jpeg', 'gif', 'png', 'svg');
		$fileParts = pathinfo($fileData['name']);
		if (in_array(strtolower($fileParts['extension']), $fileTypes) && filesize($tempFile) > 0) {
			move_uploaded_file($tempFile, '../img/certificados/' .  $this->valor[0] . '.' . $fileParts['extension']);
			$entra['img'] = PATU . 'img/certificados/' . $this->valor[0] . '.' . $fileParts['extension'];
		}
        
        
        
            	$tempFile2 = $fileDatacolor['tmp_name'];
		$fileTypes = array('jpg', 'jpeg', 'gif', 'png', 'svg');
		$fileParts = pathinfo($fileDatacolor['name']);
		if (in_array(strtolower($fileParts['extension']), $fileTypes) && filesize($tempFile2) > 0) {
			move_uploaded_file($tempFile2, '../img/certificados/' .  $this->valor[0] . 'home.' . $fileParts['extension']);
			$entra['imghome'] = PATU . 'img/certificados/' . $this->valor[0] . 'home.' . $fileParts['extension'];
		}
                
        
  
        
        
        
        
		$ret = $this->obj->editando($this->valor[0],$entra);
		$_SESSION["alertas"]=($ret)?iok().__("Se actualizo la informacion"):ierror().__("Problema al editar");
		header("Location: ".PATO."certificaciones/");exit;
	}

	public function eliminar(){
		$ret = $this->obj->eliminar($this->valor[0]);
		$_SESSION["alertas"]=($ret)?iok().__("Se elimino correctamente"):ierror().__("Problema al eliminar");
		header("Location: ".PATO."certificaciones/");exit;
	}

	public function activar(){
		$entra["editado"]=date("Y-m-d H:i:s");
		$entra["estado"]=1;
		$ret = $this->obj->editando($this->valor[0],$entra);
		$_SESSION["alertas"]=($ret)?iok().__("Se Activo correctamente"):ierror().__("Problema al Activar");
		header("Location: ".PATO."certificaciones/");exit;
	}

	public function desactivar(){
		$entra["editado"]=date("Y-m-d H:i:s");
		$entra["estado"]=0;
		$ret = $this->obj->editando($this->valor[0],$entra);
		$_SESSION["alertas"]=($ret)?iok().__("Se Desactivo correctamente"):ierror().__("Problema al Desactivar");
		header("Location: ".PATO."certificaciones/");exit;
	}

	public function descargar(){
		$rs = $this->obj->ver($this->valor[0]);
		header("Content-length: ".$rs->fields[$this->valor[1]."_size"]);
		header("Content-type: ".$rs->fields[$this->valor[1]."_type"]);
		header("Content-Disposition: attachment; filename=".$rs->fields[$this->valor[1]."_name"]);//inline
		echo $rs->fields[$this->valor[1]];exit;
	}


}

