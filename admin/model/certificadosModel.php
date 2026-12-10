<?php
class CertificadosModel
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
		$sql = "SELECT count(certificados.id) as son FROM certificados";
		$son = $this->db->Execute($sql);
		return $son->fields["son"];
	}

	public function activos()
	{
		$sql = "
			SELECT certificados.*
			FROM certificados
			WHERE certificados.estado=1";
		return $this->db->Execute($sql);
	}

	public function inactivos()
	{
		$sql = "
			SELECT certificados.*
			FROM certificados
			WHERE certificados.estado=0";
		return $this->db->Execute($sql);
	}

	public function listar()
	{
		$sql = "
			SELECT certificados.*
			FROM certificados";

		return $this->db->Execute($sql);
	}

	public function ver($id)
	{
		$sql = "
			SELECT certificados.*
			FROM certificados 
			WHERE certificados.id = " . $id;
		return $this->db->Execute($sql);
	}

	public function filtrar($llega)
	{
		$where = "";
		if (isset($llega["nombre"]) && $llega["nombre"] != "")
			$where .= "certificados.nombre like '%" . $llega["nombre"] . "%' AND ";

		if (isset($llega["estado"]) && $llega["estado"] != -1)
			$where .= "certificados.estado = " . $llega["estado"] . " AND ";
		if (isset($llega["seccion"]) && $llega["seccion"] != -1)
			$where .= "certificados.seccion = " . $llega["seccion"] . " AND ";


		$sql = "
			SELECT certificados.*
			FROM certificados
			
			WHERE " . $where . " certificados.seccion IN (" . implode(",", $_SESSION['arrsecciones']) . ") OR certificados.seccion is null
			";

		if (isset($llega["seccion"]) && $llega["seccion"] != -1) {
			$sql = "
			SELECT certificados.*
			FROM certificados
			
			WHERE " . $where . " certificados.seccion IN (" . implode(",", $_SESSION['arrsecciones']) . ")";
		}
		return $this->db->Execute($sql);
	}

	public function agregando($entra)
	{
		if ($this->db->AutoExecute("certificados", $entra, "INSERT") == false) {
			return 0;
		} else {
			return $this->db->Execute("SELECT MAX(id) AS id FROM certificados");
		}
	}

	public function editar($id)
	{
		$sql = "
			SELECT certificados.*
			FROM certificados 
			WHERE certificados.id = " . $id;
		return $this->db->Execute($sql);
	}

	public function editando($id, $entra)
	{

		if ($this->db->AutoExecute("certificados", $entra, "UPDATE", "id=" . $id) == false) {
			return 0;
		} else {
			return $id;
		}
	}

	public function eliminar($id)
	{
		return $this->db->Execute("DELETE FROM certificados WHERE id=" . $id);
	}
}
