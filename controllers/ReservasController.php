<?php
require_once 'models/ReservasModel.php';
require_once 'models/HabitacionesModel.php';
require_once 'views/ReservasView.php';

class ReservasController
{
    private $model;
    private $view;

    public function __construct()
    {
        $this->model = new ReservasModel();
        $this->view = new ReservasView();
    }

    public function mostrarFormulario()
    {
        if (!isset($_SESSION['usuario'])) {
            header("Location: index.php");
            exit();
        }
        try {
            $id_habitacion = $_GET['id_habitacion'] ?? null;
            if (!$id_habitacion) throw new Exception("No se ha seleccionado ninguna habitación.");
            $this->view->mostrarFormulario($id_habitacion);
        } catch (Exception $e) {
            echo "<div class='error-message'>Error: " . $e->getMessage() . "</div>";
        }
    }

    public function revisar()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            try {
                $f_entrada = new DateTime($_POST['fecha_entrada']);
                $f_salida = new DateTime($_POST['fecha_salida']);
                $diferencia = $f_entrada->diff($f_salida);
                $dias = $diferencia->days;

                if ($f_salida <= $f_entrada) throw new Exception("La fecha de salida debe ser posterior a la de entrada.");

                $hModel = new HabitacionesModel();
                $habitacion = $hModel->getHabitacionPorId($_POST['id_habitacion']);
                $total = $dias * $habitacion['precio_noche'];

                $resumen = [
                    'id_habitacion' => $_POST['id_habitacion'],
                    'usuario' => $_SESSION['usuario'],
                    'fecha_entrada' => $_POST['fecha_entrada'],
                    'fecha_salida' => $_POST['fecha_salida'],
                    'dias' => $dias,
                    'precio_total' => $total
                ];

                $this->view->mostrarResumen($resumen);
            } catch (Exception $e) {
                $_SESSION['error'] = $e->getMessage();
                header("Location: index.php?controller=Reservas&action=mostrarFormulario&id_habitacion=" . $_POST['id_habitacion']);
                exit;
            }
        }
    }

    public function confirmar()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            try {
                $this->model->guardarReserva(
                    $_SESSION['id_usuario'],
                    $_POST['id_habitacion'],
                    $_POST['fecha_entrada'],
                    $_POST['fecha_salida'],
                    $_POST['precio_total']
                );

                echo "<div class='container'><h1>¡Reserva Realizada!</h1><p>Su estancia ha sido registrada con éxito.</p>";
                echo "<a href='index.php?controller=Reservas&action=listar' class='btn'>Ver Mis Reservas</a></div>";
            } catch (Exception $e) {
                echo "<div class='error-message'>Error al confirmar: " . $e->getMessage() . "</div>";
            }
        }
    }

    public function listar()
    {
        if (!isset($_SESSION['id_usuario'])) header("Location: index.php");
        $reservas = $this->model->getReservasPorUsuario($_SESSION['id_usuario']);
        $this->view->mostrarMisReservas($reservas);
    }
}
