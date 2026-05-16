<?php

require_once __DIR__ . "/../../config/conexion.php";

class Categoria
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = Conexion::conectar();
    }

    // Obtener todas las categorías
    public function obtenerTodas()
    {
        $sql = "SELECT * FROM categorias ORDER BY id DESC";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener una categoría por su ID
    public function obtenerPorId($id)
    {
        $sql = "SELECT * FROM categorias WHERE id = :id";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([
            ":id" => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Crear una nueva categoría
    public function crear($nombre)
    {
        $sql = "INSERT INTO categorias (nombre) VALUES (:nombre)";

        $stmt = $this->conexion->prepare($sql);

        return $stmt->execute([
            ":nombre" => $nombre
        ]);
    }

    // Actualizar una categoría existente
    public function actualizar($id, $nombre)
    {
        $sql = "UPDATE categorias 
                SET nombre = :nombre 
                WHERE id = :id";

        $stmt = $this->conexion->prepare($sql);

        return $stmt->execute([
            ":nombre" => $nombre,
            ":id" => $id
        ]);
    }

    // Eliminar una categoría
    public function eliminar($id)
    {
        $sql = "DELETE FROM categorias WHERE id = :id";

        $stmt = $this->conexion->prepare($sql);

        return $stmt->execute([
            ":id" => $id
        ]);
    }

    // Revisar si una categoría tiene productos asociados
    public function tieneProductos($id)
    {
        $sql = "SELECT COUNT(*) AS total 
                FROM productos 
                WHERE id_categoria = :id_categoria";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([
            ":id_categoria" => $id
        ]);

        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

        return $resultado["total"] > 0;
    }
}