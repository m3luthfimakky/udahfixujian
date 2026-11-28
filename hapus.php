<?php
include "koneksi.php";

$id = $_GET['id'];

$hapus = "DELETE FROM users WHERE id = '$id'";

if (mysqli_query($conn, $hapus)) {
    echo "Data sudah dihapus";
    header("Location: admin.php");
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
}

mysqli_close($conn);
?>