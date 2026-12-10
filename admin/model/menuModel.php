<?php
// A·AS-6: menú del sitio por entidad (tablas menu_items y menu_entidades, ver sql/2026-12-megamenu.sql).
class menuModel {

	public $db;

	function __construct() {
		$this->db = ADONewConnection(DB_TIPO);
		$this->db->debug = DB_DEBUG;
		$this->db->Connect(DB_SERVER, DB_USER, DB_CLAVE, DB_DB);
		$this->db->SetFetchMode(ADODB_FETCH_ASSOC);
	}
	function __destruct() {$this->db->close();}

	// Devuelve array( 'fnfh' => array(padres con 'hijos'), 'asohofrucol' => ... ) o false si la tabla no existe
	public function arbol(){
		$rs = $this->db->Execute("SELECT * FROM menu_items ORDER BY orden, id");
		if(!$rs) return false;
		$padres = array(); $hijos = array();
		while(!$rs->EOF){
			$f = $rs->fields;
			if(empty($f['padre_id'])){ $f['hijos'] = array(); $padres[] = $f; }
			else { $hijos[(int)$f['padre_id']][] = $f; }
			$rs->MoveNext();
		}
		$arbol = array('fnfh' => array(), 'asohofrucol' => array());
		foreach($padres as $p){
			$k = strtolower(trim($p['entidad']));
			if(!isset($arbol[$k])) continue;
			if(isset($hijos[(int)$p['id']])) $p['hijos'] = $hijos[(int)$p['id']];
			$arbol[$k][] = $p;
		}
		return $arbol;
	}

	public function uno($id){
		$rs = $this->db->Execute("SELECT * FROM menu_items WHERE id=" . (int)$id);
		return ($rs && !$rs->EOF) ? $rs->fields : false;
	}

	public function padres($entidad, $excepto = 0){
		$rs = $this->db->Execute("SELECT id, titulo FROM menu_items WHERE padre_id IS NULL AND entidad=" . $this->db->qstr($entidad) . " AND id<>" . (int)$excepto . " ORDER BY orden, id");
		$sale = array();
		while($rs && !$rs->EOF){ $sale[] = $rs->fields; $rs->MoveNext(); }
		return $sale;
	}

	public function cantidadHijos($id){
		$rs = $this->db->Execute("SELECT COUNT(id) AS son FROM menu_items WHERE padre_id=" . (int)$id);
		return ($rs && !$rs->EOF) ? (int)$rs->fields['son'] : 0;
	}

	public function siguienteOrden($entidad, $padre){
		$w = $padre ? "padre_id=" . (int)$padre : "padre_id IS NULL AND entidad=" . $this->db->qstr($entidad);
		$rs = $this->db->Execute("SELECT MAX(orden) AS m FROM menu_items WHERE " . $w);
		return ($rs && !$rs->EOF) ? ((int)$rs->fields['m'] + 1) : 1;
	}

	public function agregando($entra){
		if($this->db->AutoExecute("menu_items", $entra, "INSERT") == false) return 0;
		$rs = $this->db->Execute("SELECT MAX(id) AS id FROM menu_items");
		return ($rs && !$rs->EOF) ? (int)$rs->fields['id'] : 0;
	}

	public function editando($id, $entra){
		return ($this->db->AutoExecute("menu_items", $entra, "UPDATE", "id=" . (int)$id) == false) ? 0 : (int)$id;
	}

	public function eliminar($id){
		$this->db->Execute("DELETE FROM menu_items WHERE padre_id=" . (int)$id);
		return $this->db->Execute("DELETE FROM menu_items WHERE id=" . (int)$id);
	}

	// Sube o baja una opción entre sus hermanas (misma entidad y mismo nivel)
	public function mover($id, $dir){
		$it = $this->uno($id);
		if(!$it) return false;
		$w = !empty($it['padre_id']) ? "padre_id=" . (int)$it['padre_id'] : "padre_id IS NULL AND entidad=" . $this->db->qstr($it['entidad']);
		$rs = $this->db->Execute("SELECT id FROM menu_items WHERE " . $w . " ORDER BY orden, id");
		$ids = array();
		while($rs && !$rs->EOF){ $ids[] = (int)$rs->fields['id']; $rs->MoveNext(); }
		$i = array_search((int)$id, $ids, true);
		$j = ($dir === 'subir') ? $i - 1 : $i + 1;
		if($i === false || $j < 0 || $j >= count($ids)) return true;
		$tmp = $ids[$i]; $ids[$i] = $ids[$j]; $ids[$j] = $tmp;
		foreach($ids as $n => $iid){ $this->db->Execute("UPDATE menu_items SET orden=" . ($n + 1) . " WHERE id=" . $iid); }
		return true;
	}

	// ----------------------------------------------------------- entidades
	public function entidades(){
		$rs = $this->db->Execute("SELECT * FROM menu_entidades ORDER BY orden, id");
		$sale = array();
		while($rs && !$rs->EOF){ $sale[strtolower(trim($rs->fields['clave']))] = $rs->fields; $rs->MoveNext(); }
		return $sale;
	}

	public function editandoEntidad($clave, $entra){
		return ($this->db->AutoExecute("menu_entidades", $entra, "UPDATE", "clave=" . $this->db->qstr($clave)) == false) ? 0 : 1;
	}
}
