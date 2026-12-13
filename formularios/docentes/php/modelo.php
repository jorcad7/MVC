<?php
require_once("../../../conexion/conexion.php");
class clase_docentes
{   private $db;
    public $vl_id;
    public $vl_cedula;
    public $vl_nombres;
    public $vl_apellidos;
    public function __construct()
    {
        $this->vl_id="";
        $this->vl_cedula="";
        $this->vl_nombres="";
        $this->vl_apellidos="";
        $this->db = (new Conexion())->getConexion();
    }
   
    public function _consultartodo($valor){
        if($valor=='')
        {
            $dmlsentencia="select * from sga_docentes";
        }
        else
        {
            $dmlsentencia="select * from sga_docentes where doc_nombres like '%".$valor."%'";
        }
        $registros = $this->db->query($dmlsentencia);
        return $registros;
    }
   
    public function _consultarcodigo($valor){
    
        $dmlsentencia="SELECT * FROM sga_docentes WHERE doc_id = " .$valor;
        $registros = $this->db->query($dmlsentencia);
        return $registros;
    }
    public function _insertar($vl_nombre, $vl_apellidos, $vl_cedula)
    {
        $dmlsentencia = "INSERT INTO sga_docentes (doc_nombres, doc_apellidos, doc_cedula)
                        VALUES ('" . $vl_nombre . "', '" . $vl_apellidos . "', '" . $vl_cedula . "')";
        $registros = $this->db->query($dmlsentencia);
        return $registros;
    }

    public function _eliminar($valor)
    {
        $dmlsentencia = "DELETE FROM sga_docentes WHERE doc_id = " . $valor;
        $registros = $this->db->query($dmlsentencia);
        return $registros;
    }

    public function _actualizar($nom, $ape, $ced, $id)
    {
        $dmlsentencia = "UPDATE sga_docentes
                        SET doc_nombres = '" . $nom . "',
                            doc_apellidos = '" . $ape . "',
                            doc_cedula = '" . $ced . "' 
                        WHERE doc_id = " . $id;
        $registros = $this->db->query($dmlsentencia);
        return $registros;
    }

}
?>