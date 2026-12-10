<?php
class mprotagonistasModel {

	public $db;

	function __construct(){
		$this->db = ADONewConnection(DB_TIPO);$this->db->debug = DB_DEBUG;
		$this->db->Connect(DB_SERVER,DB_USER,DB_CLAVE,DB_DB);$this->db->SetFetchMode(ADODB_FETCH_ASSOC);
	}

	function __destruct(){$this->db->close();}

	public function cantidad(){
		$sql="SELECT count(mprotagonistas.id) as son FROM mprotagonistas";
		$son=$this->db->Execute($sql);
		return $son->fields["son"];
	}

	public function activos(){
		$sql="
			SELECT mprotagonistas.*
			FROM mprotagonistas
			WHERE mprotagonistas.estado=1";
		return $this->db->Execute($sql);
	}

	public function inactivos(){
		$sql="
			SELECT mprotagonistas.*
			FROM mprotagonistas
			WHERE mprotagonistas.estado=0";
		return $this->db->Execute($sql);
	}

	public function listar(){
		$sql="
			SELECT mprotagonistas.*
			FROM mprotagonistas
			";
		return $this->db->Execute($sql);
	}

	public function ver($id){
		$sql="
			SELECT mprotagonistas.*
			FROM mprotagonistas 
			WHERE mprotagonistas.id = ".$id;
		return $this->db->Execute($sql);
	}

	public function filtrar($llega){
		$where="";
		if(isset($llega["titulo"]) && $llega["titulo"]!="")
			$where.="mprotagonistas.titulo like '".$llega["titulo"]."' AND ";
 
		$sql="
			SELECT mprotagonistas.*
			FROM mprotagonistas
			
			WHERE ".$where." 1=1
			";
		return $this->db->Execute($sql);
	}

	public function agregando($entra){
		if($this->db->AutoExecute("mprotagonistas",$entra,"INSERT")==false){return 0;}else{
        
           return $this->db->Execute("SELECT MAX(id) AS id FROM mprotagonistas");
        }
	}

	public function editar($id){
		$sql="
			SELECT mprotagonistas.*
			FROM mprotagonistas 
			WHERE mprotagonistas.id = ".$id;
		return $this->db->Execute($sql);
	}

	public function editando($id,$entra){
		if ($this->db->AutoExecute("mprotagonistas", $entra, "UPDATE", "id=" . $id) == false) {
			return 0;
		} else {
			return $id;
		}
	}

	public function eliminar($id){
		return $this->db->Execute("DELETE FROM mprotagonistas WHERE id=".$id);
	}


}

