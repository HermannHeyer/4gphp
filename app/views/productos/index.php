<?php
$titulo = "Listado de productos";
$menuActivo = "productos";

require_once __DIR__ . "/../layouts/header.php";
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mb-1">Productos</h1>
        <p class="text-muted mb-0">
            Aquí puedes administrar los productos del sistema.
        </p>
    </div>

    <a 
        href="index.php?controller=productos&action=crear" 
        class="btn btn-primary"
    >
        Nuevo producto
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <?php if (empty($productos)): ?>
            <div class="alert alert-info mb-0">
                Todavía no hay productos registrados.
            </div>
        <?php else: ?>
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Categoría</th>
                        <th width="220">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($productos as $producto): ?>
                        <tr>
                            <td><?= htmlspecialchars($producto["id"]) ?></td>

                            <td>
                                <?= htmlspecialchars($producto["nombre"]) ?>
                            </td>

                            <td>
                                $<?= htmlspecialchars($producto["precio"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($producto["stock"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($producto["categoria"] ?? "Sin categoría") ?>
                            </td>

                            <td>
                                <a 
                                    href="index.php?controller=productos&action=editar&id=<?= htmlspecialchars($producto["id"]) ?>" 
                                    class="btn btn-warning btn-sm"
                                >
                                    Editar
                                </a>

                                <a 
                                    href="index.php?controller=productos&action=eliminar&id=<?= htmlspecialchars($producto["id"]) ?>" 
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('¿Seguro que deseas eliminar este producto?')"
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
require_once __DIR__ . "/../layouts/footer.php";
?>