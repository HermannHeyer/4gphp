<?php
$titulo = "Crear categoría";
$menuActivo = "categorias";

require_once __DIR__ . "/../layouts/header.php";
?>

<div class="mb-4">
    <h1>Crear categoría</h1>
    <p class="text-muted">
        Agrega una nueva categoría para organizar los productos.
    </p>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="index.php?controller=categorias&action=guardar" method="POST">
            <div class="mb-3">
                <label class="form-label">Nombre de la categoría</label>

                <input 
                    type="text" 
                    name="nombre" 
                    class="form-control" 
                    placeholder="Ejemplo: Cuadernos"
                    required
                >
            </div>

            <button type="submit" class="btn btn-success">
                Guardar
            </button>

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
require_once __DIR__ . "/../layouts/footer.php";
?>