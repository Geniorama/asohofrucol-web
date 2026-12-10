<?php
class inversionesModel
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
		$sql = "SELECT count(inversiones.id) as son FROM inversiones";
		$son = $this->db->Execute($sql);
		return $son->fields["son"];
	}

	public function activos()
	{
		$sql = "
			SELECT inversiones.*
			FROM inversiones
			WHERE inversiones.estado=1";
		return $this->db->Execute($sql);
	}

	public function inactivos()
	{
		$sql = "
			SELECT inversiones.*
			FROM inversiones
			WHERE inversiones.estado=0";
		return $this->db->Execute($sql);
	}

	public function listar()
	{
		$sql = "
			SELECT inversiones.*
			FROM inversiones
			";
		return $this->db->Execute($sql);
	}

	public function ver($id)
	{
		$sql = "
			SELECT inversiones.*
			FROM inversiones 
			WHERE inversiones.id = " . $id;
		return $this->db->Execute($sql);
	}

	public function filtrar($llega)
	{
		$where = "";
		if (isset($llega["ano"]) && $llega["ano"] != "")
			$where .= "inversiones.ano REGEXP '" . $llega["ano"] . "' AND ";

		$sql = "
			SELECT inversiones.*
			FROM inversiones
			
			WHERE " . $where . " 1
			";
		return $this->db->Execute($sql);
	}

	public function agregando($entra)
	{
		if ($this->db->AutoExecute("inversiones", $entra, "INSERT") == false) {
			return 0;
		} else {


			return $this->db->Execute("SELECT MAX(id) AS id FROM inversiones");
		}
	}

	public function editar($id)
	{
		$sql = "
			SELECT inversiones.*
			FROM inversiones 
			WHERE inversiones.id = " . $id;
		return $this->db->Execute($sql);
	}

	public function editando($id, $entra)
	{
		if ($this->db->AutoExecute("inversiones", $entra, "UPDATE", "id=" . $id) == false) {
			return 0;
		} else {
			return $id;
		}
	}

	public function eliminar($id)
	{
		return $this->db->Execute("DELETE FROM inversiones WHERE id=" . $id);
	}
}
