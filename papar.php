<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Paparan Biodata Pelajar</title>
</head>
<body>
    <h2>Maklumat Biodata Pelajar</h2>

    <?php if (isset($_SESSION['nama'])): ?>
        <p><strong>Nama Penuh:</strong> <?php echo htmlspecialchars($_SESSION['nama']); ?></p>
        <p><strong>No. Matrik:</strong> <?php echo htmlspecialchars($_SESSION['no_matrik']); ?></p>
        <p><strong>Kursus:</strong> <?php echo htmlspecialchars($_SESSION['kursus']); ?></p>
        <p><strong>Alamat:</strong> <?php echo nl2br(htmlspecialchars($_SESSION['alamat'])); ?></p>
    <?php else: ?>
        <p>Tiada data dijumpai. Sila isi borang terlebih dahulu.</p>
    <?php endif; ?>

    <br>
    <a href="index.php">Kembali ke Borang</a>
</body>
</html>
