<?php
class recetasModel {

	public $db;

	function __construct(){
		$this->db = ADONewConnection(DB_TIPO);$this->db->debug = DB_DEBUG;
		$this->db->Connect(DB_SERVER,DB_USER,DB_CLAVE,DB_DB);$this->db->SetFetchMode(ADODB_FETCH_ASSOC);
	}

	function __destruct(){$this->db->close();}

	public function cantidad(){
		$sql="SELECT count(recetas.id) as son FROM recetas";
		$son=$this->db->Execute($sql);
		return $son->fields["son"];
	}

	public function activos(){
		$sql="
			SELECT recetas.*
			FROM recetas
			WHERE recetas.estado=1";
		return $this->db->Execute($sql);
	}

	public function inactivos(){
		$sql="
			SELECT recetas.*
			FROM recetas
			WHERE recetas.estado=0";
		return $this->db->Execute($sql);
	}

	public function listar(){
		$sql="
			SELECT recetas.*
			FROM recetas
			";
		return $this->db->Execute($sql);
	}

	public function ver($id){
		$sql="
			SELECT recetas.*
			FROM recetas 
			WHERE recetas.id = ".$id;
		return $this->db->Execute($sql);
	}

	public function filtrar($llega){
		$where="";
		if(isset($llega["titulo"]) && $llega["titulo"]!="")
			$where.="recetas.titulo like '".$llega["titulo"]."' AND ";
 
		$sql="
			SELECT recetas.*
			FROM recetas
			
			WHERE ".$where." 1=1
			";
		return $this->db->Execute($sql);
	}

	public function agregando($entra){
		if($this->db->AutoExecute("recetas",$entra,"INSERT")==false){return 0;}else{
        return $this->db->Execute("SELECT MAX(id) AS id FROM recetas");
        
        }
	}

	public function editar($id){
		$sql="
			SELECT recetas.*
			FROM recetas 
			WHERE recetas.id = ".$id;
		return $this->db->Execute($sql);
	}

	public function editando($id,$entra){
		if($this->db->AutoExecute("recetas",$entra,"UPDATE","id=".$id)==false){return 0;}else{return $id;}
	}

	public function eliminar($id){
		return $this->db->Execute("DELETE FROM recetas WHERE id=".$id);
	}


}

