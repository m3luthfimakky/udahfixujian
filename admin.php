<!DOCTYPE html>
<html>
<head>
    <title>Admin - Data Pengguna</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
        }
        h2 {
            color: #333;
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
        }
        th {
            background-color: #4CAF50;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: bold;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        a {
            display: inline-block;
            padding: 6px 12px;
            background-color: #e74c3c;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
        }
        a:hover {
            background-color: #c0392b;
        }
        img {
            max-width: 100px;
            max-height: 100px;
            border-radius: 4px;
        }
    </style>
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
