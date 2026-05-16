<?php

require_once __DIR__ . "/../models/Categoria.php";

class CategoriaController
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new Categoria();
    }

    // Mostrar listado de categorías
    public function index()
    {
        $categorias = $this->modelo->obtenerTodas();

        require_once __DIR__ . "/../views/categorias/index.php";
    }

    // Mostrar formulario para crear categoría
    public function crear()
    {
        require_once __DIR__ . "/../views/categorias/crear.php";
    }

    // Guardar nueva categoría
    public function guardar()
    {
        $nombre = trim($_POST["nombre"] ?? "");

        if ($nombre == "") {
            header("Location: index.php?controller=categorias&action=crear&error=El nombre es obligatorio");
            exit;
        }

        $this->modelo->crear($nombre);

        header("Location: index.php?controller=categorias&action=index&mensaje=Categoría creada correctamente");
        exit;
    }

    // Mostrar formulario para editar categoría
    public function editar()
    {
        $id = $_GET["id"] ?? null;

        if ($id == null) {
            header("Location: index.php?controller=categorias&action=index&error=ID no válido");
            exit;
        }

        $categoria = $this->modelo->obtenerPorId($id);

        if (!$categoria) {
            header("Location: index.php?controller=categorias&action=index&error=Categoría no encontrada");
            exit;
        }

        require_once __DIR__ . "/../views/categorias/editar.php";
    }

    // Actualizar categoría
    public function actualizar()
    {
        $id = $_POST["id"] ?? null;
        $nombre = trim($_POST["nombre"] ?? "");

        if ($id == null || $nombre == "") {
            header("Location: index.php?controller=categorias&action=index&error=Datos incompletos");
            exit;
        }

        $this->modelo->actualizar($id, $nombre);

        header("Location: index.php?controller=categorias&action=index&mensaje=Categoría actualizada correctamente");
        exit;
    }

    // Eliminar categoría
    public function eliminar()
    {
        $id = $_GET["id"] ?? null;

        if ($id == null) {
            header("Location: index.php?controller=categorias&action=index&error=ID no válido");
            exit;
        }

        // Regla pedagógica:
        // No eliminar una categoría si tiene productos asociados.
        if ($this->modelo->tieneProductos($id)) {
            header("Location: index.php?controller=categorias&action=index&error=No se puede eliminar una categoría con productos asociados");
            exit;
        }

        $this->modelo->eliminar($id);

        header("Location: index.php?controller=categorias&action=index&mensaje=Categoría eliminada correctamente");
        exit;
    }
}