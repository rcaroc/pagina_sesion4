<?php
//creamos la clase 

class ServicioDao{

//declaramos lavariables
private $db;

// crear funcion _constructor
public function __construct($conexion)
{
    $this->db = $conexion;
}
  public function listar_servicios() {
        $stmt = $this->db->query("SELECT * FROM servicios ORDER BY nombre_servicio ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);

}

}
?>