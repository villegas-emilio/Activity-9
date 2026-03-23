<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e(config('app.name', 'Laravel')); ?></title>
</head>
    <body>
        <h1>All Universes</h1>
        <br>
        <a href="<?php echo e(route('universes.create')); ?>">Create Universe</a>
        <br><br>

        <table>
            <thead>
                <tr>
                    <th>ID Universe</th>
                    <th>Universe</th>
                    <th>Company</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php $__currentLoopData = $universes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $universe): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($universe->id); ?></td>
                        <td><?php echo e($universe->universe); ?></td>
                        <td><?php echo e($universe->company); ?></td>
                        <td>
                            <a href="<?php echo e(route('universes.show', $universe->id)); ?>">View</a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </body>
</html><?php /**PATH C:\Users\angry\Desktop\hello-laravel\resources\views/universes/index.blade.php ENDPATH**/ ?>