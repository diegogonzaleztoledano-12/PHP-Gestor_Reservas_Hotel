<?php
require_once 'db/DB.php';
class UsuariosModel
{
    private $db;

    public function __construct()
    {
        $conexion = new DB();
        $this->db = $conexion->getPDO();
    }

    public function validarUsuario($user, $pass)
    {
        try {
            $sql = "SELECT * FROM usuarios WHERE usuario = :user AND password = :pass";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':user', $user);
            $stmt->bindParam(':pass', $pass);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception(message: "Error al obtener la lista de usuarios: " . $e->getMessage());
        }
    }

    public function registrarUsuario($user, $pass, $email, $dir)
    {
        try {
            $check = $this->db->prepare("SELECT id FROM usuarios WHERE email = :e");
            $check->execute([':e' => $email]);

            if ($check->fetch()) {
                throw new Exception("Ese correo electrónico ya está registrado. Usa otro.");
            }

            $sql = "INSERT INTO usuarios (usuario, password, email, direccion) 
                VALUES (:u, :p, :e, :d)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':u' => $user,
                ':p' => $pass,
                ':e' => $email,
                ':d' => $dir
            ]);

            return true;
        } catch (PDOException $e) {
            throw new Exception("Error al registrar: " . $e->getMessage());
        }
    }
}
