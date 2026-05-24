<?php
// Controllers/LoginController.php
require_once '../Config/conexion.php';
// CORRECCIÓN: Asegúrate de que este archivo exista exactamente con este nombre en la carpeta models
require_once '../models/UsuarioDao.php';
// 
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = trim($_POST['usuario']);
    $pass = trim($_POST['password']);

    // Instanciamos la clase con el nombre exacto definido en models/UsuarioDao.php
    $usuarioModel = new UsuarioDao($pdo);

    // El método debe existir dentro de la clase UsuarioDao
    $datos_usuario = $usuarioModel->buscarUsuario($user);

    if ($datos_usuario && password_verify($pass, $datos_usuario['password'])) {
        $_SESSION['usuario_id'] = $datos_usuario['id'];
        $_SESSION['nombre'] = $datos_usuario['nombre_completo'];

        header("Location: ../views/index.php");
        exit();
    } else {
        $error = "Usuario o contraseña incorrectos.";
        include '../views/login.php';
    }
} else {
    include '../views/login.php';
}
