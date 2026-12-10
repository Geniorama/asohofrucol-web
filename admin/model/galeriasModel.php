<?php
class galeriasModel
{

	public $db;

	function __construct()
	{
		$this->db = ADONewConnection(DB_TIPO);
		$this->db->debug = DB_DEBUG;
		$this->db->Connect(DB_SERVER, DB_USER, DB_CLAVE, DB_DB);
		$this->db->SetFetchMode(ADODB_FETCH_ASSOC);
	}

	function __destruct()
	{
		$this->db->close();
	}

	public function cantidad()
	{
		$sql = "SELECT count(galerias.id) as son FROM galerias";
		$son = $this->db->Execute($sql);
		return $son->fields["son"];
	}

	public function activos()
	{
		$sql = "
			SELECT galerias.*
			FROM galerias
			WHERE galerias.estado=1";
		return $this->db->Execute($sql);
	}

	public function inactivos()
	{
		$sql = "
			SELECT galerias.*
			FROM galerias
			WHERE galerias.estado=0";
		return $this->db->Execute($sql);
	}

	public function listar()
	{
		$sql = "
			SELECT galerias.*
			FROM galerias
			";
		return $this->db->Execute($sql);
	}

	public function ver($id)
	{
		$sql = "
			SELECT galerias.*
			FROM galerias 
			WHERE galerias.id = " . $id;
		return $this->db->Execute($sql);
	}

	public function filtrar($llega)
	{
		$where = "";
		if (isset($llega["titulo"]) && $llega["titulo"] != "")
			$where .= "galerias.titulo like '%" . $llega["titulo"] . "%' AND ";


		if (isset($llega["estado"]) && $llega["estado"] != -1)
			$where .= "galerias.estado = " . $llega["estado"] . " AND ";
		if (isset($llega["seccion"]) && $llega["seccion"] != -1)
			$where .= "galerias.seccion = " . $llega["seccion"] . " AND ";

		$sql = "
			SELECT galerias.*
			FROM galerias
			
			WHERE " . $where . " 1=1
			";
		return $this->db->Execute($sql);
	}

	public function agregando($entra)
	{
		if ($this->db->AutoExecute("galerias", $entra, "INSERT") == false) {
			return 0;
		} else {
			return $this->db->Execute("SELECT MAX(id) AS id FROM galerias");
		}
	}

	public function editar($id)
	{
		$sql = "
			SELECT galerias.*
			FROM galerias 
			WHERE galerias.id = " . $id;
		return $this->db->Execute($sql);
	}

	public function editando($id, $entra)
	{
		if ($this->db->AutoExecute("galerias", $entra, "UPDATE", "id=" . $id) == false) {
			return 0;
		} else {
			return $id;
		}
	}

	public function eliminar($id)
	{
		return $this->db->Execute("DELETE FROM galerias WHERE id=" . $id);
	}
}
