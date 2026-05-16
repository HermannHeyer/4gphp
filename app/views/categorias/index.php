<?php
$titulo = "Listado de categorías";
$menuActivo = "categorias";

require_once __DIR__ . "/../layouts/header.php";
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mb-1">Categorías</h1>
        <p class="text-muted mb-0">
            Aquí puedes administrar las categorías de los productos.
        </p>
    </div>

    <a 
        href="index.php?controller=categorias&action=crear" 
        class="btn btn-primary"
    >
        Nueva categoría
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <?php if (empty($categorias)): ?>
            <div class="alert alert-info mb-0">
                Todavía no hay categorías registradas.
            </div>
        <?php else: ?>
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th width="220">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($categorias as $categoria): ?>
                        <tr>
                            <td><?= htmlspecialchars($categoria["id"]) ?></td>

                            <td>
                                <?= htmlspecialchars($categoria["nombre"]) ?>
                            </td>

                            <td>
                                <a 
                                    href="index.php?controller=categorias&action=editar&id=<?= htmlspecialchars($categoria["id"]) ?>" 
                                    class="btn btn-warning btn-sm"
                                >
                                    Editar
                                </a>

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
require_once __DIR__ . "/../layouts/footer.php";
?>