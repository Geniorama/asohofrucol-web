<?php
class eventosModel {

	public $db;

	function __construct() {
		$this->db = ADONewConnection(DB_TIPO);$this->db->debug = DB_DEBUG;
		$this->db->Connect(DB_SERVER,DB_USER,DB_CLAVE,DB_DB);$this->db->SetFetchMode(ADODB_FETCH_ASSOC);
	}

	function __destruct() {$this->db->close();}

	public function cantidad(){
		$sql="SELECT count(eventos.id) as son FROM eventos";
		$son=$this->db->Execute($sql);
		return $son->fields["son"];
	}

	public function activos(){
		$sql="
			SELECT eventos.*, admins.nombre as admins_nombre
			FROM eventos
			LEFT JOIN admins ON eventos.admin_id=admins.id
			WHERE eventos.estado=1";
		return $this->db->Execute($sql);
	}

	public function inactivos(){
		$sql="
			SELECT eventos.*, admins.nombre as admins_nombre
			FROM eventos
			LEFT JOIN admins ON eventos.admin_id=admins.id
			WHERE eventos.estado=0";
		return $this->db->Execute($sql);
	}

	public function listar(){
		$sql="
			SELECT eventos.*, admins.nombre as admins_nombre
			FROM eventos
			LEFT JOIN admins ON eventos.admin_id=admins.id
			";
		return $this->db->Execute($sql);
	}

	public function ver($id){
		$sql="
			SELECT eventos.*, admins.nombre as admins_nombre
			FROM eventos 
			LEFT JOIN admins ON eventos.admin_id=admins.id
			WHERE eventos.id = ".$id;
		return $this->db->Execute($sql);
	}

	public function filtrar($llega){
		$where="";
		if(isset($llega["titulo"]) && $llega["titulo"]!="")
			$where.="eventos.titulo like '".$llega["titulo"]."' AND ";
 		if(isset($llega["admin_id"]) && $llega["admin_id"]!="")
			$where.="eventos.admin_id like '".$llega["admin_id"]."' AND ";
 		if(isset($llega["estado"]) && $llega["estado"]!=-1)
			$where.="eventos.estado = ".$llega["estado"]." AND ";
 
		$sql="
			SELECT eventos.*, admins.nombre as admins_nombre
			FROM eventos
			LEFT JOIN admins ON eventos.admin_id=admins.id
			
			WHERE ".$where." 1=1
			";
		return $this->db->Execute($sql);
	}

	public function agregando($entra){
		if($this->db->AutoExecute("eventos",$entra,"INSERT")==false){return 0;}else{
        
         return $this->db->Execute("SELECT MAX(id) AS id FROM eventos");
        }
	}

	public function editar($id){
		$sql="
			SELECT eventos.*, admins.nombre as admins_nombre
			FROM eventos 
			LEFT JOIN admins ON eventos.admin_id=admins.id
			WHERE eventos.id = ".$id;
		return $this->db->Execute($sql);
	}

	public function editando($id,$entra){
		if($this->db->AutoExecute("eventos",$entra,"UPDATE","id=".$id)==false){return 0;}else{return $id;}
	}

	public function eliminar($id){
		return $this->db->Execute("DELETE FROM eventos WHERE id=".$id);
	}


}

