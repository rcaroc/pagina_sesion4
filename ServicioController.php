<?php
require_once '../Config/conexion.php';
require_once '../models/ServicioDao.php';

//instanciar

$servicioDao=new ServicioDao($pdo);
$servicios=$servicioDao->listar_servicios();

//cargamos la vista de servicios

include '../views/servicios.php';

?>