<?php
class juntadirectivanacionalsModel {

	public $db;

	function __construct() {
		$this->db = ADONewConnection(DB_TIPO);$this->db->debug = DB_DEBUG;
		$this->db->Connect(DB_SERVER,DB_USER,DB_CLAVE,DB_DB);$this->db->SetFetchMode(ADODB_FETCH_ASSOC);
	}

	function __destruct() {$this->db->close();}

	public function cantidad(){
		$sql="SELECT count(juntadirectivanacionals.id) as son FROM juntadirectivanacionals";
		$son=$this->db->Execute($sql);
		return $son->fields["son"];
	}

	public function activos(){
		$sql="
			SELECT juntadirectivanacionals.*
			FROM juntadirectivanacionals
			WHERE juntadirectivanacionals.estado=1";
		return $this->db->Execute($sql);
	}

	public function inactivos(){
		$sql="
			SELECT juntadirectivanacionals.*
			FROM juntadirectivanacionals
			WHERE juntadirectivanacionals.estado=0";
		return $this->db->Execute($sql);
	}

	public function listar(){
		$sql="
			SELECT juntadirectivanacionals.*
			FROM juntadirectivanacionals ORDER BY orden ASC
			";
		return $this->db->Execute($sql);
	}

	public function ver($id){
		$sql="
			SELECT juntadirectivanacionals.*
			FROM juntadirectivanacionals 
			WHERE juntadirectivanacionals.id = ".$id;
		return $this->db->Execute($sql);
	}

	public function filtrar($llega){
		$where="";
		if(isset($llega["nombre"]) && $llega["nombre"]!="")
			$where.="juntadirectivanacionals.nombre like '%".$llega["nombre"]."%' AND ";
            
            		if(isset($llega["estado"]) && $llega["estado"]!=-1)
			$where.="juntadirectivanacionals.estado = ".$llega["estado"]." AND ";
 
		$sql="
			SELECT juntadirectivanacionals.*
			FROM juntadirectivanacionals
			
			WHERE ".$where." 1=1
			";
		return $this->db->Execute($sql);
	}

	public function agregando($entra){
		if($this->db->AutoExecute("juntadirectivanacionals",$entra,"INSERT")==false){return 0;}else{  
        return $this->db->Execute("SELECT MAX(id) AS id FROM juntadirectivanacionals");
        
        
        }
	}

	public function editar($id){
		$sql="
			SELECT juntadirectivanacionals.*
			FROM juntadirectivanacionals 
			WHERE juntadirectivanacionals.id = ".$id;
		return $this->db->Execute($sql);
	}

	public function editando($id,$entra){

		if($this->db->AutoExecute("juntadirectivanacionals",$entra,"UPDATE","id=".$id)==false){return 0;}else{return $id;}
	}

	public function eliminar($id){
		return $this->db->Execute("DELETE FROM juntadirectivanacionals WHERE id=".$id);
	}


}

