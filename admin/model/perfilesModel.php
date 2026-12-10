<?php
class perfilesModel {

	public $db;

	function __construct() {
		$this->db=adoNewConnection(DB_TIPO);$this->db->debug=DB_DEBUG;$this->db->SetFetchMode(ADODB_FETCH_ASSOC);
		$this->db->connect(DB_SERVER,DB_USER,DB_CLAVE);
	}

	function __destruct() {$this->db->close();}

	public function cantidad(){
		$sql="SELECT count(perfiles.id) as son FROM perfiles";
		$son=$this->db->Execute($sql);
		return $son->fields["son"];
	}

	public function listar(){
		$sql="
			SELECT perfiles.*
			FROM perfiles
			";
		return $this->db->Execute($sql);
	}

	public function ver($id){
		$sql="
			SELECT perfiles.*
			FROM perfiles 
			WHERE perfiles.id = ".$id;
		return $this->db->Execute($sql);
	}

	public function filtrar($llega){
		$where="";
		if(isset($llega["nombre"]) && $llega["nombre"]!="")
			$where.="perfiles.nombre REGEXP '".$llega["nombre"]."' AND ";
 		if(isset($llega["email"]) && $llega["email"]!="")
			$where.="perfiles.email REGEXP '".$llega["email"]."' AND ";
 		if(isset($llega["usuario"]) && $llega["usuario"]!="")
			$where.="perfiles.usuario REGEXP '".$llega["usuario"]."' AND ";
 		if(isset($llega["estado"]) && $llega["estado"]!=-1)
			$where.="perfiles.estado = ".$llega["estado"]." AND ";
 
		$sql="
			SELECT perfiles.*
			FROM perfiles
			
			WHERE ".$where." 1
			";
		return $this->db->Execute($sql);
	}

	public function agregando($entra){
		if($this->db->AutoExecute("perfiles",$entra,"INSERT")==false){return 0;}else{return $this->db->INSERT_ID();}
	}

	public function editar($id){
		$sql="
			SELECT perfiles.*
			FROM perfiles 
			WHERE perfiles.id = ".$id;
		return $this->db->Execute($sql);
	}

	public function editando($id,$entra){
		if($this->db->AutoExecute("perfiles",$entra,"UPDATE","id=".$id)==false){return 0;}else{return $id;}
	}

	public function eliminar($id){
		return $this->db->Execute("DELETE FROM perfiles WHERE id=".$id);
	}


}

