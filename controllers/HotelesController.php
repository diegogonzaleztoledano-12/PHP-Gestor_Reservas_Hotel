<?php
require_once 'models/HotelesModel.php';
require_once 'views/HotelesView.php';

class HotelesController
{
    private $model;
    private $view;

    public function __construct()
    {
        $this->model = new HotelesModel();
        $this->view = new HotelesView();
    }

    public function listar()
    {
        if (!isset($_SESSION['usuario'])) {
            header("Location: index.php");
            exit();
        }

        try {
            $hoteles = $this->model->getHoteles();
            if (!$hoteles) {
                throw new Exception("No se encontraron hoteles disponibles.");
            }
            $this->view->mostrarListaHoteles($hoteles);
        } catch (Exception $e) {
            $error = $e->getMessage();
        }
    }
}
