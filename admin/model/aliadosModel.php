<?php
class aliadosModel {

	public $db;

	function __construct() {
		$this->db = ADONewConnection(DB_TIPO);$this->db->debug = DB_DEBUG;
		$this->db->Connect(DB_SERVER,DB_USER,DB_CLAVE,DB_DB);$this->db->SetFetchMode(ADODB_FETCH_ASSOC);
	}

	function __destruct() {$this->db->close();}

	public function cantidad(){
		$sql="SELECT count(aliados.id) as son FROM aliados";
		$son=$this->db->Execute($sql);
		return $son->fields["son"];
	}

	public function activos(){
		$sql="
			SELECT aliados.*
			FROM aliados
			WHERE aliados.estado=1";
		return $this->db->Execute($sql);
	}

	public function inactivos(){
		$sql="
			SELECT aliados.*
			FROM aliados
			WHERE aliados.estado=0";
		return $this->db->Execute($sql);
	}

	public function listar(){
		$sql="
			SELECT aliados.*
			FROM aliados ORDER BY orden ASC
			";
		return $this->db->Execute($sql);
	}

	public function ver($id){
		$sql="
			SELECT aliados.*
			FROM aliados 
			WHERE aliados.id = ".$id;
		return $this->db->Execute($sql);
	}

	public function filtrar($llega){
		$where="";
		if(isset($llega["nombre"]) && $llega["nombre"]!="")
			$where.="aliados.nombre like '%".$llega["nombre"]."%' AND ";
            
            		if(isset($llega["estado"]) && $llega["estado"]!=-1)
			$where.="aliados.estado = ".$llega["estado"]." AND ";
 
		$sql="
			SELECT aliados.*
			FROM aliados
			
			WHERE ".$where." 1=1
			";
		return $this->db->Execute($sql);
	}

	public function agregando($entra){
		if($this->db->AutoExecute("aliados",$entra,"INSERT")==false){return 0;}else{  
        return $this->db->Execute("SELECT MAX(id) AS id FROM aliados");
        
        
        }
	}

	public function editar($id){
		$sql="
			SELECT aliados.*
			FROM aliados 
			WHERE aliados.id = ".$id;
		return $this->db->Execute($sql);
	}

	public function editando($id,$entra){

		if($this->db->AutoExecute("aliados",$entra,"UPDATE","id=".$id)==false){return 0;}else{return $id;}
	}

	public function eliminar($id){
		return $this->db->Execute("DELETE FROM aliados WHERE id=".$id);
	}


}

