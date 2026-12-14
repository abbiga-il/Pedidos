<?php $__env->startSection('titulo', 'Administrar Pedidos'); ?>

<?php $__env->startSection('contenido'); ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Panel de Pedidos</h2>
        <span class="badge bg-dark fs-6"> N pedidos activos</span>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th># Pedido</th>
                        <th>Cliente</th>
                        <th>Detalle del Pedido</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                   
                    <tr>
                        <td class="fw-bold">#001</td>
                        <td>
                            <div>Ana Martínez</div>
                            <small class="text-muted">Av. Obregón #450</small>
                        </td>
                        <td>1x Pizza Pepperoni</td>
                        <td class="fw-bold">$160</td>
                        <td><span class="badge bg-danger">Pendiente</span></td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-success">Entregado</button>
                            <button class="btn btn-sm btn-outline-danger">Cancelar</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\pedidos-main\resources\views/admin.blade.php ENDPATH**/ ?>