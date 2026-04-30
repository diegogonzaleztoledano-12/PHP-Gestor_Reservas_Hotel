<?php
require_once 'db/DB.php';

class HotelesModel
{
    private $db;

    public function __construct()
    {
        $conexion = new DB();
        $this->db = $conexion->getPDO();
    }

    public function getHoteles()
    {
        try {
            $sql = "SELECT * FROM hoteles";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception("Error al obtener la lista de hoteles: " . $e->getMessage());
        }
    }
}
