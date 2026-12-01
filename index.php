<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Borang Biodata Pelajar</title>
</head>
<body>
    <h2>Borang Biodata Pelajar</h2>
    <form action="proses.php" method="POST">
        <label>Nama Penuh:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>No. Matrik:</label><br>
        <input type="text" name="no_matrik" required><br><br>

        <label>Kursus:</label><br>
        <input type="text" name="kursus" required><br><br>

        <label>Alamat:</label><br>
        <textarea name="alamat" rows="3" required></textarea><br><br>

        <button type="submit">Hantar</button>
    </form>
</body>
</html>
