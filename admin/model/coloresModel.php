<?php
// G08: colores editables desde el CMS (tabla "colores").
class coloresModel {

	public $db;

	function __construct() {
		$this->db = ADONewConnection(DB_TIPO);
		$this->db->debug = DB_DEBUG;
		$this->db->Connect(DB_SERVER, DB_USER, DB_CLAVE, DB_DB);
		$this->db->SetFetchMode(ADODB_FETCH_ASSOC);
	}
	function __destruct() {$this->db->close();}

	public function listar(){
		return $this->db->Execute("SELECT * FROM colores ORDER BY nombre");
	}

	public function editar($id){
		return $this->db->Execute("SELECT * FROM colores WHERE id=" . (int)$id);
	}

	public function editando($id, $entra){
		if($this->db->AutoExecute("colores", $entra, "UPDATE", "id=" . (int)$id) == false){return 0;}else{return (int)$id;}
	}
}
