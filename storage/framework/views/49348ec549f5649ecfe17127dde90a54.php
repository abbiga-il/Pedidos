<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prograeats - <?php echo $__env->yieldContent('titulo', 'Inicio'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style> 
        .bg-color1 {
            background-color: #ecbab4;
        }
        </style>
</head>
<body class="d-flex flex-column min-vh-100 bg-warning-subtle">

    <!-- VISTA MASTER: Menú superior -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-warning shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?php echo e(route('inicio')); ?>">Prograeats</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuPrincipal">
               <!-- Dentro de <ul class="navbar-nav ms-auto"> en resources/views/layouts/app.blade.php -->
<ul class="navbar-nav ms-auto">
    <li class="nav-item">
        <a class="nav-link <?php echo e(request()->routeIs('inicio') ? 'active fw-semibold' : ''); ?>" href="<?php echo e(route('inicio')); ?>">Inicio</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo e(request()->routeIs('pedidos') ? 'active fw-semibold' : ''); ?>" href="<?php echo e(route('pedidos')); ?>">Hacer Pedido</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo e(request()->routeIs('admin') ? 'active fw-semibold' : ''); ?>" href="<?php echo e(route('admin')); ?>">Administrar Pedidos</a>
    </li>
</ul>
            </div>
        </div>
    </nav>

    <!-- AQUÍ SE CARGARÁ CADA PÁGINA -->
    <main class="container my-5 flex-grow-1">
        <?php echo $__env->yieldContent('contenido'); ?>
    </main>

    <!-- PIE DE PÁGINA MASTER -->
    <footer class="bg-dark text-white text-center py-3 mt-auto">
        <div class="container">
            <small>&copy; Prograeats - 5AMP</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\xampp\htdocs\pedidos-main\resources\views/layouts/app.blade.php ENDPATH**/ ?>