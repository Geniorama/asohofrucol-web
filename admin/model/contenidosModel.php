<?php
class contenidosModel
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
		$sql = "SELECT count(contenidos.id) as son FROM contenidos";
		$son = $this->db->Execute($sql);
		return $son->fields["son"];
	}

	public function activos()
	{
		$sql = "
			SELECT contenidos.*
			FROM contenidos
			WHERE contenidos.estado=1";
		return $this->db->Execute($sql);
	}

	public function inactivos()
	{
		$sql = "
			SELECT contenidos.*
			FROM contenidos
			WHERE contenidos.estado=0";
		return $this->db->Execute($sql);
	}

	public function listar()
	{
		$sql = "
			SELECT contenidos.*
			FROM contenidos  WHERE contenidos.seccion IN (" . implode(",", $_SESSION['arrsecciones']) . ")
			";
		return $this->db->Execute($sql);
	}

	public function ver($id)
	{
		$sql = "
			SELECT contenidos.*
			FROM contenidos 
			WHERE contenidos.id = " . $id;
		return $this->db->Execute($sql);
	}

	public function filtrar($llega)
	{
		$where = "";
		if (isset($llega["titulo"]) && $llega["titulo"] != "")
			$where .= "contenidos.titulo like '%" . $llega["titulo"] . "%' AND ";
		if (isset($llega["estado"]) && $llega["estado"] != -1)
			$where .= "contenidos.estado = " . $llega["estado"] . " AND ";
		if (isset($llega["seccion"]) && $llega["seccion"] != -1)
			$where .= "contenidos.seccion = " . $llega["seccion"] . " AND ";

		$sql = "
			SELECT contenidos.*
			FROM contenidos
			
			WHERE " . $where . " contenidos.seccion IN (" . implode(",", $_SESSION['arrsecciones']) . ")
			";

		return $this->db->Execute($sql);
	}

	public function agregando($entra)
	{
		if ($this->db->AutoExecute("contenidos", $entra, "INSERT") == false) {
			return 0;
		} else {

			return $this->db->Execute("SELECT MAX(id) AS id FROM contenidos");
		}
	}

	public function editar($id)
	{
		$sql = "
			SELECT contenidos.*
			FROM contenidos 
			WHERE contenidos.id = " . $id;
		return $this->db->Execute($sql);
	}

	public function editando($id, $entra)
	{
		if ($this->db->AutoExecute("contenidos", $entra, "UPDATE", "id=" . $id) == false) {
			return 0;
		} else {
			return $id;
		}
	}

	public function eliminar($id)
	{
		return $this->db->Execute("DELETE FROM contenidos WHERE id=" . $id);
	}
}
