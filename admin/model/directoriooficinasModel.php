<?php
class directoriooficinasModel {

	public $db;

	function __construct() {
		$this->db = ADONewConnection(DB_TIPO);$this->db->debug = DB_DEBUG;
		$this->db->Connect(DB_SERVER,DB_USER,DB_CLAVE,DB_DB);$this->db->SetFetchMode(ADODB_FETCH_ASSOC);
	}

	function __destruct() {$this->db->close();}

	public function cantidad(){
		$sql="SELECT count(directoriooficinas.id) as son FROM directoriooficinas";
		$son=$this->db->Execute($sql);
		return $son->fields["son"];
	}

public function listarDepartamentos(){
$sql="SELECT * FROM departamentos ORDER BY departamento ASC";
return $this->db->Execute($sql);
}
	public function activos(){
		$sql="
			SELECT directoriooficinas.*
			FROM directoriooficinas
			WHERE directoriooficinas.estado=1";
		return $this->db->Execute($sql);
	}

	public function inactivos(){
		$sql="
			SELECT directoriooficinas.*
			FROM directoriooficinas
			WHERE directoriooficinas.estado=0";
		return $this->db->Execute($sql);
	}

	public function listar(){
		$sql="
			SELECT directoriooficinas.*,departamentos.departamento 
			FROM directoriooficinas  LEFT JOIN departamentos ON departamentos.id=directoriooficinas.departamento_id
			";
		return $this->db->Execute($sql);
	}

	public function ver($id){
		$sql="
			SELECT directoriooficinas.*
			FROM directoriooficinas 
			WHERE directoriooficinas.id = ".$id;
		return $this->db->Execute($sql);
	}

	public function filtrar($llega){
		$where="";
		if(isset($llega["nombre"]) && $llega["nombre"]!="")
			$where.="directoriooficinas.nombre like '%".$llega["nombre"]."%' AND ";
            
            		if(isset($llega["estado"]) && $llega["estado"]!=-1)
			$where.="directoriooficinas.estado = ".$llega["estado"]." AND ";
 
		$sql="
			SELECT directoriooficinas.*
			FROM directoriooficinas
			
			WHERE ".$where." 1=1
			";
		return $this->db->Execute($sql);
	}

	public function agregando($entra){
		if($this->db->AutoExecute("directoriooficinas",$entra,"INSERT")==false){return 0;}else{  
        return $this->db->Execute("SELECT MAX(id) AS id FROM directoriooficinas");
        
        
        }
	}

	public function editar($id){
		$sql="
			SELECT directoriooficinas.*
			FROM directoriooficinas 
			WHERE directoriooficinas.id = ".$id;
		return $this->db->Execute($sql);
	}

	public function editando($id,$entra){

		if($this->db->AutoExecute("directoriooficinas",$entra,"UPDATE","id=".$id)==false){return 0;}else{return $id;}
	}

	public function eliminar($id){
		return $this->db->Execute("DELETE FROM directoriooficinas WHERE id=".$id);
	}


}

