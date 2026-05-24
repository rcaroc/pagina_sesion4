<?php
// models/UsuarioDao.php
class UsuarioDao {
    private $db;

    public function __construct($conexion) {
        $this->db = $conexion;
    }

    /**
     * Busca un usuario específico por su nombre de usuario.
     * Importante para el Login (Sesión 6).
     */
    public function buscarUsuario($nombre_usuario) {

        // 1. Usamos prepare() porque enviamos un parámetro (?)
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE usuario = ?");
        
        // 2. Ejecutamos pasando el valor que recibimos por parámetro
        $stmt->execute([$nombre_usuario]);
        
        // 3. Retornamos el resultado
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
