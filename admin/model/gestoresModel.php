<?php
class gestoresModel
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
		$sql = "SELECT count(gestores.id) as son FROM gestores";
		$son = $this->db->Execute($sql);
		return $son->fields["son"];
	}

	public function listarDepartamentos()
	{
		$sql = "SELECT * FROM departamentos ORDER BY departamento ASC";
		return $this->db->Execute($sql);
	}
	public function activos()
	{
		$sql = "
			SELECT gestores.*
			FROM gestores
			WHERE gestores.estado=1";
		return $this->db->Execute($sql);
	}

	public function inactivos()
	{
		$sql = "
			SELECT gestores.*
			FROM gestores
			WHERE gestores.estado=0";
		return $this->db->Execute($sql);
	}

	public function listar()
	{
		$sql = "SELECT gestores.* FROM gestores";
		return $this->db->Execute($sql);
	}

	public function ver($id)
	{
		$sql = "
			SELECT gestores.*
			FROM gestores 
			WHERE gestores.id = " . $id;
		return $this->db->Execute($sql);
	}

	public function filtrar($llega)
	{
		$where = "";
		if (isset($llega["nombre"]) && $llega["nombre"] != "")
			$where .= "gestores.nombre like '%" . $llega["nombre"] . "%' AND ";

		if (isset($llega["estado"]) && $llega["estado"] != -1)
			$where .= "gestores.estado = " . $llega["estado"] . " AND ";

		$sql = "
			SELECT gestores.*
			FROM gestores
			
			WHERE " . $where . " 1=1
			";
		return $this->db->Execute($sql);
	}

	public function agregando($entra)
	{
		if ($this->db->AutoExecute("gestores", $entra, "INSERT") == false) {
			return 0;
		} else {
			return $this->db->Execute("SELECT MAX(id) AS id FROM gestores");
		}
	}

	public function editar($id)
	{
		$sql = "
			SELECT gestores.*
			FROM gestores 
			WHERE gestores.id = " . $id;
		return $this->db->Execute($sql);
	}

	public function editando($id, $entra)
	{

		if ($this->db->AutoExecute("gestores", $entra, "UPDATE", "id=" . $id) == false) {
			return 0;
		} else {
			return $id;
		}
	}

	public function eliminar($id)
	{
		return $this->db->Execute("DELETE FROM gestores WHERE id=" . $id);
	}
}
