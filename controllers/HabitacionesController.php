<?php
require_once 'models/HabitacionesModel.php';
require_once 'views/HabitacionesView.php';

class HabitacionesController
{
    private $model;
    private $view;

    public function __construct()
    {
        $this->model = new HabitacionesModel();
        $this->view = new HabitacionesView();
    }

    public function listar()
    {
        if (!isset($_SESSION['usuario'])) {
            header("Location: index.php");
            exit();
        }

        try {
            $id_hotel = $_GET['id_hotel'] ?? null;
            if (!$id_hotel) throw new Exception("Hotel no especificado.");

            $hotelData = $this->model->getHotelById($id_hotel);

            $nombreHotel = $hotelData['nombre'] ?? "Hotel no encontrado";

            $habitaciones = $this->model->getHabitacionesPorHotel($id_hotel);

            $this->view->mostrarListaHabitaciones($habitaciones, $nombreHotel);
        } catch (Exception $e) {
            echo "<div class='error-message'>Error: " . $e->getMessage() . "</div>";
        }
    }
}
