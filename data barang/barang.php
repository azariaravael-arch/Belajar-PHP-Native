<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        a {
            text-decoration: none;
            color: #007BFF;
        }

        a:hover {
            text-decoration: underline;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }

        th {
            background-color: #007BFF;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #ddd;
        }

        .add-button {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 15px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .add-button:hover {
            background-color: #218838;
        }

        .logout-button {
            display: inline-block;
            margin-left: 20px;
            padding: 10px 15px;
            background-color: #dc3545;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .logout-button:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>

<h1>Data Barang</h1>

<?php
include('bconect.php');
$query = mysqli_query($conn, 'SELECT * FROM barang');

echo "<a class='add-button' href='bform.php'>Tambah data barang</a>
      <a class='logout-button' href='blogout.php'>Logout</a>
<table>
    <tr>
        <th>ID</th>
        <th>Barang</th>
        <th>Harga</th>
        <th>Aksi</th>
    </tr>
";

while($data = mysqli_fetch_array($query)) {
    echo "
    <tr>
        <td>{$data['id']}</td>
        <td>{$data['nama_barang']}</td>
        <td>{$data['harga']}</td>
        <td>
            <a href='bubah_data.php?kode={$data['nama_barang']}'>Ubah</a> | 
            <a href='bhapus_data.php?kode={$data['nama_barang']}'>Hapus</a>
        </td>
    </tr>
    ";
}
echo "
</table>
";
?>

</body>
</html>