<?php $__env->startSection('titulo', 'Presentación'); ?>

<?php $__env->startSection('contenido'); ?>
    <!-- Sección Principal (Hero) -->
    <div class="p-5 mb-4 bg-white rounded-3 shadow-sm text-center">
        <div class="container-fluid py-3">
            <h1 class="display-5 fw-bold text-dark">¡Has tu pedido!</h1>
            <p class="col-md-8 mx-auto fs-5 text-muted my-3">
                Ordena tu platillo favorito y recibelo en tiempo y forma
            <a href="#" class="btn btn-danger btn-lg px-4 fw-bold">Ordenar Ahora</a>
        </div>
    </div>

    <!-- Tarjetas de características -->
    <div class="row g-4 text-center">
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body p-4">
                    <h3 class="h5 card-title fw-bold">Ingredientes Frescos</h3>
                    <p class="card-text text-muted">Seleccionamos productos locales todos los días para garantizar el mejor sabor.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body p-4">
                    <h3 class="h5 card-title fw-bold">Entrega Rápida</h3>
                    <p class="card-text text-muted">Tu comida caliente y lista en tiempo récord.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body p-4">
                    <h3 class="h5 card-title fw-bold">Fácil de Usar</h3>
                    <p class="card-text text-muted">Elige tu menú, personaliza tu orden y haz seguimiento en pocos clics.</p>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\pedidos-main\resources\views/inicio.blade.php ENDPATH**/ ?>