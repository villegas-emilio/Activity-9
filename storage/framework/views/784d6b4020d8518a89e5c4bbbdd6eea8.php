<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title><?php echo e(config('app.name', 'Laravel')); ?></title>
</head>
    <body>
        <h1>Create Universe</h1>

        <form action="<?php echo e(route('universes.update', $universe->id)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('patch'); ?>
            <label>Universe Name *</label>
            <input type="text" name="universe" value="<?php echo e($universe->universe); ?>" />
            <br></br>

            <label>Company *</label>
            <select name="company">
                <option value="DC" <?php if($universe->company == 'DC'): echo 'selected'; endif; ?>>DC</option>
                <option value="Marvel" <?php if($universe->company == 'Marvel'): echo 'selected'; endif; ?>>Marvel</option>
            </select>
            <br></br>

            <label>Age *</label>
            <input type="text" name="age" value="<?php echo e($universe->universe); ?>" >
            <br></br>

            <input type="submit" value="Edit Universe" />
        </form>
    </body>
</html><?php /**PATH C:\Users\angry\Desktop\hello-laravel\resources\views/universes/edit.blade.php ENDPATH**/ ?>