<?php
class Conexion {
    private $host = "127.1.1.1";
    private $usuario = "root";
    private $contrasena = "";
    private $base_datos = "formulario_parcial";
    private $conexion;
    
    public function __construct() {
        try {
            $this->conexion = new PDO(
                "mysql:host={$this->host};dbname={$this->base_datos}", 
                $this->usuario, 
                $this->contrasena
            );
            $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conexion->exec("SET NAMES utf8");
        } catch(PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }
    
    public function ejecutarConsulta($sql, $params = []) {
        try {
            $stmt = $this->conexion->prepare($sql);
            return $stmt->execute($params);
        } catch(PDOException $e) {
            die("Error en la consulta: " . $e->getMessage());
        }
    }
    
    public function obtenerRegistros($sql, $params = []) {
        try {
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            die("Error al obtener registros: " . $e->getMessage());
        }
    }
    
    public function obtenerUnRegistro($sql, $params = []) {
        try {
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            die("Error al obtener registro: " . $e->getMessage());
        }
    }
    
    public function ultimoIdInsertado() {
        return $this->conexion->lastInsertId();
    }
}
?>