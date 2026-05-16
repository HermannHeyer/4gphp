<?php
$titulo = "Crear producto";
$menuActivo = "productos";

require_once __DIR__ . "/../layouts/header.php";
?>

<div class="mb-4">
    <h1>Crear producto</h1>
    <p class="text-muted">
        Agrega un producto y asígnalo a una categoría.
    </p>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <?php if (empty($categorias)): ?>
            <div class="alert alert-warning">
                Antes de crear productos, debes registrar al menos una categoría.
            </div>

            <a 
                href="index.php?controller=categorias&action=crear" 
                class="btn btn-primary"
            >
                Crear categoría
            </a>

            <a 
                href="index.php?controller=productos&action=index" 
                class="btn btn-secondary"
            >
                Volver
            </a>
        <?php else: ?>
            <form action="index.php?controller=productos&action=guardar" method="POST">
                <div class="mb-3">
                    <label class="form-label">Nombre del producto</label>

                    <input 
                        type="text" 
                        name="nombre" 
                        class="form-control" 
                        placeholder="Ejemplo: Cuaderno"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Precio</label>

                    <input 
                        type="number" 
                        name="precio" 
                        class="form-control" 
                        placeholder="Ejemplo: 1500"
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
                        placeholder="Ejemplo: 30"
                        min="0"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Categoría</label>

                    <select name="id_categoria" class="form-select" required>
                        <option value="">Seleccione una categoría</option>

                        <?php foreach ($categorias as $categoria): ?>
                            <option value="<?= htmlspecialchars($categoria["id"]) ?>">
                                <?= htmlspecialchars($categoria["nombre"]) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-success">
                    Guardar
                </button>

                <a 
                    href="index.php?controller=productos&action=index" 
                    class="btn btn-secondary"
                >
                    Volver
                </a>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php
require_once __DIR__ . "/../layouts/footer.php";
?>