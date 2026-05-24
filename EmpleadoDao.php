<?php
// models/Empleado.php
class EmpleadoDao {
    private $db;

    public function __construct($conexion) {
        $this->db = $conexion;
    }

    /**
     * Obtiene todos los empleados ordenados por nombre
     *  CRUD
     */
    public function listar() {
        $stmt = $this->db->query("SELECT * FROM empleados ORDER BY nombre ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Registrar empleado
    public function registrar($dni, $nombre, $correo){
        try{
            $sql="insert into empleados (dni, nombre, correo) values(?,?,?)";
            $stmt=$this->db->prepare($sql);
            return $stmt->execute([$dni, $nombre, $correo]);
        }catch (PDOException $e){
            return false;
        }
    }
}
?>