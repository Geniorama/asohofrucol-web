<?php
class leyesydecretosModel {

	public $db;

	function __construct() {
		$this->db = ADONewConnection(DB_TIPO);$this->db->debug = DB_DEBUG;
		$this->db->Connect(DB_SERVER,DB_USER,DB_CLAVE,DB_DB);$this->db->SetFetchMode(ADODB_FETCH_ASSOC);
	}

	function __destruct() {$this->db->close();}

	public function cantidad(){
		$sql="SELECT count(leyesydecretos.id) as son FROM leyesydecretos";
		$son=$this->db->Execute($sql);
		return $son->fields["son"];
	}

	public function activos(){
		$sql="
			SELECT leyesydecretos.*
			FROM leyesydecretos
			WHERE leyesydecretos.estado=1";
		return $this->db->Execute($sql);
	}

	public function inactivos(){
		$sql="
			SELECT leyesydecretos.*
			FROM leyesydecretos
			WHERE leyesydecretos.estado=0";
		return $this->db->Execute($sql);
	}

	public function listar(){
		$sql="
			SELECT leyesydecretos.*
			FROM leyesydecretos
			";
		return $this->db->Execute($sql);
	}

	public function ver($id){
		$sql="
			SELECT leyesydecretos.*
			FROM leyesydecretos 
			WHERE leyesydecretos.id = ".$id;
		return $this->db->Execute($sql);
	}

	public function filtrar($llega){
		$where="";
		if(isset($llega["nombre"]) && $llega["nombre"]!="")
			$where.="leyesydecretos.nombre like '%".$llega["nombre"]."%' AND ";
            
            		if(isset($llega["estado"]) && $llega["estado"]!=-1)
			$where.="leyesydecretos.estado = ".$llega["estado"]." AND ";
            	if(isset($llega["seccion"]) && $llega["seccion"]!=-1)
			$where.="leyesydecretos.seccion = ".$llega["seccion"]." AND ";
 
		$sql="
			SELECT leyesydecretos.*
			FROM leyesydecretos
			
			WHERE ".$where." 1=1
			";
		return $this->db->Execute($sql);
	}

	public function agregando($entra){
		if($this->db->AutoExecute("leyesydecretos",$entra,"INSERT")==false){return 0;}else{  
        return $this->db->Execute("SELECT MAX(id) AS id FROM leyesydecretos");
        
        
        }
	}

	public function editar($id){
		$sql="
			SELECT leyesydecretos.*
			FROM leyesydecretos 
			WHERE leyesydecretos.id = ".$id;
		return $this->db->Execute($sql);
	}

	public function editando($id,$entra){

		if($this->db->AutoExecute("leyesydecretos",$entra,"UPDATE","id=".$id)==false){return 0;}else{return $id;}
	}

	public function eliminar($id){
		return $this->db->Execute("DELETE FROM leyesydecretos WHERE id=".$id);
	}


}

