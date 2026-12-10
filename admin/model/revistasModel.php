<?php
class revistasModel {

	public $db;

	function __construct() {
		$this->db = ADONewConnection(DB_TIPO);$this->db->debug = DB_DEBUG;
		$this->db->Connect(DB_SERVER,DB_USER,DB_CLAVE,DB_DB);$this->db->SetFetchMode(ADODB_FETCH_ASSOC);
	}

	function __destruct() {$this->db->close();}

	public function cantidad(){
		$sql="SELECT count(revistas.id) as son FROM revistas";
		$son=$this->db->Execute($sql);
		return $son->fields["son"];
	}

	public function activos(){
		$sql="
			SELECT revistas.*
			FROM revistas
			WHERE revistas.estado=1";
		return $this->db->Execute($sql);
	}

	public function inactivos(){
		$sql="
			SELECT revistas.*
			FROM revistas
			WHERE revistas.estado=0";
		return $this->db->Execute($sql);
	}

	public function listar(){
		$sql="
			SELECT revistas.*
			FROM revistas
			";
		return $this->db->Execute($sql);
	}

	public function ver($id){
		$sql="
			SELECT revistas.*
			FROM revistas 
			WHERE revistas.id = ".$id;
		return $this->db->Execute($sql);
	}

	public function filtrar($llega){
		$where="";
		if(isset($llega["titulo"]) && $llega["titulo"]!="")
			$where.="revistas.titulo like '".$llega["titulo"]."' AND ";
 
		$sql="
			SELECT revistas.*
			FROM revistas
			
			WHERE ".$where." 1=1
			";
		return $this->db->Execute($sql);
	}

	public function agregando($entra){
		if($this->db->AutoExecute("revistas",$entra,"INSERT")==false){return 0;}else{
        
           return $this->db->Execute("SELECT MAX(id) AS id FROM revistas");
        }
	}

	public function editar($id){
		$sql="
			SELECT revistas.*
			FROM revistas 
			WHERE revistas.id = ".$id;
		return $this->db->Execute($sql);
	}

	public function editando($id,$entra){
		if($this->db->AutoExecute("revistas",$entra,"UPDATE","id=".$id)==false){return 0;}else{return $id;}
	}

	public function eliminar($id){
		return $this->db->Execute("DELETE FROM revistas WHERE id=".$id);
	}


}

