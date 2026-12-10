<?php
class archivosAgriculturaModel
{
    public $db;

    function __construct()
    {
        $this->db = ADONewConnection(DB_TIPO);
        $this->db->debug = DB_DEBUG;
        $this->db->Connect(DB_SERVER, DB_USER, DB_CLAVE, DB_DB);
        $this->db->SetFetchMode(ADODB_FETCH_ASSOC);
    }

    function __destruct()
    {
        $this->db->close();
    }

    public function cantidad()
    {
        $sql = "SELECT count(archivosAgricultura.id) as son FROM archivosAgricultura";
        $son = $this->db->Execute($sql);
        return $son->fields["son"];
    }

    public function activos()
    {
        $sql = "
            SELECT archivosAgricultura.*
            FROM archivosAgricultura
            WHERE archivosAgricultura.estado=1";
        return $this->db->Execute($sql);
    }

    public function inactivos()
    {
        $sql = "
            SELECT archivosAgricultura.*
            FROM archivosAgricultura
            WHERE archivosAgricultura.estado=0";
        return $this->db->Execute($sql);
    }

    public function listar()
    {
        if ($_SESSION['JC_Perfil'] == 100) { // Superadmin
            $sql = "SELECT archivosAgricultura.* FROM archivosAgricultura";
        } else {
            $secciones = array_map(function($s) { return "'$s'"; }, $_SESSION['arrsecciones']);
            $sql = "
                SELECT archivosAgricultura.*
                FROM archivosAgricultura
                WHERE archivosAgricultura.seccion IN (" . implode(",", $secciones) . ") OR archivosAgricultura.seccion is null
            ";
        }
        return $this->db->Execute($sql);
    }

    public function ver($id)
    {
        $sql = "
            SELECT archivosAgricultura.*
            FROM archivosAgricultura 
            WHERE archivosAgricultura.id = " . $id;
        return $this->db->Execute($sql);
    }

    public function filtrar($llega)
    {
        $where = "";
        if (isset($llega["nombre"]) && $llega["nombre"] != "")
            $where .= "archivosAgricultura.nombre like '%" . $llega["nombre"] . "%' AND ";

        if (isset($llega["estado"]) && $llega["estado"] != -1)
            $where .= "archivosAgricultura.estado = " . $llega["estado"] . " AND ";
        if (isset($llega["seccion"]) && $llega["seccion"] != -1)
            $where .= "archivosAgricultura.seccion = '" . $llega["seccion"] . "' AND ";

        $secciones = array_map(function($s) { return "'" . $s . "'"; }, $_SESSION['arrsecciones']);
        $sql = "
            SELECT archivosAgricultura.*
            FROM archivosAgricultura
            WHERE " . $where . " archivosAgricultura.seccion IN (" . implode(",", $secciones) . ") OR archivosAgricultura.seccion is null
            ";

        if (isset($llega["seccion"]) && $llega["seccion"] != -1) {
            $sql = "
            SELECT archivosAgricultura.*
            FROM archivosAgricultura
            WHERE " . $where . " archivosAgricultura.seccion IN (" . implode(",", $secciones) . ")";
        }
        return $this->db->Execute($sql);
    }

    public function agregando($entra)
    {
        if ($this->db->AutoExecute("archivosAgricultura", $entra, "INSERT") == false) {
            return 0;
        } else {
            return $this->db->Execute("SELECT MAX(id) AS id FROM archivosAgricultura");
        }
    }

    public function editar($id)
    {
        $sql = "
            SELECT archivosAgricultura.*
            FROM archivosAgricultura 
            WHERE archivosAgricultura.id = " . $id;
        return $this->db->Execute($sql);
    }

    public function editando($id, $entra)
    {
        if ($this->db->AutoExecute("archivosAgricultura", $entra, "UPDATE", "id=" . $id) == false) {
            return 0;
        } else {
            return $id;
        }
    }

    public function eliminar($id)
    {
        return $this->db->Execute("DELETE FROM archivosAgricultura WHERE id=" . $id);
    }
} 