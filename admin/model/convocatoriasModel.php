<?php
// A·AS-8 · G13: convocatorias, bloques del detalle, tipos y textos de la página.
// Tablas: sql/2026-12-convocatorias.sql
class convocatoriasModel {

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

	// ------------------------------------------------------------ convocatorias
	// Todas (publicadas o no), o false si la tabla no existe
	public function todas(){
		return $this->filas("SELECT c.*, (SELECT COUNT(id) FROM convocatoria_bloques b WHERE b.convocatoria_id=c.id) AS bloques FROM convocatorias c ORDER BY c.fecha DESC, c.id DESC");
	}

	public function una($id){
		$rs = $this->db->Execute("SELECT * FROM convocatorias WHERE id=" . (int)$id);
		return ($rs && !$rs->EOF) ? $rs->fields : false;
	}

	public function agregar($entra){
		if($this->db->AutoExecute("convocatorias", $entra, "INSERT") == false) return 0;
		return $this->ultimoId("convocatorias");
	}

	public function editar($id, $entra){
		return ($this->db->AutoExecute("convocatorias", $entra, "UPDATE", "id=" . (int)$id) == false) ? 0 : (int)$id;
	}

	public function eliminar($id){
		$this->db->Execute("DELETE FROM convocatoria_bloques WHERE convocatoria_id=" . (int)$id);
		return $this->db->Execute("DELETE FROM convocatorias WHERE id=" . (int)$id);
	}

	// Convocatorias antiguas publicadas como noticias (se listan como históricas)
	public function historicas(){
		$rs = $this->db->Execute("SELECT COUNT(id) AS n FROM noticias WHERE estado=1 AND tipo=2");
		return ($rs && !$rs->EOF) ? (int)$rs->fields['n'] : 0;
	}

	// ------------------------------------------------------------ bloques
	public function bloques($cid){
		$l = $this->filas("SELECT * FROM convocatoria_bloques WHERE convocatoria_id=" . (int)$cid . " ORDER BY orden, id");
		return $l === false ? array() : $l;
	}

	public function bloque($id){
		$rs = $this->db->Execute("SELECT * FROM convocatoria_bloques WHERE id=" . (int)$id);
		return ($rs && !$rs->EOF) ? $rs->fields : false;
	}

	public function siguienteOrden($cid){
		$rs = $this->db->Execute("SELECT MAX(orden) AS m FROM convocatoria_bloques WHERE convocatoria_id=" . (int)$cid);
		return ($rs && !$rs->EOF) ? ((int)$rs->fields['m'] + 1) : 1;
	}

	public function bloqueAgregar($entra){
		if($this->db->AutoExecute("convocatoria_bloques", $entra, "INSERT") == false) return 0;
		return $this->ultimoId("convocatoria_bloques");
	}

	public function bloqueEditar($id, $entra){
		return ($this->db->AutoExecute("convocatoria_bloques", $entra, "UPDATE", "id=" . (int)$id) == false) ? 0 : (int)$id;
	}

	public function bloqueEliminar($id){
		return $this->db->Execute("DELETE FROM convocatoria_bloques WHERE id=" . (int)$id);
	}

	public function bloqueMover($id, $dir){
		$b = $this->bloque($id);
		if(!$b) return false;
		$ids = array();
		foreach($this->bloques($b['convocatoria_id']) as $f) $ids[] = (int)$f['id'];
		$i = array_search((int)$id, $ids, true);
		$j = ($dir === 'subir') ? $i - 1 : $i + 1;
		if($i === false || $j < 0 || $j >= count($ids)) return true;
		$tmp = $ids[$i]; $ids[$i] = $ids[$j]; $ids[$j] = $tmp;
		foreach($ids as $n => $iid){ $this->db->Execute("UPDATE convocatoria_bloques SET orden=" . ($n + 1) . " WHERE id=" . $iid); }
		return true;
	}

	// ------------------------------------------------------------ tipos
	public function tipos($soloActivos = true){
		$l = $this->filas("SELECT * FROM convocatoria_tipos" . ($soloActivos ? " WHERE estado=1" : "") . " ORDER BY orden, nombre");
		return $l === false ? array() : $l;
	}

	public function usosTipos(){
		$u = array();
		foreach((array)$this->filas("SELECT tipo_id, COUNT(id) AS n FROM convocatorias GROUP BY tipo_id") as $f) $u[(int)$f['tipo_id']] = (int)$f['n'];
		return $u;
	}

	public function tipoAgregar($entra){
		return $this->db->AutoExecute("convocatoria_tipos", $entra, "INSERT") == false ? 0 : 1;
	}

	public function tipoEditar($id, $entra){
		return $this->db->AutoExecute("convocatoria_tipos", $entra, "UPDATE", "id=" . (int)$id) == false ? 0 : 1;
	}

	public function tipoEliminar($id){
		return $this->db->Execute("DELETE FROM convocatoria_tipos WHERE id=" . (int)$id);
	}

	// ------------------------------------------------------------ textos de la página
	public function datos(){
		$rs = $this->db->Execute("SELECT clave, valor FROM convocatorias_datos");
		if(!$rs) return false;
		$sale = array();
		while(!$rs->EOF){ $sale[trim($rs->fields['clave'])] = $rs->fields['valor']; $rs->MoveNext(); }
		return $sale;
	}

	public function guardarDato($clave, $valor){
		$q = $this->db->qstr($clave);
		$v = $this->db->qstr($valor);
		$rs = $this->db->Execute("SELECT COUNT(clave) AS n FROM convocatorias_datos WHERE clave=" . $q);
		$existe = ($rs && !$rs->EOF && (int)$rs->fields['n'] > 0);
		$sql = $existe
			? "UPDATE convocatorias_datos SET valor=" . $v . ", editado=GETDATE() WHERE clave=" . $q
			: "INSERT INTO convocatorias_datos (clave, valor, editado) VALUES (" . $q . ", " . $v . ", GETDATE())";
		return $this->db->Execute($sql) ? 1 : 0;
	}
}
