<?php
require_once 'models/UsuariosModel.php';
require_once 'views/UsuariosView.php';

class UsuariosController
{
    private $model;
    private $view;

    public function __construct()
    {
        $this->model = new UsuariosModel();
        $this->view = new UsuariosView();
    }

    public function mostrarLogin($error = null)
    {
        $this->view->mostrarLogin($error);
    }

    public function validar()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $user = $_POST['usuario'];
            $pass = $_POST['password'];

            try {
                $usuario = $this->model->validarUsuario($user, $pass);

                if ($usuario) {
                    $_SESSION['usuario'] = $usuario['usuario'];
                    $_SESSION['id_usuario'] = $usuario['id'];


                    header("Location: index.php?controller=Hoteles&action=listar");
                    exit();
                } else {
                    $this->mostrarLogin("Credenciales incorrectas.");
                }
            } catch (Exception $e) {
                echo "<div class='error-message'>Error: " . $e->getMessage() . "</div>";
            }
        }
    }

    public function cerrarSesion()
    {
        session_destroy();
        header("Location: index.php");
    }

    public function mostrarRegistro()
    {
        $this->view->mostrarRegistro();
    }

    public function registrar()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            try {
                $user = $_POST['usuario'];
                $pass = $_POST['password'];
                $email = $_POST['email'];
                $dir = $_POST['direccion'];

                if (empty($user) || empty($pass)) throw new Exception("Rellena los campos obligatorios.");

                $this->model->registrarUsuario($user, $pass, $email, $dir);

                $this->mostrarLogin("¡Registro completado! Ya puedes entrar.");
            } catch (Exception $e) {
                $this->view->mostrarRegistro($e->getMessage());
            }
        }
    }
}
