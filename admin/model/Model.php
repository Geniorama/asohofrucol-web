<?php
class Model {

	public $db;

	function __construct() {
		$this->db=adoNewConnection(DB_TIPO);$this->db->debug=DB_DEBUG;$this->db->SetFetchMode(ADODB_FETCH_ASSOC);
		$this->db->connect(DB_SERVER,DB_USER,DB_CLAVE,DB_DB);
	}

	function __destruct() {$this->db->close();}

	public function cantidad(){
		$sql="SELECT count(.id) as son FROM ";
		$son=$this->db->Execute($sql);
		return $son->fields["son"];
	}

	public function activos(){
		$sql="
			SELECT .*
			FROM 
			WHERE .estado=1";
		return $this->db->Execute($sql);
	}

	public function inactivos(){
		$sql="
			SELECT .*
			FROM 
			WHERE .estado=0";
		return $this->db->Execute($sql);
	}

	public function listar(){
		$sql="
			SELECT .*
			FROM 
			";
		return $this->db->Execute($sql);
	}

	public function ver($id){
		$sql="
			SELECT .*
			FROM  
			WHERE .id = ".$id;
		return $this->db->Execute($sql);
	}

	public function filtrar($llega){
		$where="";

		$sql="
			SELECT .*
			FROM 
			
			WHERE ".$where." 1
			";
		return $this->db->Execute($sql);
	}

	public function agregando($entra){
		if($this->db->AutoExecute("",$entra,"INSERT")==false){return 0;}else{return $this->db->INSERT_ID();}
	}

	public function editar($id){
		$sql="
			SELECT .*
			FROM  
			WHERE .id = ".$id;
		return $this->db->Execute($sql);
	}

	public function editando($id,$entra){
		if($this->db->AutoExecute("",$entra,"UPDATE","id=".$id)==false){return 0;}else{return $id;}
	}

	public function eliminar($id){
		return $this->db->Execute("DELETE FROM  WHERE id=".$id);
	}


}

