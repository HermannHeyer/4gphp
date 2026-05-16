<?php

// ------------------------------------------------------
// index.php principal
// Este archivo es la puerta de entrada del sistema MVC.
// ------------------------------------------------------

// Leemos el controlador desde la URL.
// Si no viene ningún controlador, por defecto usamos productos.
$controller = $_GET["controller"] ?? "productos";

// Leemos la acción desde la URL.
// Si no viene ninguna acción, por defecto usamos index.
$action = $_GET["action"] ?? "index";


// ------------------------------------------------------
// Lista de controladores permitidos
// Esto evita que el usuario cargue archivos no autorizados.
// ------------------------------------------------------
$controladoresPermitidos = [
    "productos",
    "categorias"
];


// ------------------------------------------------------
// Lista de acciones permitidas
// Estas son las acciones básicas del CRUD.
// ------------------------------------------------------
$accionesPermitidas = [
    "index",
    "crear",
    "guardar",
    "editar",
    "actualizar",
    "eliminar"
];


// ------------------------------------------------------
// Validamos que el controlador exista en nuestra lista.
// ------------------------------------------------------
if (!in_array($controller, $controladoresPermitidos)) {
    die("Error: el controlador solicitado no existe.");
}


// ------------------------------------------------------
// Validamos que la acción exista en nuestra lista.
// ------------------------------------------------------
if (!in_array($action, $accionesPermitidas)) {
    die("Error: la acción solicitada no existe.");
}


// ------------------------------------------------------
// Cargamos el controlador correspondiente.
// ------------------------------------------------------
if ($controller == "productos") {

    require_once "app/controllers/ProductoController.php";
    $controlador = new ProductoController();

} elseif ($controller == "categorias") {

    require_once "app/controllers/CategoriaController.php";
    $controlador = new CategoriaController();

}


// ------------------------------------------------------
// Ejecutamos la acción solicitada.
// Por ejemplo: index(), crear(), guardar(), etc.
// ------------------------------------------------------
if (method_exists($controlador, $action)) {
    $controlador->$action();
} else {
    die("Error: el método solicitado no existe en el controlador.");
}