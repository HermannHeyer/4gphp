<?php

require_once __DIR__ . "/../../config/conexion.php";

class Producto
{
    // Propiedad para almacenar la conexión a la base de datos
    private $conexion;

    //El constructor se ejecuta automáticamente cuando se crea un nuevo objeto.
    public function __construct()
    {
        //Cuando se cree un Producto, automáticamente se conectará a la base de datos.
        $this->conexion = Conexion::conectar();
    }

    // Obtener todos los productos junto con el nombre de su categoría
    public function obtenerTodos()
    {
        $sql = "
            SELECT 
                productos.id,
                productos.nombre,
                productos.precio,
                productos.stock,
                productos.id_categoria,
                categorias.nombre AS categoria
            FROM productos
            LEFT JOIN categorias
            ON productos.id_categoria = categorias.id
            ORDER BY productos.id DESC
        ";

        // Preparamos la consulta SQL antes de ejecutarla.
        // Esto permite que PDO revise y prepare la instrucción que enviará a la base de datos.
        $stmt = $this->conexion->prepare($sql);
        // Ejecutamos la consulta preparada.
        // En este momento PHP le pide los datos a MySQL.
        $stmt->execute();

        // Obtenemos todos los resultados de la consulta.
        // fetchAll() trae todos los registros encontrados.
        // PDO::FETCH_ASSOC hace que los datos se devuelvan como arreglo asociativo,
        // es decir, usando el nombre de las columnas.
        // Ejemplo: $producto["nombre"], $producto["precio"], $producto["stock"].
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener un producto por su ID
    public function obtenerPorId($id)
    {
        $sql = "SELECT * FROM productos WHERE id = :id";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([
            ":id" => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Crear un nuevo producto
    public function crear($nombre, $precio, $stock, $id_categoria)
    {
        $sql = "
            INSERT INTO productos (nombre, precio, stock, id_categoria)
            VALUES (:nombre, :precio, :stock, :id_categoria)
        ";

        $stmt = $this->conexion->prepare($sql);

        return $stmt->execute([
            ":nombre" => $nombre,
            ":precio" => $precio,
            ":stock" => $stock,
            ":id_categoria" => $id_categoria
        ]);
    }

    // Actualizar un producto existente
    public function actualizar($id, $nombre, $precio, $stock, $id_categoria)
    {
        $sql = "
            UPDATE productos
            SET nombre = :nombre,
                precio = :precio,
                stock = :stock,
                id_categoria = :id_categoria
            WHERE id = :id
        ";

        $stmt = $this->conexion->prepare($sql);

        return $stmt->execute([
            ":id" => $id,
            ":nombre" => $nombre,
            ":precio" => $precio,
            ":stock" => $stock,
            ":id_categoria" => $id_categoria
        ]);
    }

    // Eliminar un producto
    public function eliminar($id)
    {
        $sql = "DELETE FROM productos WHERE id = :id";

        $stmt = $this->conexion->prepare($sql);

        return $stmt->execute([
            ":id" => $id
        ]);
    }
}