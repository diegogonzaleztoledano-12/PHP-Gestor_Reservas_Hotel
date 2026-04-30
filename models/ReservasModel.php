<?php
require_once 'db/DB.php';

class ReservasModel
{
    private $db;

    public function __construct()
    {
        $conexion = new DB();
        $this->db = $conexion->getPDO();
    }

    public function guardarReserva($id_usuario, $id_habitacion, $f_entrada, $f_salida, $total)
    {
        try {
            $sql = "INSERT INTO reservas (id_usuario, id_habitacion, fecha_entrada, fecha_salida, precio_total) 
                    VALUES (:uid, :hid, :fin, :fout, :total)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':uid' => $id_usuario,
                ':hid' => $id_habitacion,
                ':fin' => $f_entrada,
                ':fout' => $f_salida,
                ':total' => $total
            ]);
        } catch (PDOException $e) {
            throw new Exception("Error al guardar la reserva: " . $e->getMessage());
        }
    }

    public function getReservasPorUsuario($id_usuario)
    {
        try {
            $sql = "SELECT r.*, h.nombre as nombre_hotel 
                    FROM reservas r 
                    JOIN habitaciones hab ON r.id_habitacion = hab.id
                    JOIN hoteles h ON hab.id_hotel = h.id
                    WHERE r.id_usuario = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $id_usuario]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception("Error al obtener tus reservas: " . $e->getMessage());
        }
    }
}
