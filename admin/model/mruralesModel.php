<?php
class mruralesModel {

	public $db;

	function __construct(){
		$this->db = ADONewConnection(DB_TIPO);$this->db->debug = DB_DEBUG;
		$this->db->Connect(DB_SERVER,DB_USER,DB_CLAVE,DB_DB);$this->db->SetFetchMode(ADODB_FETCH_ASSOC);
	}

	function __destruct(){$this->db->close();}

	public function cantidad(){
		$sql="SELECT count(mrurales.id) as son FROM mrurales";
		$son=$this->db->Execute($sql);
		return $son->fields["son"];
	}

	public function activos(){
		$sql="
			SELECT mrurales.*
			FROM mrurales
			WHERE mrurales.estado=1";
		return $this->db->Execute($sql);
	}

	public function inactivos(){
		$sql="
			SELECT mrurales.*
			FROM mrurales
			WHERE mrurales.estado=0";
		return $this->db->Execute($sql);
	}

	public function listar(){
		$sql="
			SELECT mrurales.*
			FROM mrurales
			";
		return $this->db->Execute($sql);
	}

	public function ver($id){
		$sql="
			SELECT mrurales.*
			FROM mrurales 
			WHERE mrurales.id = ".$id;
		return $this->db->Execute($sql);
	}

	public function filtrar($llega){
		$where="";
		if(isset($llega["titulo"]) && $llega["titulo"]!="")
			$where.="mrurales.titulo like '".$llega["titulo"]."' AND ";
 
		$sql="
			SELECT mrurales.*
			FROM mrurales
			
			WHERE ".$where." 1=1
			";
		return $this->db->Execute($sql);
	}

	public function agregando($entra){
		if($this->db->AutoExecute("mrurales",$entra,"INSERT")==false){return 0;}else{
        
           return $this->db->Execute("SELECT MAX(id) AS id FROM mrurales");
        }
	}

	public function editar($id){
		$sql="
			SELECT mrurales.*
			FROM mrurales 
			WHERE mrurales.id = ".$id;
		return $this->db->Execute($sql);
	}

	public function editando($id,$entra){
		if($this->db->AutoExecute("mrurales",$entra,"UPDATE","id=".$id)==false){return 0;}else{return $id;}
	}

	public function eliminar($id){
		return $this->db->Execute("DELETE FROM mrurales WHERE id=".$id);
	}


}

