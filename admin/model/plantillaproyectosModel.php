<?php
// A·AS-8 · G14: páginas de proyecto y sus bloques (sql/2026-12-plantilla-proyectos.sql)
class plantillaproyectosModel {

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

	private function ultimoId($tabla){
		$rs = $this->db->Execute("SELECT MAX(id) AS id FROM " . $tabla);
		return ($rs && !$rs->EOF) ? (int)$rs->fields['id'] : 0;
	}

	// ------------------------------------------------------------ páginas
	// Todas, o false si la tabla no existe
	public function paginas(){
		return $this->filas("SELECT p.*, (SELECT COUNT(id) FROM plantilla_bloques b WHERE b.pagina_id=p.id) AS bloques FROM plantilla_paginas p ORDER BY p.titulo");
	}

	public function pagina($id){
		$rs = $this->db->Execute("SELECT * FROM plantilla_paginas WHERE id=" . (int)$id);
		return ($rs && !$rs->EOF) ? $rs->fields : false;
	}

	public function slugUsado($slug, $excepto){
		$rs = $this->db->Execute("SELECT COUNT(id) AS n FROM plantilla_paginas WHERE slug=" . $this->db->qstr($slug) . " AND id<>" . (int)$excepto);
		return ($rs && !$rs->EOF && (int)$rs->fields['n'] > 0);
	}

	public function paginaAgregar($entra){
		if($this->db->AutoExecute("plantilla_paginas", $entra, "INSERT") == false) return 0;
		return $this->ultimoId("plantilla_paginas");
	}

	public function paginaEditar($id, $entra){
		return ($this->db->AutoExecute("plantilla_paginas", $entra, "UPDATE", "id=" . (int)$id) == false) ? 0 : (int)$id;
	}

	public function paginaEliminar($id){
		$this->db->Execute("DELETE FROM plantilla_bloques WHERE pagina_id=" . (int)$id);
		return $this->db->Execute("DELETE FROM plantilla_paginas WHERE id=" . (int)$id);
	}

	// ------------------------------------------------------------ bloques
	public function bloques($pid){
		$l = $this->filas("SELECT * FROM plantilla_bloques WHERE pagina_id=" . (int)$pid . " ORDER BY orden, id");
		return $l === false ? array() : $l;
	}

	public function bloque($id){
		$rs = $this->db->Execute("SELECT * FROM plantilla_bloques WHERE id=" . (int)$id);
		return ($rs && !$rs->EOF) ? $rs->fields : false;
	}

	public function siguienteOrden($pid){
		$rs = $this->db->Execute("SELECT MAX(orden) AS m FROM plantilla_bloques WHERE pagina_id=" . (int)$pid);
		return ($rs && !$rs->EOF) ? ((int)$rs->fields['m'] + 1) : 1;
	}

	public function bloqueAgregar($entra){
		if($this->db->AutoExecute("plantilla_bloques", $entra, "INSERT") == false) return 0;
		return $this->ultimoId("plantilla_bloques");
	}

	public function bloqueEditar($id, $entra){
		return ($this->db->AutoExecute("plantilla_bloques", $entra, "UPDATE", "id=" . (int)$id) == false) ? 0 : (int)$id;
	}

	public function bloqueEliminar($id){
		return $this->db->Execute("DELETE FROM plantilla_bloques WHERE id=" . (int)$id);
	}

	public function bloqueMover($id, $dir){
		$b = $this->bloque($id);
		if(!$b) return false;
		$ids = array();
		foreach($this->bloques($b['pagina_id']) as $f) $ids[] = (int)$f['id'];
		$i = array_search((int)$id, $ids, true);
		$j = ($dir === 'subir') ? $i - 1 : $i + 1;
		if($i === false || $j < 0 || $j >= count($ids)) return true;
		$tmp = $ids[$i]; $ids[$i] = $ids[$j]; $ids[$j] = $tmp;
		foreach($ids as $n => $iid){ $this->db->Execute("UPDATE plantilla_bloques SET orden=" . ($n + 1) . " WHERE id=" . $iid); }
		return true;
	}
}
