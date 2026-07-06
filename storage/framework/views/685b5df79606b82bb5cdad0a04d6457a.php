<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($usulan->nama_gambar_gis ?? 'Dokumen GIS'); ?></title>
    <link rel="icon" type="image/png" href="<?php echo e(asset('images/Icon.png')); ?>">
    <style>
        body{
            margin:0;
            background:black;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
            flex-direction:column;
            font-family:Arial, sans-serif;
        }
        .filename{
            color:white;
            margin-bottom:20px;
            font-size:20px;
            font-weight:bold;
        }
        img{
            max-width:90%;
            max-height:80vh;
            border-radius:10px;
            box-shadow:0 0 20px rgba(255,255,255,0.2);
        }
    </style>
</head>
<body>
    <?php
        $extension = strtolower(pathinfo($usulan->path_gambar_gis, PATHINFO_EXTENSION));
    ?>

    <div class="filename">
        <?php echo e($usulan->nama_gambar_gis); ?>

    </div>

    <?php if(in_array($extension, ['jpg', 'jpeg', 'png'])): ?>
        <img src="<?php echo e(asset('storage/' . $usulan->path_gambar_gis)); ?>" alt="Gambar GIS">

    <?php elseif($extension == 'pdf'): ?>
        <iframe
            src="<?php echo e(asset('storage/' . $usulan->path_gambar_gis)); ?>"
            width="95%"
            height="85%"
            style="border:none; background:white;">
        </iframe>

    <?php elseif(in_array($extension, ['doc', 'docx'])): ?>
        <div style="color:white; text-align:center;">
            <h3>Dokumen Word tidak dapat ditampilkan langsung.</h3>
            <br>
            <a href="<?php echo e(asset('storage/' . $usulan->path_gambar_gis)); ?>"
               target="_blank"
               style="color:yellow; font-size:18px;">
                Download Dokumen
            </a>
        </div>

    <?php else: ?>
        <div style="color:white;">
            Format file tidak didukung.
        </div>
    <?php endif; ?>
</body>
</html><?php /**PATH C:\xampp2\htdocs\siperan-pln\resources\views/usulan/lihat-gis.blade.php ENDPATH**/ ?>