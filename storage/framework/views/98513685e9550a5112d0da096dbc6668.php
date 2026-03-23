<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title><?php echo e(config('app.name', 'Laravel')); ?></title>
</head>
    <body>
        <h1>Create Universe</h1>

        <form action="<?php echo e(route('universes.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <label>Universe Name *</label>
            <input type="text" name="universe" />
            <br></br>

            <label>Company *</label>
            <select name="company">
                <option value="DC">DC</option>
                <option value="Marvel">Marvel</option>
            </select>
            <br></br>

            <label>Age *</label>
            <input type="text" name="age" >
            <br></br>

            <input type="submit" value="Create Universe" />
        </form>
    </body>
</html><?php /**PATH C:\Users\angry\Desktop\hello-laravel\resources\views/universes/create.blade.php ENDPATH**/ ?>