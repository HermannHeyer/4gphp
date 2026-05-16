<?php
$titulo = $titulo ?? "Sistema PHP4G";
$menuActivo = $menuActivo ?? "";
?>

<!doctype html>
<html lang="es" data-bs-theme="light">
<head>
    <title><?= htmlspecialchars($titulo) ?></title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        crossorigin="anonymous"
    >
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            PHP4G MVC
        </a>

        <button 
            class="navbar-toggler" 
            type="button" 
            data-bs-toggle="collapse" 
            data-bs-target="#menuPrincipal"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuPrincipal">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a 
                        class="nav-link <?= $menuActivo == 'productos' ? 'active' : '' ?>" 
                        href="index.php?controller=productos&action=index"
                    >
                        Productos
                    </a>
                </li>

                <li class="nav-item">
                    <a 
                        class="nav-link <?= $menuActivo == 'categorias' ? 'active' : '' ?>" 
                        href="index.php?controller=categorias&action=index"
                    >
                        Categorías
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">

<?php if (isset($_GET["mensaje"])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($_GET["mensaje"]) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (isset($_GET["error"])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($_GET["error"]) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>