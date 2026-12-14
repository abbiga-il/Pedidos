<?php $__env->startSection('titulo', 'Hacer Pedido'); ?>

<?php $__env->startSection('contenido'); ?>
    <h2 class="fw-bold mb-4 text-center">Menú</h2>

    <div class="row g-4">
        <!-- Columna izquierda: Platillos -->
        <div class="col-md-8">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="card-title fw-bold mb-0">Sushi Culichi</h5>
                                <span class="badge bg-danger fs-6">$120</span>
                            </div>
                            <p class="card-text text-muted small">Por dentro: pepino, carne, filadelfia, surimi. Por fuera: empanizado y gratinado con queso con aguacate.</p>
                            <div class="input-group input-group-sm mt-3">
                                <span class="input-group-text">Cantidad</span>
                                <input type="number" class="form-control" value="0" min="0" max="10">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="card-title fw-bold mb-0">Orden de Tacos (4 pz)</h5>
                                <span class="badge bg-danger fs-6">$95</span>
                            </div>
                            <p class="card-text text-muted small">Carne asada al carbón con cebolla, cilantro, limones y salsa de la casa.</p>
                            <div class="input-group input-group-sm mt-3">
                                <span class="input-group-text">Cantidad</span>
                                <input type="number" class="form-control" value="0" min="0" max="10">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="card-title fw-bold mb-0">Pizza Pepperoni</h5>
                                <span class="badge bg-danger fs-6">$160</span>
                            </div>
                            <p class="card-text text-muted small">Masa artesanal horneada a la leña con queso mozzarella y pepperoni.</p>
                            <div class="input-group input-group-sm mt-3">
                                <span class="input-group-text">Cantidad</span>
                                <input type="number" class="form-control" value="0" min="0" max="10">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="card-title fw-bold mb-0">Agua Fresca (1 Litro)</h5>
                                <span class="badge bg-danger fs-6">$35</span>
                            </div>
                            <p class="card-text text-muted small">Horchata o jamaica natural preparada al día bien fría.</p>
                            <div class="input-group input-group-sm mt-3">
                                <span class="input-group-text">Cantidad</span>
                                <input type="number" class="form-control" value="0" min="0" max="10">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Columna derecha: Datos del cliente -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-dark text-white fw-bold">
                    Datos de Entrega
                </div>
                <div class="card-body">
                    <form action="#" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nombre del Cliente</label>
                            <input type="text" class="form-control" placeholder="" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Teléfono</label>
                            <input type="tel" class="form-control" placeholder="" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Dirección</label>
                            <textarea class="form-control" rows="2" placeholder="" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger w-100 fw-bold">Confirmar Pedido</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\pedidos-main\resources\views/pedidos.blade.php ENDPATH**/ ?>