<?php
class preguntasfrecuentesModel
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
		$sql = "SELECT count(preguntasfrecuentes.id) as son FROM preguntasfrecuentes";
		$son = $this->db->Execute($sql);
		return $son->fields["son"];
	}

	public function activos()
	{
		$sql = "
			SELECT preguntasfrecuentes.*
			FROM preguntasfrecuentes
			WHERE preguntasfrecuentes.estado=1";
		return $this->db->Execute($sql);
	}

	public function inactivos()
	{
		$sql = "
			SELECT preguntasfrecuentes.*
			FROM preguntasfrecuentes
			WHERE preguntasfrecuentes.estado=0";
		return $this->db->Execute($sql);
	}

	public function listar()
	{
		$sql = "
			SELECT preguntasfrecuentes.*
			FROM preguntasfrecuentes
			";
		return $this->db->Execute($sql);
	}

	public function ver($id)
	{
		$sql = "
			SELECT preguntasfrecuentes.*
			FROM preguntasfrecuentes 
			WHERE preguntasfrecuentes.id = " . $id;
		return $this->db->Execute($sql);
	}

	public function filtrar($llega)
	{
		$where = "";
		if (isset($llega["nombre"]) && $llega["nombre"] != "")
			$where .= "preguntasfrecuentes.nombre like '%" . $llega["nombre"] . "%' AND ";

		if (isset($llega["estado"]) && $llega["estado"] != -1)
			$where .= "preguntasfrecuentes.estado = " . $llega["estado"] . " AND ";
		if (isset($llega["seccion"]) && $llega["seccion"] != -1)
			$where .= "preguntasfrecuentes.seccion = " . $llega["seccion"] . " AND ";

		$sql = "
			SELECT preguntasfrecuentes.*
			FROM preguntasfrecuentes
			
			WHERE " . $where . " 1=1
			";
		return $this->db->Execute($sql);
	}

	public function agregando($entra)
	{
		if ($this->db->AutoExecute("preguntasfrecuentes", $entra, "INSERT") == false) {
			return 0;
		} else {
			return $this->db->Execute("SELECT MAX(id) AS id FROM preguntasfrecuentes");
		}
	}

	public function editar($id)
	{
		$sql = "
			SELECT preguntasfrecuentes.*
			FROM preguntasfrecuentes 
			WHERE preguntasfrecuentes.id = " . $id;
		return $this->db->Execute($sql);
	}

	public function editando($id, $entra)
	{

		if ($this->db->AutoExecute("preguntasfrecuentes", $entra, "UPDATE", "id=" . $id) == false) {
			return 0;
		} else {
			return $id;
		}
	}

	public function eliminar($id)
	{
		return $this->db->Execute("DELETE FROM preguntasfrecuentes WHERE id=" . $id);
	}
}
