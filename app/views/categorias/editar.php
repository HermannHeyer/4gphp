<?php
// Título que se mostrará en la pestaña del navegador.
// Esta variable será utilizada dentro del archivo header.php.
$titulo = "Editar categoría";

// Indica qué opción del menú debe aparecer activa.
// En este caso, estamos trabajando con categorías.
$menuActivo = "categorias";

// Cargamos el layout superior.
// Este archivo contiene el inicio del HTML, Bootstrap y el menú de navegación.
require_once __DIR__ . "/../layouts/header.php";
?>

<!-- Encabezado visual de la página -->
<div class="mb-4">
    <h1>Editar categoría</h1>

    <p class="text-muted">
        Modifica el nombre de la categoría seleccionada.
    </p>
</div>

<!-- Card de Bootstrap para ordenar visualmente el formulario -->
<div class="card shadow-sm">
    <div class="card-body">

        <!-- 
            Formulario para actualizar una categoría.
            Cuando el usuario presiona el botón "Actualizar",
            los datos se envían al controlador CategoriaController,
            específicamente al método actualizar().
        -->
        <form action="index.php?controller=categorias&action=actualizar" method="POST">

            <!-- 
                Campo oculto.
                No se ve en pantalla, pero se envía junto con el formulario.

                Sirve para saber qué categoría se va a editar.
                Sin este ID, el sistema no sabría qué registro actualizar.
            -->
            <input 
                type="hidden" 
                name="id" 
                value="<?= htmlspecialchars($categoria["id"]) ?>"
            >

            <!-- Campo visible para editar el nombre de la categoría -->
            <div class="mb-3">
                <label class="form-label">Nombre de la categoría</label>

                <!-- 
                    Este input muestra el nombre actual de la categoría.

                    La variable $categoria viene desde el controlador.
                    El controlador primero busca la categoría en la base de datos
                    y luego carga esta vista con esos datos.

                    htmlspecialchars() ayuda a mostrar el texto de forma segura
                    dentro del HTML.
                -->
                <input 
                    type="text" 
                    name="nombre" 
                    class="form-control" 
                    value="<?= htmlspecialchars($categoria["nombre"]) ?>"
                    required
                >
            </div>

            <!-- 
                Botón para enviar el formulario.
                Al hacer clic, se ejecuta la acción actualizar.
            -->
            <button type="submit" class="btn btn-success">
                Actualizar
            </button>

            <!-- 
                Enlace para volver al listado de categorías.
                No guarda cambios, solo regresa a la página principal de categorías.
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