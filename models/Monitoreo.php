<?php
require_once 'config/Conexion.php';

class Monitoreo {
    private $conexion;

    public function __construct() {
        $this->conexion = Conexion::getConexion();
    }

    public function obtenerTodos() {
        $query = "SELECT * FROM monitoreos";
        $resultado = $this->conexion->query($query);
        return $resultado;
    }

    public function obtenerPorId($id) {
        $query = "SELECT * FROM monitoreos WHERE id = ?";
        $stmt = $this->conexion->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insertar($datos) {
        $query = "INSERT INTO monitoreos (fecha, temperatura, humedad, colmena_id) VALUES (?, ?, ?, ?)";
        $stmt = $this->conexion->prepare($query);
        $stmt->bind_param("ssdi", $datos['fecha'], $datos['temperatura'], $datos['humedad'], $datos['colmena_id']);
        return $stmt->execute();
    }

    public function actualizar($id, $datos) {
        $query = "UPDATE monitoreos SET fecha=?, temperatura=?, humedad=?, colmena_id=? WHERE id=?";
        $stmt = $this->conexion->prepare($query);
        $stmt->bind_param("ssdii", $datos['fecha'], $datos['temperatura'], $datos['humedad'], $datos['colmena_id'], $id);
        return $stmt->execute();
    }

    public function eliminar($id) {
        $query = "DELETE FROM monitoreos WHERE id = ?";
        $stmt = $this->conexion->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>