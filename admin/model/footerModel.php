<?php
// A·AS-7: footer del sitio (tablas footer_items y footer_datos, ver sql/2026-12-footer.sql).
class footerModel {

	public $db;

	function __construct() {
		$this->db = ADONewConnection(DB_TIPO);
		$this->db->debug = DB_DEBUG;
		$this->db->Connect(DB_SERVER, DB_USER, DB_CLAVE, DB_DB);
		$this->db->SetFetchMode(ADODB_FETCH_ASSOC);
	}
	function __destruct() {$this->db->close();}

	// Elementos de una sección, o false si la tabla no existe
	public function seccion($seccion){
		$rs = $this->db->Execute("SELECT * FROM footer_items WHERE seccion=" . $this->db->qstr($seccion) . " ORDER BY orden, id");
		if(!$rs) return false;
		$sale = array();
		while(!$rs->EOF){ $sale[] = $rs->fields; $rs->MoveNext(); }
		return $sale;
	}

	public function uno($id){
		$rs = $this->db->Execute("SELECT * FROM footer_items WHERE id=" . (int)$id);
		return ($rs && !$rs->EOF) ? $rs->fields : false;
	}

	public function siguienteOrden($seccion){
		$rs = $this->db->Execute("SELECT MAX(orden) AS m FROM footer_items WHERE seccion=" . $this->db->qstr($seccion));
		return ($rs && !$rs->EOF) ? ((int)$rs->fields['m'] + 1) : 1;
	}

	public function agregando($entra){
		if($this->db->AutoExecute("footer_items", $entra, "INSERT") == false) return 0;
		$rs = $this->db->Execute("SELECT MAX(id) AS id FROM footer_items");
		return ($rs && !$rs->EOF) ? (int)$rs->fields['id'] : 0;
	}

	public function editando($id, $entra){
		return ($this->db->AutoExecute("footer_items", $entra, "UPDATE", "id=" . (int)$id) == false) ? 0 : (int)$id;
	}

	public function eliminar($id){
		return $this->db->Execute("DELETE FROM footer_items WHERE id=" . (int)$id);
	}

	// Sube o baja un elemento dentro de su sección
	public function mover($id, $dir){
		$it = $this->uno($id);
		if(!$it) return false;
		$rs = $this->db->Execute("SELECT id FROM footer_items WHERE seccion=" . $this->db->qstr($it['seccion']) . " ORDER BY orden, id");
		$ids = array();
		while($rs && !$rs->EOF){ $ids[] = (int)$rs->fields['id']; $rs->MoveNext(); }
		$i = array_search((int)$id, $ids, true);
		$j = ($dir === 'subir') ? $i - 1 : $i + 1;
		if($i === false || $j < 0 || $j >= count($ids)) return true;
		$tmp = $ids[$i]; $ids[$i] = $ids[$j]; $ids[$j] = $tmp;
		foreach($ids as $n => $iid){ $this->db->Execute("UPDATE footer_items SET orden=" . ($n + 1) . " WHERE id=" . $iid); }
		return true;
	}

	// ------------------------------------------------------------ datos
	public function datos(){
		$rs = $this->db->Execute("SELECT clave, valor FROM footer_datos");
		if(!$rs) return false;
		$sale = array();
		while(!$rs->EOF){ $sale[trim($rs->fields['clave'])] = $rs->fields['valor']; $rs->MoveNext(); }
		return $sale;
	}

	public function guardarDato($clave, $valor){
		$q = $this->db->qstr($clave);
		$v = $this->db->qstr($valor);
		$rs = $this->db->Execute("SELECT COUNT(clave) AS n FROM footer_datos WHERE clave=" . $q);
		$existe = ($rs && !$rs->EOF && (int)$rs->fields['n'] > 0);
		$sql = $existe
			? "UPDATE footer_datos SET valor=" . $v . ", editado=GETDATE() WHERE clave=" . $q
			: "INSERT INTO footer_datos (clave, valor, editado) VALUES (" . $q . ", " . $v . ", GETDATE())";
		return $this->db->Execute($sql) ? 1 : 0;
	}
}
