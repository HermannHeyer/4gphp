<?php
$titulo = "Editar producto";
$menuActivo = "productos";

require_once __DIR__ . "/../layouts/header.php";
?>

<div class="mb-4">
    <h1>Editar producto</h1>
    <p class="text-muted">
        Modifica la información del producto seleccionado.
    </p>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="index.php?controller=productos&action=actualizar" method="POST">
            <input 
                type="hidden" 
                name="id" 
                value="<?= htmlspecialchars($producto["id"]) ?>"
            >

            <div class="mb-3">
                <label class="form-label">Nombre del producto</label>

                <input 
                    type="text" 
                    name="nombre" 
                    class="form-control" 
                    value="<?= htmlspecialchars($producto["nombre"]) ?>"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Precio</label>

                <input 
                    type="number" 
                    name="precio" 
                    class="form-control" 
                    value="<?= htmlspecialchars($producto["precio"]) ?>"
                    min="0"
                    step="0.01"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Stock</label>

                <input 
                    type="number" 
                    name="stock" 
                    class="form-control" 
                    value="<?= htmlspecialchars($producto["stock"]) ?>"
                    min="0"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Categoría</label>

                <select name="id_categoria" class="form-select" required>
                    <option value="">Seleccione una categoría</option>

                    <?php foreach ($categorias as $categoria): ?>
                        <option 
                            value="<?= htmlspecialchars($categoria["id"]) ?>"
                            <?= $categoria["id"] == $producto["id_categoria"] ? "selected" : "" ?>
                        >
                            <?= htmlspecialchars($categoria["nombre"]) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-success">
                Actualizar
            </button>

            <a 
                href="index.php?controller=productos&action=index" 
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