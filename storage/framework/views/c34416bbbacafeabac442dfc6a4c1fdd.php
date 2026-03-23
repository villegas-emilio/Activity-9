<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title><?php echo e(config('app.name', 'Laravel')); ?></title>
</head>
    <body>
        <h1>Edit Superhero</h1>

        <form action="<?php echo e(route('superheroes.update', $superhero->id)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('patch'); ?>
            <label>Superhero Name *</label>
            <input type="text" name="name" value="<?php echo e($superhero->name); ?>" />
            <br></br>

            <label>Real Name *</label>
            <input type="text" name="real_name" value="<?php echo e($superhero->real_name); ?>" />
            <br></br>

            <label>Gender *</label>
            <select name="gender">
                <option value="male" <?php if($superhero->gender == 'male'): echo 'selected'; endif; ?>>Male</option>
                <option value="female" <?php if($superhero->gender == 'female'): echo 'selected'; endif; ?>>Female</option>
            </select>
            <br></br>

            <label>ID Universe *</label>
            <input type="text" name="id_universe" value="<?php echo e($superhero->id_universe); ?>" >
            <br></br>

            <input type="submit" value="Edit Superhero" />
        </form>
    </body>
</html><?php /**PATH C:\Users\angry\Desktop\hello-laravel\resources\views/superheroes/edit.blade.php ENDPATH**/ ?>