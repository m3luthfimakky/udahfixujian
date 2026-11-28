<!DOCTYPE html>
<html>
<head>
    <title>Admin - Data Pengguna</title>
</head>
<body>

<h2>Data Pengguna</h2>

<table border="1">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Telepon</th>
        <th>File</th>
        <th>Delete</th>
    </tr>

<?php
include "koneksi.php";

$sql = "SELECT * FROM users ORDER BY id ASC";
$dataquery = mysqli_query($conn, $sql);

if ($dataquery) {
    while ($row = mysqli_fetch_array($dataquery)) {
        echo "<tr>
            <td>" . $row['id'] . "</td>
            <td>" . $row['nama'] . "</td>
            <td>" . $row['email'] . "</td>
            <td>" . $row['telepon'] . "</td>
            <td>
                " . (!empty($row['file']) ? '<img src="uploads/' . $row['file'] . '" width="100" height="100" alt="gambar">' : '-') . "
            </td>
            <td> <a href='hapus.php?id=" . $row['id'] . "'>Delete</a></td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='6'>Database error</td></tr>";
}
?>

</table>

</body>
</html>