<?php
require_once 'models/Monitoreo.php';

class MonitoreoController {
    private $modelo;

    public function __construct() {
        $this->modelo = new Monitoreo();
    }

    public function index() {
        $monitoreos = $this->modelo->obtenerTodos();
        require 'views/monitoreo/index.php';
    }

    public function crear() {
        require 'views/monitoreo/crear.php';
    }

    public function guardar() {
        $datos = [
            'fecha' => $_POST['fecha'],
            'temperatura' => $_POST['temperatura'],
            'humedad' => $_POST['humedad'],
            'colmena_id' => $_POST['colmena_id']
        ];
        $this->modelo->insertar($datos);
        header('Location: index.php?controlador=monitoreo&accion=index');
    }

    public function editar() {
        $id = $_GET['id'];
        $monitoreo = $this->modelo->obtenerPorId($id);
        require 'views/monitoreo/editar.php';
    }

    public function actualizar() {
        $id = $_POST['id'];
        $datos = [
            'fecha' => $_POST['fecha'],
            'temperatura' => $_POST['temperatura'],
            'humedad' => $_POST['humedad'],
            'colmena_id' => $_POST['colmena_id']
        ];
        $this->modelo->actualizar($id, $datos);
        header('Location: index.php?controlador=monitoreo&accion=index');
    }

    public function eliminar() {
        $id = $_GET['id'];
        $this->modelo->eliminar($id);
        header('Location: index.php?controlador=monitoreo&accion=index');
    }
}
?>