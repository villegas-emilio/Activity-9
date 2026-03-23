<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e(config('app.name', 'Laravel')); ?></title>
</head>
    <body>
        <h1><?php echo e($superhero->name); ?></h1>
        <table>
            <tbody>
                <tr>
                    <th>Real Name</th>
                    <td><?php echo e($superhero->real_name); ?></td>
                </tr>
                <tr>
                    <th>Gender</th>
                    <td><?php echo e($superhero->gender); ?></td>
                </tr>
                <tr>
                    <th>ID Universe</th>
                    <td><?php echo e($superhero->id_universe); ?></td>
                </tr>
            </tbody>
        </table>

        <br>

        <a href="<?php echo e(route('superheroes.edit', $superhero->id)); ?>">Edit Superhero</a>

        <br><br>

        <form action="<?php echo e(route('superheroes.destroy', $superhero->id)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('delete'); ?>
            <button type="submit">Delete Superhero</button>
        </form>

    </body>
</html><?php /**PATH C:\Users\angry\Desktop\hello-laravel\resources\views/superheroes/show.blade.php ENDPATH**/ ?>