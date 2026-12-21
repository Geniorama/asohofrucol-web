<?php
// A·AS-13 · AD01: Memorias de eventos de la Biblioteca.
// Tabla: sql/2026-12-memorias-eventos.sql
class memoriasModel {

	public $db;

	function __construct() {
		$this->db = ADONewConnection(DB_TIPO);
		$this->db->debug = DB_DEBUG;
		$this->db->Connect(DB_SERVER, DB_USER, DB_CLAVE, DB_DB);
		$this->db->SetFetchMode(ADODB_FETCH_ASSOC);
	}
	function __destruct() {$this->db->close();}

	private function filas($sql){
		$rs = $this->db->Execute($sql);
		if(!$rs) return false;
		$sale = array();
		while(!$rs->EOF){ $sale[] = $rs->fields; $rs->MoveNext(); }
		return $sale;
	}

	// Todos (visibles u ocultos) en el orden del sitio: año más reciente primero y, dentro
	// del año, el orden manual. false si la tabla no existe
	public function todos(){
		return $this->filas("SELECT * FROM memorias_eventos ORDER BY anio DESC, orden, id DESC");
	}

	public function uno($id){
		$rs = $this->db->Execute("SELECT * FROM memorias_eventos WHERE id=" . (int)$id);
		return ($rs && !$rs->EOF) ? $rs->fields : false;
	}

	// Los eventos nuevos quedan de primeros en su año
	public function ordenInicial(){
		$rs = $this->db->Execute("SELECT MIN(orden) AS m FROM memorias_eventos");
		return ($rs && !$rs->EOF && $rs->fields['m'] !== null) ? ((int)$rs->fields['m'] - 1) : 1;
	}

	public function agregar($entra){
		if($this->db->AutoExecute("memorias_eventos", $entra, "INSERT") == false) return 0;
		$rs = $this->db->Execute("SELECT MAX(id) AS id FROM memorias_eventos");
		return ($rs && !$rs->EOF) ? (int)$rs->fields['id'] : 0;
	}

	public function editar($id, $entra){
		return ($this->db->AutoExecute("memorias_eventos", $entra, "UPDATE", "id=" . (int)$id) == false) ? 0 : (int)$id;
	}

	public function eliminar($id){
		return $this->db->Execute("DELETE FROM memorias_eventos WHERE id=" . (int)$id);
	}

	public function estado($id, $estado){
		return $this->db->Execute("UPDATE memorias_eventos SET estado=" . ($estado ? 1 : 0) . ", editado=GETDATE() WHERE id=" . (int)$id);
	}

	// Intercambia con el vecino del mismo año y renumera 1..n
	public function mover($id, $dir){
		$ids = array(); $anios = array();
		foreach((array)$this->todos() as $f){ $ids[] = (int)$f['id']; $anios[] = (int)$f['anio']; }
		$i = array_search((int)$id, $ids, true);
		if($i === false) return false;
		$j = ($dir === 'subir') ? $i - 1 : $i + 1;
		if($j >= 0 && $j < count($ids) && $anios[$i] === $anios[$j]){ $tmp = $ids[$i]; $ids[$i] = $ids[$j]; $ids[$j] = $tmp; }
		foreach($ids as $n => $iid){ $this->db->Execute("UPDATE memorias_eventos SET orden=" . ($n + 1) . " WHERE id=" . $iid); }
		return true;
	}
}
