<?php
class archivosGeneralesModel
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
		$sql = "SELECT count(archivosGenerales.id) as son FROM archivosGenerales";
		$son = $this->db->Execute($sql);
		return $son->fields["son"];
	}

	public function activos()
	{
		$sql = "
			SELECT archivosGenerales.*
			FROM archivosGenerales
			WHERE archivosGenerales.estado=1";
		return $this->db->Execute($sql);
	}

	public function inactivos()
	{
		$sql = "
			SELECT archivosGenerales.*
			FROM archivosGenerales
			WHERE archivosGenerales.estado=0";
		return $this->db->Execute($sql);
	}

	public function listar()
	{
		$sql = "
			SELECT archivosGenerales.*
			FROM archivosGenerales WHERE archivosGenerales.seccion IN (" . implode(",", $_SESSION['arrsecciones']) . ") OR archivosGenerales.seccion is null
			";

		return $this->db->Execute($sql);
	}

	public function ver($id)
	{
		$sql = "
			SELECT archivosGenerales.*
			FROM archivosGenerales 
			WHERE archivosGenerales.id = " . $id;
		return $this->db->Execute($sql);
	}

	public function filtrar($llega)
	{
		$where = "";
		if (isset($llega["nombre"]) && $llega["nombre"] != "")
			$where .= "archivosGenerales.nombre like '%" . $llega["nombre"] . "%' AND ";

		if (isset($llega["estado"]) && $llega["estado"] != -1)
			$where .= "archivosGenerales.estado = " . $llega["estado"] . " AND ";
		if (isset($llega["seccion"]) && $llega["seccion"] != -1)
			$where .= "archivosGenerales.seccion = " . $llega["seccion"] . " AND ";


		$sql = "
			SELECT archivosGenerales.*
			FROM archivosGenerales
			
			WHERE " . $where . " archivosGenerales.seccion IN (" . implode(",", $_SESSION['arrsecciones']) . ") OR archivosGenerales.seccion is null
			";

		if (isset($llega["seccion"]) && $llega["seccion"] != -1) {
			$sql = "
			SELECT archivosGenerales.*
			FROM archivosGenerales
			
			WHERE " . $where . " archivosGenerales.seccion IN (" . implode(",", $_SESSION['arrsecciones']) . ")";
		}
		return $this->db->Execute($sql);
	}

	public function agregando($entra)
	{
		if ($this->db->AutoExecute("archivosGenerales", $entra, "INSERT") == false) {
			return 0;
		} else {
			return $this->db->Execute("SELECT MAX(id) AS id FROM archivosGenerales");
		}
	}

	public function editar($id)
	{
		$sql = "
			SELECT archivosGenerales.*
			FROM archivosGenerales 
			WHERE archivosGenerales.id = " . $id;
		return $this->db->Execute($sql);
	}

	public function editando($id, $entra)
	{

		if ($this->db->AutoExecute("archivosGenerales", $entra, "UPDATE", "id=" . $id) == false) {
			return 0;
		} else {
			return $id;
		}
	}

	public function eliminar($id)
	{
		return $this->db->Execute("DELETE FROM archivosGenerales WHERE id=" . $id);
	}
}
