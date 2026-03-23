<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e(config('app.name', 'Laravel')); ?></title>
</head>
    <body>
        <h1><?php echo e($universe->universe); ?></h1>
        <table>
            <tbody>
                <tr>
                    <th>Company</th>
                    <td><?php echo e($universe->company); ?></td>
                </tr>
                <tr>
                    <th>Age</th>
                    <td><?php echo e($universe->age); ?></td>
                </tr>
            </tbody>
        </table>

        <br>

        <a href="<?php echo e(route('universes.edit', $universe->id)); ?>">Edit Universe</a>

        <br><br>

        <form action="<?php echo e(route('universes.destroy', $universe->id)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('delete'); ?>
            <button type="submit">Delete Universe</button>
        </form>

    </body>
</html><?php /**PATH C:\Users\angry\Desktop\hello-laravel\resources\views/universes/show.blade.php ENDPATH**/ ?>