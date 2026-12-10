<?php
class archivosconvocatoriasModel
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
		$sql = "SELECT count(archivosconvocatorias.id) as son FROM archivosconvocatorias";
		$son = $this->db->Execute($sql);
		return $son->fields["son"];
	}

	public function activos()
	{
		$sql = "
			SELECT archivosconvocatorias.*
			FROM archivosconvocatorias
			WHERE archivosconvocatorias.estado=1";
		return $this->db->Execute($sql);
	}

	public function inactivos()
	{
		$sql = "
			SELECT archivosconvocatorias.*
			FROM archivosconvocatorias
			WHERE archivosconvocatorias.estado=0";
		return $this->db->Execute($sql);
	}

	public function listar()
	{
		$sql = "
			SELECT archivosconvocatorias.*
			FROM archivosconvocatorias
			";
		return $this->db->Execute($sql);
	}

	public function ver($id)
	{
		$sql = "
			SELECT archivosconvocatorias.*
			FROM archivosconvocatorias 
			WHERE archivosconvocatorias.id = " . $id;
		return $this->db->Execute($sql);
	}

	public function filtrar($llega)
	{
		$where = "";
		if (isset($llega["nombre"]) && $llega["nombre"] != "")
			$where .= "archivosconvocatorias.nombre like '%" . $llega["nombre"] . "%' AND ";

		if (isset($llega["estado"]) && $llega["estado"] != -1)
			$where .= "archivosconvocatorias.estado = " . $llega["estado"] . " AND ";
		if (isset($llega["seccion"]) && $llega["seccion"] != -1)
			$where .= "archivosconvocatorias.seccion = " . $llega["seccion"] . " AND ";

		$sql = "
			SELECT archivosconvocatorias.*
			FROM archivosconvocatorias
			
			WHERE " . $where . " 1=1
			";
		return $this->db->Execute($sql);
	}

	public function agregando($entra)
	{
		if ($this->db->AutoExecute("archivosconvocatorias", $entra, "INSERT") == false) {
			return 0;
		} else {
			return $this->db->Execute("SELECT MAX(id) AS id FROM archivosconvocatorias");
		}
	}

	public function editar($id)
	{
		$sql = "
			SELECT archivosconvocatorias.*
			FROM archivosconvocatorias 
			WHERE archivosconvocatorias.id = " . $id;
		return $this->db->Execute($sql);
	}

	public function editando($id, $entra)
	{

		if ($this->db->AutoExecute("archivosconvocatorias", $entra, "UPDATE", "id=" . $id) == false) {
			return 0;
		} else {
			return $id;
		}
	}

	public function eliminar($id)
	{
		return $this->db->Execute("DELETE FROM archivosconvocatorias WHERE id=" . $id);
	}
}
