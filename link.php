<?php
$target = $SERVER['DOCUMENT_ROOT'].'/../laravel_app/storage/app/public'; // Sesuaikan path folder storage/app/public Anda
$link = $SERVER['DOCUMENT_ROOT'].'/storage';
symlink($target, $link);
echo "Symlink berhasil dibuat!";
?>