<?php
$titulo = "Editar categoría";
$menuActivo = "categorias";

require_once __DIR__ . "/../layouts/header.php";
?>

<div class="mb-4">
    <h1>Editar categoría</h1>
    <p class="text-muted">
        Modifica el nombre de la categoría seleccionada.
    </p>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="index.php?controller=categorias&action=actualizar" method="POST">
            <input 
                type="hidden" 
                name="id" 
                value="<?= htmlspecialchars($categoria["id"]) ?>"
            >

            <div class="mb-3">
                <label class="form-label">Nombre de la categoría</label>

                <input 
                    type="text" 
                    name="nombre" 
                    class="form-control" 
                    value="<?= htmlspecialchars($categoria["nombre"]) ?>"
                    required
                >
            </div>

            <button type="submit" class="btn btn-success">
                Actualizar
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