<?php
class DB
{
    private $pdo;

    public function __construct()
    {
        include 'config/config.php';
        try {
            $this->pdo = new PDO("mysql:host=" . $host . ";dbname=" . $dbname, $usuario, $pwd);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $ex) {
            die("Error de conexión: " . $ex->getMessage());
        }
    }

    public function getPDO()
    {
        return $this->pdo;
    }
}
