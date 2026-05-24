<?php
// Controllers/EmpleadoController.php
require_once '../Config/conexion.php'; 
require_once '../models/EmpleadoDao.php';

// 1. Verificamos sesión
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$empleadoDao = new EmpleadoDao($pdo);

// ==========================================
// LÓGICA DE REGISTRO (Proceso)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_guardar'])) {
    
    // Capturamos los datos del formulario (names del HTML)
    $dni    = trim($_POST['dni']);
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);

    // Llamamos al método del modelo (debes tenerlo creado en EmpleadoDao.php)
    if ($empleadoDao->registrar($dni, $nombre, $correo)) {
        // Si guarda, refrescamos el controlador para ver al nuevo empleado en la lista
        header("Location: EmpleadoController.php?msj=registrado");
        exit();
    } else {
        $error = "No se pudo registrar. Verifique si el DNI ya existe.";
    }
}

// ==========================================
// LÓGICA DE LISTADO (Salida)
// ==========================================
$lista_empleados = $empleadoDao->listar();

// 4. Cargamos la vista
include '../views/Empleado.php';