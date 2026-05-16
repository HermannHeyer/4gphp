<?php

require_once __DIR__ . "/../models/Producto.php";
require_once __DIR__ . "/../models/Categoria.php";

class ProductoController
{
    private $modeloProducto;
    private $modeloCategoria;

    public function __construct()
    {
        $this->modeloProducto = new Producto();
        $this->modeloCategoria = new Categoria();
    }

    // Mostrar listado de productos
    public function index()
    {
        $productos = $this->modeloProducto->obtenerTodos();

        require_once __DIR__ . "/../views/productos/index.php";
    }

    // Mostrar formulario para crear producto
    public function crear()
    {
        // Necesitamos las categorías para llenar el select del formulario
        $categorias = $this->modeloCategoria->obtenerTodas();

        require_once __DIR__ . "/../views/productos/crear.php";
    }

    // Guardar nuevo producto
    public function guardar()
    {
        $nombre = trim($_POST["nombre"] ?? "");
        $precio = $_POST["precio"] ?? "";
        $stock = $_POST["stock"] ?? "";
        $id_categoria = $_POST["id_categoria"] ?? "";

        if ($nombre == "" || $precio == "" || $stock == "" || $id_categoria == "") {
            header("Location: index.php?controller=productos&action=crear&error=Todos los campos son obligatorios");
            exit;
        }

        if (!is_numeric($precio)) {
            header("Location: index.php?controller=productos&action=crear&error=El precio debe ser un número");
            exit;
        }

        if (!is_numeric($stock)) {
            header("Location: index.php?controller=productos&action=crear&error=El stock debe ser un número");
            exit;
        }

        $this->modeloProducto->crear($nombre, $precio, $stock, $id_categoria);

        header("Location: index.php?controller=productos&action=index&mensaje=Producto creado correctamente");
        exit;
    }

    // Mostrar formulario para editar producto
    public function editar()
    {
        $id = $_GET["id"] ?? null;

        if ($id == null) {
            header("Location: index.php?controller=productos&action=index&error=ID no válido");
            exit;
        }

        $producto = $this->modeloProducto->obtenerPorId($id);

        if (!$producto) {
            header("Location: index.php?controller=productos&action=index&error=Producto no encontrado");
            exit;
        }

        // También necesitamos las categorías para el select
        $categorias = $this->modeloCategoria->obtenerTodas();

        require_once __DIR__ . "/../views/productos/editar.php";
    }

    // Actualizar producto
    public function actualizar()
    {
        $id = $_POST["id"] ?? null;
        $nombre = trim($_POST["nombre"] ?? "");
        $precio = $_POST["precio"] ?? "";
        $stock = $_POST["stock"] ?? "";
        $id_categoria = $_POST["id_categoria"] ?? "";

        if ($id == null || $nombre == "" || $precio == "" || $stock == "" || $id_categoria == "") {
            header("Location: index.php?controller=productos&action=index&error=Datos incompletos");
            exit;
        }

        if (!is_numeric($precio)) {
            header("Location: index.php?controller=productos&action=editar&id=$id&error=El precio debe ser un número");
            exit;
        }

        if (!is_numeric($stock)) {
            header("Location: index.php?controller=productos&action=editar&id=$id&error=El stock debe ser un número");
            exit;
        }

        $this->modeloProducto->actualizar($id, $nombre, $precio, $stock, $id_categoria);

        header("Location: index.php?controller=productos&action=index&mensaje=Producto actualizado correctamente");
        exit;
    }

    // Eliminar producto
    public function eliminar()
    {
        $id = $_GET["id"] ?? null;

        if ($id == null) {
            header("Location: index.php?controller=productos&action=index&error=ID no válido");
            exit;
        }

        $this->modeloProducto->eliminar($id);

        header("Location: index.php?controller=productos&action=index&mensaje=Producto eliminado correctamente");
        exit;
    }
}