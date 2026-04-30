<?php
require_once 'db/DB.php';

class HabitacionesModel
{
    private $db;

    public function __construct()
    {
        $conexion = new DB();
        $this->db = $conexion->getPDO();
    }

    public function getHabitacionesPorHotel($id_hotel)
    {
        try {
            $sql = "SELECT * FROM habitaciones WHERE id_hotel = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id_hotel);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception(message: "Error al obtener la lista de habitaciones: " . $e->getMessage());
        }
    }

    public function getHabitacionPorId($id)
    {
        $sql = "SELECT * FROM habitaciones WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function getHotelById($id)
    {
        $sql = "SELECT nombre FROM hoteles WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
