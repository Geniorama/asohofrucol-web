<?php
// Modelo compartido de los módulos de PNFH (caracterización y líneas productivas). Requiere $GLOBALS['db'].
if(!function_exists('as_mod_esc')){
	function as_mod_esc($a){ $r = array(); foreach((array)$a as $v){ $r[] = str_replace("'", "''", (string)$v); } return $r; }
}
if(!function_exists('as_mod_col')){
	function as_mod_col($c){ return in_array($c, array('programa', 'ano', 'departamento', 'ejecutor', 'linea', 'intervalo', 'col2', 'col3', 'col4', 'col5', 'col8', 'col11'), true) ? $c : 'departamento'; }
}
if(!class_exists("pnfhReportesModel")){
class pnfhReportesModel{

	public $db;

	function __construct(){
		// Reutiliza la conexión de config.php (antes repetía servidor y credenciales de producción)
		$this->db = $GLOBALS['db'];
	}


	public function reportearea($programa, $ano,$departamento, $linea, $intervalo, $tipor){
		$where = "";
		if(is_array($ano) && count($ano) > 0){$where .= " AND ano IN ('" . implode("','", as_mod_esc($ano)) . "')";}
		if(is_array($intervalo) && count($intervalo) > 0){$where .= " AND intervalo IN ('" . implode("','", as_mod_esc($intervalo)) . "')";}
		if(is_array($departamento) && count($departamento) > 0){$where .= " AND departamento IN ('" . implode("','", as_mod_esc($departamento)) . "')";}
		if(is_array($linea) && count($linea) > 0){$where .= " AND linea IN ('" . implode("','", as_mod_esc($linea)) . "')";}
		$sql = "SELECT SUM(area) as total FROM area WHERE " . as_mod_col($tipor) . " = '" . str_replace("'", "''", (string)$programa) . "' " . $where;
		return $this->db->Execute($sql);
	}


	public function reportecaract($programa,$ano, $genero,$departamento, $edad, $escolaridad,$etnia, $tipor){
		$where = "";
		if(is_array($ano) && count($ano) > 0){$where .= " AND col2 IN ('" . implode("','", as_mod_esc($ano)) . "')";}
		if(is_array($genero) && count($genero) > 0){$where .= " AND col4 IN ('" . implode("','", as_mod_esc($genero)) . "')";}
		if(is_array($edad) && count($edad) > 0){$where .= " AND col11 IN ('" . implode("','", as_mod_esc($edad)) . "')";}
		if(is_array($departamento) && count($departamento) > 0){$where .= " AND col3 IN ('" . implode("','", as_mod_esc($departamento)) . "')";}
		if(is_array($escolaridad) && count($escolaridad) > 0){$where .= " AND col5 IN ('" . implode("','", as_mod_esc($escolaridad)) . "')";}
		if(is_array($etnia) && count($etnia) > 0){$where .= " AND col8 IN ('" . implode("','", as_mod_esc($etnia)) . "')";}
		$sql = "SELECT count(*) as total FROM caracterizacion WHERE " . as_mod_col($tipor) . " = '" . str_replace("'", "''", (string)$programa) . "' " . $where;
		return $this->db->Execute($sql);
	}

	public function reportevictima($programa,$ano, $genero,$departamento, $edad, $escolaridad,$etnia, $tipor){
		$where = "";
		if(is_array($ano) && count($ano) > 0){$where .= " AND col2 IN ('" . implode("','", as_mod_esc($ano)) . "')";}
		if(is_array($genero) && count($genero) > 0){$where .= " AND col4 IN ('" . implode("','", as_mod_esc($genero)) . "')";}
		if(is_array($edad) && count($edad) > 0){$where .= " AND col11 IN ('" . implode("','", as_mod_esc($edad)) . "')";}
		if(is_array($departamento) && count($departamento) > 0){$where .= " AND col3 IN ('" . implode("','", as_mod_esc($departamento)) . "')";}
		if(is_array($escolaridad) && count($escolaridad) > 0){$where .= " AND col5 IN ('" . implode("','", as_mod_esc($escolaridad)) . "')";}
		if(is_array($etnia) && count($etnia) > 0){$where .= " AND col8 IN ('" . implode("','", as_mod_esc($etnia)) . "')";}
		$sql = "SELECT count(*) as total FROM caracterizacion WHERE col10='Si' AND " . as_mod_col($tipor) . " = '" . str_replace("'", "''", (string)$programa) . "' " . $where;
		return $this->db->Execute($sql);
	}

	public function reportedesplazado($programa,$ano, $genero,$departamento, $edad, $escolaridad,$etnia, $tipor){
		$where = "";
		if(is_array($ano) && count($ano) > 0){$where .= " AND col2 IN ('" . implode("','", as_mod_esc($ano)) . "')";}
		if(is_array($genero) && count($genero) > 0){$where .= " AND col4 IN ('" . implode("','", as_mod_esc($genero)) . "')";}
		if(is_array($edad) && count($edad) > 0){$where .= " AND col11 IN ('" . implode("','", as_mod_esc($edad)) . "')";}
		if(is_array($departamento) && count($departamento) > 0){$where .= " AND col3 IN ('" . implode("','", as_mod_esc($departamento)) . "')";}
		if(is_array($escolaridad) && count($escolaridad) > 0){$where .= " AND col5 IN ('" . implode("','", as_mod_esc($escolaridad)) . "')";}
		if(is_array($etnia) && count($etnia) > 0){$where .= " AND col8 IN ('" . implode("','", as_mod_esc($etnia)) . "')";}
		$sql = "SELECT count(*) as total FROM caracterizacion WHERE col9='Si' AND " . as_mod_col($tipor) . " = '" . str_replace("'", "''", (string)$programa) . "' " . $where;
		return $this->db->Execute($sql);
	}

	//public function ano(){$sql = "SELECT ano  FROM area GROUP BY ano";return $this->db->Execute($sql);} **//agrupar sin ordenar
  //public function linea(){$sql = "SELECT linea FROM area WHERE LEN(linea)<22  GROUP BY linea";return $this->db->Execute($sql);} **//agrupar sin ordenar
  //public function departamento(){$sql = "SELECT departamento  FROM area GROUP BY departamento";return $this->db->Execute($sql);} **//agrupar sin ordenar

  public function ano(){$sql = "SELECT DISTINCT ano FROM area ORDER BY ano ASC";return $this->db->Execute($sql);}  
  public function linea(){$sql = "SELECT DISTINCT linea FROM area WHERE LEN(linea)<22  ORDER BY linea ASC";return $this->db->Execute($sql);}
  public function departamento(){$sql = "SELECT DISTINCT departamento  FROM area ORDER BY departamento ASC";return $this->db->Execute($sql);}
  public function intervalo(){$sql = "SELECT intervalo  FROM area GROUP BY intervalo";return $this->db->Execute($sql);}


	//public function ano1(){$sql = "SELECT col2  FROM caracterizacion GROUP BY col2";return $this->db->Execute($sql);} **//agrupar sin ordenar
  //public function departamento1(){$sql = "SELECT col3  FROM caracterizacion GROUP BY col3";return $this->db->Execute($sql);}  **//agrupar sin ordenar
  //public function escolaridad(){$sql = "SELECT col5  FROM caracterizacion GROUP BY col5";return $this->db->Execute($sql);} **//agrupar sin ordenar

  public function ano1(){$sql = "SELECT DISTINCT col2 FROM caracterizacion ORDER BY col2 ASC";return $this->db->Execute($sql);}
  public function departamento1(){$sql = "SELECT DISTINCT col3  FROM caracterizacion ORDER BY col3 ASC";return $this->db->Execute($sql);}
	public function genero(){$sql = "SELECT col4  FROM caracterizacion GROUP BY col4";return $this->db->Execute($sql);}
  public function escolaridad(){$sql = "SELECT DISTINCT col5  FROM caracterizacion ORDER BY col5 ASC";return $this->db->Execute($sql);}
	public function edad(){$sql = "SELECT col11  FROM caracterizacion GROUP BY col11";return $this->db->Execute($sql);}
	public function etnia(){$sql = "SELECT col8  FROM caracterizacion GROUP BY col8";return $this->db->Execute($sql);}	

	public function programa($tipoprog = "departamento"){
		//if($tipoprog == "intervalo"){$sql = "SELECT intervalo FROM area GROUP BY intervalo";}
		//if($tipoprog == "ano"){$sql = "SELECT ano  FROM area GROUP BY ano";} **Orden cronologico vista año
		//if($tipoprog == "departamento"){$sql = "SELECT departamento FROM area GROUP BY departamento";} **Orden alfabetico vista departamento    
		//if($tipoprog == "linea"){$sql = "SELECT linea FROM area WHERE LEN(linea)<22  GROUP BY linea";} **Orden alfabetico vista linea

    if($tipoprog == "intervalo"){$sql = "SELECT DISTINCT intervalo FROM area ORDER BY intervalo ASC";}
		if($tipoprog == "ano"){$sql = "SELECT DISTINCT ano  FROM area ORDER BY ano ASC";}		
    if($tipoprog == "departamento"){$sql = "SELECT DISTINCT departamento FROM area ORDER BY departamento ASC";}
		if($tipoprog == "linea"){$sql = "SELECT DISTINCT linea FROM area WHERE LEN(linea)<22 ORDER BY linea ASC";}

	return $this->db->Execute($sql);
	}

	public function programa2($tipoprog = "col2"){
		//if($tipoprog == "col2"){$sql = "SELECT col2 FROM caracterizacion GROUP BY col2";} **Orden cronologico vista año
    //if($tipoprog == "col3"){$sql = "SELECT col3  FROM caracterizacion GROUP BY col3";} **Orden alfabetico vista departamento 
		//if($tipoprog == "col4"){$sql = "SELECT col4 FROM caracterizacion GROUP BY col4";} **Orden alfabetico vista genero 
		//if($tipoprog == "col5"){$sql = "SELECT col5 FROM caracterizacion GROUP BY col5";} **Orden alfabetico vista escolaridad 
		//if($tipoprog == "col11"){$sql = "SELECT col11 FROM caracterizacion GROUP BY col11";} **Orden alfabetico vista edad 
		//if($tipoprog == "col8"){$sql = "SELECT col8 FROM caracterizacion GROUP BY col8";} **Orden alfabetico vista etnia 

    if($tipoprog == "col2"){$sql = "SELECT DISTINCT col2 FROM caracterizacion ORDER BY col2 ASC";}
    if($tipoprog == "col3"){$sql = "SELECT DISTINCT col3  FROM caracterizacion ORDER BY col3 ASC";}
		if($tipoprog == "col4"){$sql = "SELECT DISTINCT col4 FROM caracterizacion ORDER BY col4 ASC";}
		if($tipoprog == "col5"){$sql = "SELECT DISTINCT col5 FROM caracterizacion ORDER BY col5 ASC";}
		if($tipoprog == "col11"){$sql = "SELECT DISTINCT col11 FROM caracterizacion ORDER BY col11 ASC";}
		if($tipoprog == "col8"){$sql = "SELECT DISTINCT col8 FROM caracterizacion ORDER BY col8 ASC";}

		return $this->db->Execute($sql);
	}

}
}
