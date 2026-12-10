<?php
class bannershomeModel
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
		$sql = "SELECT count(bannershome.id) as son FROM bannershome";
		$son = $this->db->Execute($sql);
		return $son->fields["son"];
	}

	public function activos()
	{
		$sql = "
			SELECT bannershome.*
			FROM bannershome
			WHERE bannershome.estado=1";
		return $this->db->Execute($sql);
	}

	public function inactivos()
	{
		$sql = "
			SELECT bannershome.*
			FROM bannershome
			WHERE bannershome.estado=0";
		return $this->db->Execute($sql);
	}

	public function listar()
	{
		$sql = "
			SELECT bannershome.*
			FROM bannershome WHERE bannershome.seccion IN (" . implode(",", $_SESSION['arrsecciones']) . ",111)
		";
		return $this->db->Execute($sql);
	}

	public function ver($id)
	{
		$sql = "
			SELECT bannershome.*
			FROM bannershome 
			WHERE bannershome.id = " . $id;
		return $this->db->Execute($sql);
	}

	public function filtrar($llega)
	{
		$where = "";
		if (isset($llega["titulo"]) && $llega["titulo"] != "")$where .= "bannershome.titulo like '%" . $llega["titulo"] . "%' AND ";
		if (isset($llega["estado"]) && $llega["estado"] != -1)$where .= "bannershome.estado = " . $llega["estado"] . " AND ";
		if (isset($llega["seccion"]) && $llega["seccion"] != -1)$where .= "bannershome.seccion = " . $llega["seccion"] . " AND ";
		$sql = "
			SELECT bannershome.*
			FROM bannershome
			WHERE " . $where . " bannershome.seccion IN (" . implode(",", $_SESSION['arrsecciones']) . ",111)
			";
		return $this->db->Execute($sql);
	}

	public function agregando($entra)
	{
		if ($this->db->AutoExecute("bannershome", $entra, "INSERT") == false) {
			return 0;
		} else {


			return $this->db->Execute("SELECT MAX(id) AS id FROM bannershome");
		}
	}

	public function editar($id)
	{
		$sql = "
			SELECT bannershome.*
			FROM bannershome 
			WHERE bannershome.id = " . $id;
		return $this->db->Execute($sql);
	}

	public function editando($id, $entra)
	{
		if ($this->db->AutoExecute("bannershome", $entra, "UPDATE", "id=" . $id) == false) {
			return 0;
		} else {
			return $id;
		}
	}

	public function eliminar($id)
	{
		return $this->db->Execute("DELETE FROM bannershome WHERE id=" . $id);
	}
}
