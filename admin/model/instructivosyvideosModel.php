<?php
class instructivosyvideosModel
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
		$sql = "SELECT count(instructivosyvideos.id) as son FROM instructivosyvideos";
		$son = $this->db->Execute($sql);
		return $son->fields["son"];
	}

	public function activos()
	{
		$sql = "
			SELECT instructivosyvideos.*
			FROM instructivosyvideos";
		return $this->db->Execute($sql);
	}

	public function inactivos()
	{
		$sql = "
			SELECT instructivosyvideos.*
			FROM instructivosyvideos";
		return $this->db->Execute($sql);
	}

	public function listar()
	{
		$sql = "
			SELECT instructivosyvideos.*
			FROM instructivosyvideos";
		return $this->db->Execute($sql);
	}

	public function ver($id)
	{
		$sql = "
			SELECT instructivosyvideos.*
			FROM instructivosyvideos 
			WHERE instructivosyvideos.id = " . $id;
		return $this->db->Execute($sql);
	}

	public function filtrar($llega)
	{
		$where = "";
		if (isset($llega["titulo"]) && $llega["titulo"] != "")
			$where .= "instructivosyvideos.titulo like '%" . $llega["titulo"] . "%' AND ";
		if (isset($llega["estado"]) && $llega["estado"] != -1)
			$where .= "instructivosyvideos.estado = " . $llega["estado"] . " AND ";
		if (isset($llega["seccion"]) && $llega["seccion"] != -1)
			$where .= "instructivosyvideos.seccion = " . $llega["seccion"] . " AND ";

		$sql = "
			SELECT instructivosyvideos.*
			FROM instructivosyvideos
			
			WHERE " . $where . "
			";

		return $this->db->Execute($sql);
	}

	public function agregando($entra)
	{
		if ($this->db->AutoExecute("instructivosyvideos", $entra, "INSERT") == false) {
			return 0;
		} else {

			return $this->db->Execute("SELECT MAX(id) AS id FROM instructivosyvideos");
		}
	}

	public function editar($id)
	{
		$sql = "
			SELECT instructivosyvideos.*
			FROM instructivosyvideos 
			WHERE instructivosyvideos.id = " . $id;
		return $this->db->Execute($sql);
	}

	public function editando($id, $entra)
	{
		if ($this->db->AutoExecute("instructivosyvideos", $entra, "UPDATE", "id=" . $id) == false) {
			return 0;
		} else {
			return $id;
		}
	}

	public function eliminar($id)
	{
		return $this->db->Execute("DELETE FROM instructivosyvideos WHERE id=" . $id);
	}
}
