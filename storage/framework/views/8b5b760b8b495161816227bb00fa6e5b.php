
<?php $__env->startSection('pestaña'); ?>
   <title>Ordenar Productos</title>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('titulo'); ?>
  <h1>Ordenar Productos</h1>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('contenido'); ?>


<div class="table-responsive">
    <table class="table table-hover">
      <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Imagen</th>
            <th>Opciones</th>
        </tr>
      </thead>
      <tbody>
        <?php $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $producto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($producto -> id); ?></td>
            <td><?php echo e($producto -> nombre); ?></td>
            <td><?php echo e($producto -> precio); ?></td>
            <td>
    <img src="<?php echo e(asset('img/' . $producto->imagen)); ?>"
         alt="<?php echo e($producto->nombre); ?>"
         width="80">
</td>
            <td>
                <a href="<?php echo e(url('/agregarProducto')); ?>/<?php echo e($producto->id); ?>"
                    class="btn btn-primary btn-sm">Agregar</a>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\pedidos-main\resources\views/ordenarProductos.blade.php ENDPATH**/ ?>