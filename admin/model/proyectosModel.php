<?php
class proyectosModel{

	public $db;

	function __construct(){
		$this->db = ADONewConnection(DB_TIPO);
		$this->db->debug = DB_DEBUG;
		$this->db->Connect(DB_SERVER, DB_USER, DB_CLAVE, DB_DB);
		$this->db->SetFetchMode(ADODB_FETCH_ASSOC);
	}

	function __destruct(){
		$this->db->close();
	}

	public function cantidad(){
		$sql = "SELECT count(proyectos.id) as son FROM proyectos";
		$son = $this->db->Execute($sql);
		return $son->fields["son"];
	}

	public function activos(){
		$sql = "SELECT proyectos.* FROM proyectos WHERE proyectos.estado=1";
		return $this->db->Execute($sql);
	}

	public function inactivos(){
		$sql = "SELECT proyectos.* FROM proyectos WHERE proyectos.estado=0";
		return $this->db->Execute($sql);
	}

	public function listar(){
		$sql = "SELECT proyectos.* FROM proyectos";
		return $this->db->Execute($sql);
	}

	public function ver($id){
		$sql = "SELECT proyectos.* FROM proyectos WHERE proyectos.id = " . $id;
		return $this->db->Execute($sql);
	}

	public function filtrar($llega){
		$where = "";
		if(isset($llega["ano"]) && $llega["ano"] != "")$where .= "proyectos.ano REGEXP '" . $llega["ano"] . "' AND ";
		$sql = "SELECT proyectos.* FROM proyectos WHERE " . $where . " 1";
		return $this->db->Execute($sql);
	}

	public function agregando($entra){
		if($this->db->AutoExecute("proyectos", $entra, "INSERT") == false){
			return 0;
		}else{
			return $this->db->Execute("SELECT MAX(id) AS id FROM proyectos");
		}
	}

	public function agregandoproyectos($entra){
		if($this->db->AutoExecute("proyectos", $entra, "INSERT") == false){return 0;}else{return 1;}
	}

	public function editar($id){
		$sql = "SELECT proyectos.* FROM proyectos WHERE proyectos.id = " . $id;
		return $this->db->Execute($sql);
	}

	public function editando($id, $entra){
		if($this->db->AutoExecute("proyectos", $entra, "UPDATE", "id=" . $id) == false){return 0;}else{return $id;}
	}

	public function eliminar($id){
		return $this->db->Execute("DELETE FROM proyectos WHERE id=" . $id);
	}

	public function limpiar(){
		return $this->db->Execute("TRUNCATE table proyectos");
	}


}
