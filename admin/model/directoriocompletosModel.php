<?php
class directoriocompletosModel {

	public $db;

	function __construct() {
		$this->db = ADONewConnection(DB_TIPO);$this->db->debug = DB_DEBUG;
		$this->db->Connect(DB_SERVER,DB_USER,DB_CLAVE,DB_DB);$this->db->SetFetchMode(ADODB_FETCH_ASSOC);
	}

	function __destruct() {$this->db->close();}

	public function cantidad(){
		$sql="SELECT count(directoriocompletos.id) as son FROM directoriocompletos";
		$son=$this->db->Execute($sql);
		return $son->fields["son"];
	}

public function listarDepartamentos(){
$sql="SELECT * FROM departamentos ORDER BY departamento ASC";
return $this->db->Execute($sql);
}
	public function activos(){
		$sql="
			SELECT directoriocompletos.*
			FROM directoriocompletos
			WHERE directoriocompletos.estado=1";
		return $this->db->Execute($sql);
	}

	public function inactivos(){
		$sql="
			SELECT directoriocompletos.*
			FROM directoriocompletos
			WHERE directoriocompletos.estado=0";
		return $this->db->Execute($sql);
	}

	public function listar(){
		$sql="
			SELECT directoriocompletos.*
			FROM directoriocompletos
			";
		return $this->db->Execute($sql);
	}

	public function ver($id){
		$sql="
			SELECT directoriocompletos.*
			FROM directoriocompletos 
			WHERE directoriocompletos.id = ".$id;
		return $this->db->Execute($sql);
	}

	public function filtrar($llega){
		$where="";
		if(isset($llega["nombre"]) && $llega["nombre"]!="")
			$where.="directoriocompletos.nombre like '%".$llega["nombre"]."%' AND ";
            
            		if(isset($llega["estado"]) && $llega["estado"]!=-1)
			$where.="directoriocompletos.estado = ".$llega["estado"]." AND ";
 
		$sql="
			SELECT directoriocompletos.*
			FROM directoriocompletos
			
			WHERE ".$where." 1=1
			";
		return $this->db->Execute($sql);
	}

	public function agregando($entra){
		if($this->db->AutoExecute("directoriocompletos",$entra,"INSERT")==false){return 0;}else{  
        return $this->db->Execute("SELECT MAX(id) AS id FROM directoriocompletos");
        
        
        }
	}

	public function editar($id){
		$sql="
			SELECT directoriocompletos.*
			FROM directoriocompletos 
			WHERE directoriocompletos.id = ".$id;
		return $this->db->Execute($sql);
	}

	public function editando($id,$entra){

		if($this->db->AutoExecute("directoriocompletos",$entra,"UPDATE","id=".$id)==false){return 0;}else{return $id;}
	}

	public function eliminar($id){
		return $this->db->Execute("DELETE FROM directoriocompletos WHERE id=".$id);
	}


}

