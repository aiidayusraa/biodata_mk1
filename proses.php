<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION['nama'] = $_POST['nama'];
    $_SESSION['no_matrik'] = $_POST['no_matrik'];
    $_SESSION['kursus'] = $_POST['kursus'];
    $_SESSION['alamat'] = $_POST['alamat'];

    header("Location: papar.php");
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>
