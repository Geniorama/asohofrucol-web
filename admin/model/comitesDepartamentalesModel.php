<?php
class comitesDepartamentalesModel {

	public $db;

	function __construct() {
		$this->db = ADONewConnection(DB_TIPO);$this->db->debug = DB_DEBUG;
		$this->db->Connect(DB_SERVER,DB_USER,DB_CLAVE,DB_DB);$this->db->SetFetchMode(ADODB_FETCH_ASSOC);
	}

	function __destruct() {$this->db->close();}

	public function cantidad(){
		$sql="SELECT count(comitesDepartamentales.id) as son FROM comitesDepartamentales";
		$son=$this->db->Execute($sql);
		return $son->fields["son"];
	}

public function listarDepartamentos(){
$sql="SELECT * FROM departamentos ORDER BY departamento ASC";
return $this->db->Execute($sql);
}
	public function activos(){
		$sql="
			SELECT comitesDepartamentales.*
			FROM comitesDepartamentales
			WHERE comitesDepartamentales.estado=1";
		return $this->db->Execute($sql);
	}

	public function inactivos(){
		$sql="
			SELECT comitesDepartamentales.*
			FROM comitesDepartamentales
			WHERE comitesDepartamentales.estado=0";
		return $this->db->Execute($sql);
	}

	public function listar(){
		$sql="
			SELECT comitesDepartamentales.*,departamentos.departamento 
			FROM comitesDepartamentales  LEFT JOIN departamentos ON departamentos.id=comitesDepartamentales.departamento_id
			";
		return $this->db->Execute($sql);
	}

	public function ver($id){
		$sql="
			SELECT comitesDepartamentales.*
			FROM comitesDepartamentales 
			WHERE comitesDepartamentales.id = ".$id;
		return $this->db->Execute($sql);
	}

	public function filtrar($llega){
		$where="";
		if(isset($llega["nombre"]) && $llega["nombre"]!="")
			$where.="comitesDepartamentales.nombre like '%".$llega["nombre"]."%' AND ";
            
            		if(isset($llega["estado"]) && $llega["estado"]!=-1)
			$where.="comitesDepartamentales.estado = ".$llega["estado"]." AND ";
 
		$sql="
			SELECT comitesDepartamentales.*
			FROM comitesDepartamentales
			
			WHERE ".$where." 1=1
			";
		return $this->db->Execute($sql);
	}

	public function agregando($entra){
		if($this->db->AutoExecute("comitesDepartamentales",$entra,"INSERT")==false){return 0;}else{  
        return $this->db->Execute("SELECT MAX(id) AS id FROM comitesDepartamentales");
        
        
        }
	}

	public function editar($id){
		$sql="
			SELECT comitesDepartamentales.*
			FROM comitesDepartamentales 
			WHERE comitesDepartamentales.id = ".$id;
		return $this->db->Execute($sql);
	}

	public function editando($id,$entra){

		if($this->db->AutoExecute("comitesDepartamentales",$entra,"UPDATE","id=".$id)==false){return 0;}else{return $id;}
	}

	public function eliminar($id){
		return $this->db->Execute("DELETE FROM comitesDepartamentales WHERE id=".$id);
	}


}

