<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title><?php echo e(config('app.name', 'Laravel')); ?></title>
</head>
    <body>
        <h1>Create Superhero</h1>

        <form action="<?php echo e(route('superheroes.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <label>Name *</label>
            <input type="text" name="name">
            <br></br>

            <label>Real Name *</label>
            <input type="text" name="real_name">
            <br></br>

            <label>Gender *</label>
            <select name="gender">
                <option value="male">Male</option>
                <option value="female">Female</option>
            </select>
            <br></br>

            <label>ID Universe *</label>
            <input type="text" name="id_universe" >
            <?php $__currentLoopData = $universes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $universe): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($universe->id); ?>">
                <?php echo e($universe->name); ?>

            </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <br></br>

            <input type="submit" value="Create Superhero" />
        </form>
    </body>
</html><?php /**PATH C:\Users\angry\Desktop\hello-laravel\resources\views/superheroes/create.blade.php ENDPATH**/ ?>