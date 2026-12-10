<?php
class videoypodcastsModel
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
		$sql = "SELECT count(videoypodcasts.id) as son FROM videoypodcasts";
		$son = $this->db->Execute($sql);
		return $son->fields["son"];
	}

	public function activos()
	{
		$sql = "
			SELECT videoypodcasts.*
			FROM videoypodcasts
			WHERE videoypodcasts.estado=1";
		return $this->db->Execute($sql);
	}

	public function inactivos()
	{
		$sql = "
			SELECT videoypodcasts.*
			FROM videoypodcasts
			WHERE videoypodcasts.estado=0";
		return $this->db->Execute($sql);
	}

	public function listar()
	{
		$sql = "
			SELECT videoypodcasts.*
			FROM videoypodcasts
			";
		return $this->db->Execute($sql);
	}

	public function ver($id)
	{
		$sql = "
			SELECT videoypodcasts.*
			FROM videoypodcasts 
			WHERE videoypodcasts.id = " . $id;
		return $this->db->Execute($sql);
	}

	public function filtrar($llega)
	{
		$where = "";
		if (isset($llega["titulo"]) && $llega["titulo"] != "")
			$where .= "videoypodcasts.titulo REGEXP '" . $llega["titulo"] . "' AND ";

		$sql = "
			SELECT videoypodcasts.*
			FROM videoypodcasts
			
			WHERE " . $where . " 1
			";
		return $this->db->Execute($sql);
	}

	public function agregando($entra)
	{
		if ($this->db->AutoExecute("videoypodcasts", $entra, "INSERT") == false) {
			return 0;
		} else {
			return $this->db->Execute("SELECT MAX(id) AS id FROM videoypodcasts");
		}
	}

	public function editar($id)
	{
		$sql = "
			SELECT videoypodcasts.*
			FROM videoypodcasts 
			WHERE videoypodcasts.id = " . $id;
		return $this->db->Execute($sql);
	}

	public function editando($id, $entra)
	{
		if ($this->db->AutoExecute("videoypodcasts", $entra, "UPDATE", "id=" . $id) == false) {
			return 0;
		} else {
			return $id;
		}
	}

	public function eliminar($id)
	{
		return $this->db->Execute("DELETE FROM videoypodcasts WHERE id=" . $id);
	}
}
