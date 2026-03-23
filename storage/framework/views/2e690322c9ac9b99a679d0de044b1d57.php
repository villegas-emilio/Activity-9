<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e(config('app.name', 'Laravel')); ?></title>
</head>
    <body>
        <h1>All Superheroes</h1>
        <br>
        <a href="<?php echo e(route('superheroes.create')); ?>">Create Superhero</a>
        <br><br>

        <table>
            <thead>
                <tr>
                    <th>ID Superheroe</th>
                    <th>Superheroe Name</th>
                    <th>Real Name</th>
                    <th>Gender</th>
                    <th>ID Universe</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php $__currentLoopData = $superheroes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $superhero): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($superhero->id); ?></td>
                        <td><?php echo e($superhero->name); ?></td>
                        <td><?php echo e($superhero->real_name); ?></td>
                        <td><?php echo e($superhero->gender); ?></td>
                        <td><?php echo e($superhero->id_universe); ?></td>
                        <td>
                            <a href="<?php echo e(route('superheroes.show', $superhero->id)); ?>">View</a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </body>
</html><?php /**PATH C:\Users\angry\Desktop\hello-laravel\resources\views/superheroes/index.blade.php ENDPATH**/ ?>