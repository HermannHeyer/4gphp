<?php
// Título que aparecerá en la pestaña del navegador.
// Esta variable será usada dentro del archivo header.php.
$titulo = "Crear categoría";

// Indica qué opción del menú debe quedar activa.
// En este caso, estamos en la sección de categorías.
$menuActivo = "categorias";

// Cargamos el layout superior.
// Este archivo contiene el inicio del HTML, Bootstrap y el menú de navegación.
require_once __DIR__ . "/../layouts/header.php";
?>

<!-- Encabezado visual de la página -->
<div class="mb-4">
    <h1>Crear categoría</h1>

    <p class="text-muted">
        Agrega una nueva categoría para organizar los productos.
    </p>
</div>

<!-- 
    Card de Bootstrap.
    Sirve para presentar el formulario dentro de una caja visual más ordenada.
-->
<div class="card shadow-sm">
    <div class="card-body">

        <!-- 
            Formulario para crear una nueva categoría.

            action:
            Indica a dónde se enviarán los datos del formulario.

            En este caso, se enviarán al index.php principal,
            indicando que queremos usar:
            - controller=categorias
            - action=guardar

            Eso significa que se ejecutará el método guardar()
            del CategoriaController.

            method="POST":
            Se usa POST porque estamos enviando datos para guardar
            información en la base de datos.
        -->
        <form action="index.php?controller=categorias&action=guardar" method="POST">

            <!-- Grupo del campo nombre -->
            <div class="mb-3">

                <!-- 
                    Etiqueta visible para el usuario.
                    Indica qué información debe escribir en el campo.
                -->
                <label class="form-label">Nombre de la categoría</label>

                <!-- 
                    Campo donde el usuario escribe el nombre de la categoría.

                    name="nombre":
                    Este nombre es muy importante porque el controlador
                    recibirá este dato usando $_POST["nombre"].

                    placeholder:
                    Muestra un ejemplo dentro del campo.

                    required:
                    Obliga al usuario a completar el campo antes de enviar.
                -->
                <input 
                    type="text" 
                    name="nombre" 
                    class="form-control" 
                    placeholder="Ejemplo: Cuadernos"
                    required
                >
            </div>

            <!-- 
                Botón para enviar el formulario.
                Al hacer clic, los datos se envían al controlador.
            -->
            <button type="submit" class="btn btn-success">
                Guardar
            </button>

            <!-- 
                Enlace para volver al listado de categorías.
                No guarda datos, solo redirige a la página principal de categorías.
            -->
            <a 
                href="index.php?controller=categorias&action=index" 
                class="btn btn-secondary"
            >
                Volver
            </a>
        </form>
    </div>
</div>

<?php
// Cargamos el layout inferior.
// Este archivo contiene el footer, los scripts de Bootstrap
// y el cierre de las etiquetas body y html.
require_once __DIR__ . "/../layouts/footer.php";
?>