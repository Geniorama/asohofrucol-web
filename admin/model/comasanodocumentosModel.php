<?php
class comasanodocumentosModel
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
		$sql = "SELECT count(comasanodocumentos.id) as son FROM comasanodocumentos";
		$son = $this->db->Execute($sql);
		return $son->fields["son"];
	}

	public function activos()
	{
		$sql = "
			SELECT comasanodocumentos.*
			FROM comasanodocumentos
			WHERE comasanodocumentos.estado=1";
		return $this->db->Execute($sql);
	}

	public function inactivos()
	{
		$sql = "
			SELECT comasanodocumentos.*
			FROM comasanodocumentos
			WHERE comasanodocumentos.estado=0";
		return $this->db->Execute($sql);
	}

	public function listar()
	{
		$sql = "
			SELECT comasanodocumentos.*
			FROM comasanodocumentos
			";
		return $this->db->Execute($sql);
	}

	public function ver($id)
	{
		$sql = "
			SELECT comasanodocumentos.*
			FROM comasanodocumentos 
			WHERE comasanodocumentos.id = " . $id;
		return $this->db->Execute($sql);
	}

	public function filtrar($llega)
	{
		$where = "";
		if (isset($llega["nombre"]) && $llega["nombre"] != "")
			$where .= "comasanodocumentos.nombre like '%" . $llega["nombre"] . "%' AND ";

		if (isset($llega["estado"]) && $llega["estado"] != -1)
			$where .= "comasanodocumentos.estado = " . $llega["estado"] . " AND ";
		if (isset($llega["seccion"]) && $llega["seccion"] != -1)
			$where .= "comasanodocumentos.seccion = " . $llega["seccion"] . " AND ";

		$sql = "
			SELECT comasanodocumentos.*
			FROM comasanodocumentos
			
			WHERE " . $where . " 1=1
			";
		return $this->db->Execute($sql);
	}

	public function agregando($entra)
	{
		if ($this->db->AutoExecute("comasanodocumentos", $entra, "INSERT") == false) {
			return 0;
		} else {
			return $this->db->Execute("SELECT MAX(id) AS id FROM comasanodocumentos");
		}
	}

	public function editar($id)
	{
		$sql = "
			SELECT comasanodocumentos.*
			FROM comasanodocumentos 
			WHERE comasanodocumentos.id = " . $id;
		return $this->db->Execute($sql);
	}

	public function editando($id, $entra)
	{

		if ($this->db->AutoExecute("comasanodocumentos", $entra, "UPDATE", "id=" . $id) == false) {
			return 0;
		} else {
			return $id;
		}
	}

	public function eliminar($id)
	{
		return $this->db->Execute("DELETE FROM comasanodocumentos WHERE id=" . $id);
	}
}
