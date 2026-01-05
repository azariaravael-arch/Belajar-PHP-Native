<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Faktur</title>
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

<h1>Data Faktur</h1>

<?php
include('fconect.php');
$query = mysqli_query($conn, 'SELECT * FROM faktur');

echo "<a class='add-button' href='fform.php'>Tambah data barang</a>
      <a class='logout-button' href='flogout.php'>Logout</a>
<table>
    <tr>
        <th>NO</th>
        <th>TANGGAL FAKTUR</th>
        <th>JATUH TEMPO</th>
        <th>AKSI</th>
    </tr>
";

while($data = mysqli_fetch_array($query)) {
    echo "
    <tr>
        <td>{$data['no']}</td>
        <td>{$data['faktur']}</td>
        <td>{$data['tempo']}</td>
        <td>
            <a href='fubah_data.php?kode={$data['nama_faktur']}'>Ubah</a> | 
            <a href='fhapus_data.php?kode={$data['nama_faktur']}'>Hapus</a>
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