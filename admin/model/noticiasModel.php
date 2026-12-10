<?php
class noticiasModel {

	public $db;

	function __construct() {
		$this->db = ADONewConnection(DB_TIPO);$this->db->debug = DB_DEBUG;
		$this->db->Connect(DB_SERVER,DB_USER,DB_CLAVE,DB_DB);$this->db->SetFetchMode(ADODB_FETCH_ASSOC);
	}

	function __destruct() {$this->db->close();}

	public function cantidad(){
		$sql="SELECT count(noticias.id) as son FROM noticias";
		$son=$this->db->Execute($sql);
		return $son->fields["son"];
	}

	public function activos(){
		$sql="
			SELECT noticias.*, admins.nombre as admins_nombre
			FROM noticias
			LEFT JOIN admins ON noticias.admin_id=admins.id
			WHERE noticias.estado=1";
		return $this->db->Execute($sql);
	}

	public function inactivos(){
		$sql="
			SELECT noticias.*, admins.nombre as admins_nombre
			FROM noticias
			LEFT JOIN admins ON noticias.admin_id=admins.id
			WHERE noticias.estado=0";
		return $this->db->Execute($sql);
	}

	public function listar(){
		$sql="
			SELECT noticias.*, admins.nombre as admins_nombre
			FROM noticias
			LEFT JOIN admins ON noticias.admin_id=admins.id
			";
		return $this->db->Execute($sql);
	}

	public function ver($id){
		$sql="
			SELECT noticias.*, admins.nombre as admins_nombre
			FROM noticias 
			LEFT JOIN admins ON noticias.admin_id=admins.id
			WHERE noticias.id = ".$id;
		return $this->db->Execute($sql);
	}

	public function filtrar($llega){
		$where="";
		if(isset($llega["admin_id"]) && $llega["admin_id"]!="")
			$where.="noticias.admin_id REGEXP '".$llega["admin_id"]."' AND ";
 		if(isset($llega["estado"]) && $llega["estado"]!=-1)
			$where.="noticias.estado = ".$llega["estado"]." AND ";
 
		$sql="
			SELECT noticias.*, admins.nombre as admins_nombre
			FROM noticias
			LEFT JOIN admins ON noticias.admin_id=admins.id
			
			WHERE ".$where." 1
			";
		return $this->db->Execute($sql);
	}

	public function agregando($entra){
		if($this->db->AutoExecute("noticias",$entra,"INSERT")==false){return 0;}else{
        
          return $this->db->Execute("SELECT MAX(id) AS id FROM noticias");
        }
	}

	public function editar($id){
		$sql="
			SELECT noticias.*, admins.nombre as admins_nombre
			FROM noticias 
			LEFT JOIN admins ON noticias.admin_id=admins.id
			WHERE noticias.id = ".$id;
		return $this->db->Execute($sql);
	}

	public function editando($id,$entra){
		if($this->db->AutoExecute("noticias",$entra,"UPDATE","id=".$id)==false){return 0;}else{return $id;}
	}

	public function eliminar($id){
		return $this->db->Execute("DELETE FROM noticias WHERE id=".$id);
	}


}

