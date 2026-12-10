<?php
class estadisticasModel{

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
		$sql = "SELECT count(estadisticas.id) as son FROM estadisticas";
		$son = $this->db->Execute($sql);
		return $son->fields["son"];
	}

	public function activos(){
		$sql = "SELECT estadisticas.* FROM estadisticas WHERE estadisticas.estado=1";
		return $this->db->Execute($sql);
	}

	public function inactivos(){
		$sql = "SELECT estadisticas.* FROM estadisticas WHERE estadisticas.estado=0";
		return $this->db->Execute($sql);
	}

	public function listar(){
		$sql = "SELECT estadisticas.* FROM estadisticas";
		return $this->db->Execute($sql);
	}

	public function ver($id){
		$sql = "SELECT estadisticas.* FROM estadisticas WHERE estadisticas.id = " . $id;
		return $this->db->Execute($sql);
	}

	public function filtrar($llega){
		$where = "";
		if(isset($llega["ano"]) && $llega["ano"] != "")$where .= "estadisticas.ano REGEXP '" . $llega["ano"] . "' AND ";
		$sql = "SELECT estadisticas.* FROM estadisticas WHERE " . $where . " 1";
		return $this->db->Execute($sql);
	}

	public function agregando($entra){
		if($this->db->AutoExecute("estadisticas", $entra, "INSERT") == false){
			return 0;
		}else{
			return $this->db->Execute("SELECT MAX(id) AS id FROM estadisticas");
		}
	}

	public function agregandoarea($entra){
		if($this->db->AutoExecute("area", $entra, "INSERT") == false){return 0;}else{return 1;}
	}

	public function agregandocarac($entra){
		if($this->db->AutoExecute("caracterizacion", $entra, "INSERT") == false){return 0;}else{return 1;}
	}

	public function agregandoproyectos($entra){
		if($this->db->AutoExecute("proyectos2", $entra, "INSERT") == false){return 0;}else{return 1;}
	}

	public function editar($id){
		$sql = "SELECT estadisticas.* FROM estadisticas WHERE estadisticas.id = " . $id;
		return $this->db->Execute($sql);
	}

	public function editando($id, $entra){
		if($this->db->AutoExecute("estadisticas", $entra, "UPDATE", "id=" . $id) == false){return 0;}else{return $id;}
	}

	public function eliminar($id){
		return $this->db->Execute("DELETE FROM estadisticas WHERE id=" . $id);
	}

	public function truncararea(){
		return $this->db->Execute("TRUNCATE TABLE area");
	}

	public function truncarcarac(){
		return $this->db->Execute("TRUNCATE TABLE caracterizacion");
	}
}
