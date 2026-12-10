<?php
class librosModel {

	public $db;

	function __construct() {
		$this->db = ADONewConnection(DB_TIPO);$this->db->debug = DB_DEBUG;
		$this->db->Connect(DB_SERVER,DB_USER,DB_CLAVE,DB_DB);$this->db->SetFetchMode(ADODB_FETCH_ASSOC);
	}

	function __destruct() {$this->db->close();}

	public function cantidad(){
		$sql="SELECT count(libros.id) as son FROM libros";
		$son=$this->db->Execute($sql);
		return $son->fields["son"];
	}

	public function activos(){
		$sql="
			SELECT libros.*
			FROM libros
			WHERE libros.estado=1";
		return $this->db->Execute($sql);
	}

	public function inactivos(){
		$sql="
			SELECT libros.*
			FROM libros
			WHERE libros.estado=0";
		return $this->db->Execute($sql);
	}

	public function listar(){
		$sql="
			SELECT libros.*
			FROM libros
			";
		return $this->db->Execute($sql);
	}

	public function ver($id){
		$sql="
			SELECT libros.*
			FROM libros 
			WHERE libros.id = ".$id;
		return $this->db->Execute($sql);
	}

	public function filtrar($llega){
		$where="";
		if(isset($llega["titulo"]) && $llega["titulo"]!="")
			$where.="libros.titulo like '".$llega["titulo"]."' AND ";
 
		$sql="
			SELECT libros.*
			FROM libros
			
			WHERE ".$where." 1=1
			";
		return $this->db->Execute($sql);
	}

	public function agregando($entra){
		if($this->db->AutoExecute("libros",$entra,"INSERT")==false){return 0;}else{
        
           return $this->db->Execute("SELECT MAX(id) AS id FROM libros");
        }
	}

	public function editar($id){
		$sql="
			SELECT libros.*
			FROM libros 
			WHERE libros.id = ".$id;
		return $this->db->Execute($sql);
	}

	public function editando($id,$entra){
		if($this->db->AutoExecute("libros",$entra,"UPDATE","id=".$id)==false){return 0;}else{return $id;}
	}

	public function eliminar($id){
		return $this->db->Execute("DELETE FROM libros WHERE id=".$id);
	}


}

