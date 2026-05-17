<?php
// Título que aparecerá en la pestaña del navegador.
// Esta variable será usada dentro del archivo header.php.
$titulo = "Listado de categorías";

// Indica qué opción del menú debe quedar activa.
// En este caso, estamos en la sección de categorías.
$menuActivo = "categorias";

// Cargamos el layout superior.
// Este archivo contiene el inicio del HTML, Bootstrap y el menú de navegación.
require_once __DIR__ . "/../layouts/header.php";
?>

<!-- 
    Encabezado de la página.
    Usamos clases de Bootstrap para separar el título del botón.
    
    d-flex:
    Permite poner elementos en una misma fila.

    justify-content-between:
    Envía el texto hacia la izquierda y el botón hacia la derecha.

    align-items-center:
    Alinea verticalmente los elementos al centro.
-->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mb-1">Categorías</h1>

        <p class="text-muted mb-0">
            Aquí puedes administrar las categorías de los productos.
        </p>
    </div>

    <!-- 
        Botón para ir al formulario de creación de categorías.

        controller=categorias:
        Indica que usaremos el CategoriaController.

        action=crear:
        Indica que queremos ejecutar el método crear(),
        que normalmente muestra el formulario para crear una categoría.
    -->
    <a 
        href="index.php?controller=categorias&action=crear" 
        class="btn btn-primary"
    >
        Nueva categoría
    </a>
</div>

<!-- 
    Card de Bootstrap.
    Sirve para mostrar la tabla dentro de una caja visual ordenada.
-->
<div class="card shadow-sm">
    <div class="card-body">

        <!-- 
            Verificamos si el arreglo $categorias está vacío.

            La variable $categorias viene desde el controlador.
            El controlador la obtiene usando el modelo Categoria.

            Si no hay categorías, mostramos un mensaje informativo.
        -->
        <?php if (empty($categorias)): ?>
            <div class="alert alert-info mb-0">
                Todavía no hay categorías registradas.
            </div>

        <?php else: ?>

            <!-- 
                Si sí existen categorías, mostramos una tabla.

                table:
                Aplica estilo de tabla de Bootstrap.

                table-bordered:
                Agrega bordes a la tabla.

                table-hover:
                Resalta la fila al pasar el mouse.

                align-middle:
                Centra verticalmente el contenido de las celdas.
            -->
            <table class="table table-bordered table-hover align-middle">

                <!-- Encabezado de la tabla -->
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th width="220">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    <!-- 
                        Recorremos el arreglo $categorias.

                        Cada vuelta del foreach representa una categoría
                        obtenida desde la base de datos.

                        Ejemplo:
                        $categoria["id"]
                        $categoria["nombre"]
                    -->
                    <?php foreach ($categorias as $categoria): ?>
                        <tr>
                            <!-- 
                                Mostramos el ID de la categoría.

                                htmlspecialchars() ayuda a imprimir datos
                                de forma más segura dentro del HTML.
                            -->
                            <td><?= htmlspecialchars($categoria["id"]) ?></td>

                            <!-- Mostramos el nombre de la categoría -->
                            <td>
                                <?= htmlspecialchars($categoria["nombre"]) ?>
                            </td>

                            <td>
                                <!-- 
                                    Botón Editar.

                                    Envía al usuario al formulario de edición.

                                    También enviamos el ID de la categoría
                                    mediante la URL para que el controlador sepa
                                    qué categoría debe buscar y editar.
                                -->
                                <a 
                                    href="index.php?controller=categorias&action=editar&id=<?= htmlspecialchars($categoria["id"]) ?>" 
                                    class="btn btn-warning btn-sm"
                                >
                                    Editar
                                </a>

                                <!-- 
                                    Botón Eliminar.

                                    Envía el ID de la categoría al controlador
                                    para eliminar ese registro.

                                    onclick con confirm():
                                    Antes de eliminar, muestra una pregunta
                                    de confirmación en el navegador.

                                    Si el usuario presiona Cancelar,
                                    la eliminación no se ejecuta.
                                -->
                                <a 
                                    href="index.php?controller=categorias&action=eliminar&id=<?= htmlspecialchars($categoria["id"]) ?>" 
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('¿Seguro que deseas eliminar esta categoría?')"
                                >
                                    Eliminar
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php
// Cargamos el layout inferior.
// Este archivo contiene el footer, los scripts de Bootstrap
// y el cierre de las etiquetas body y html.
require_once __DIR__ . "/../layouts/footer.php";
?>