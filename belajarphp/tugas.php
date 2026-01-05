<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
</head>
<body>
    <h1 style="font-family: 'Times New Roman', Times, serif;">Data Mahasiswa</h1>
    
    <table border="1">
        <thead>
            <tr>
                <th>Nama</th>
                <th>No faktur</th>
                <th>kd_barang</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Qty</th>
                <th>Nama barang</th>
            </tr>
        </thead>
        <tbody>
            <?php
            //data yang akan di-looping
            $data = [
                ['Nama' => 'Mamox', 'No faktur' => 06001, 'kd_barang' => 'B1', 'Harga' => 2000,'Harga' => 2000,'Qty' => 20,'Nama barang' => 'Jagung'],
                ['Nama' => 'Bagong', 'No faktur' => 06002, 'kd_barang' => 'B1', 'Harga' => 2200,'Harga' => 2000,,'Qty' => 20,'Nama barang' => 'Jagung'],
                ['Nama' => 'Bagong', 'No faktur' => 06002, 'kd_barang' => 'B3', 'Harga' => 1500,'Harga' => 2000,,'Qty' => 2,'Nama barang' => 'Singkong'],
                ['Nama' => 'Gebo', 'No faktur' => 060100, 'kd_barang' => 'B4', 'Harga' => 3000,'Harga' => 2000,,'Qty' => 50,'Nama barang' => 'Talas'],
                ['Nama' => 'Mamox', 'No faktur' => 06055, 'kd_barang' => 'B1', 'Harga' => 2000,'Harga' => 2000,,'Qty' => 10,'Nama barang' => 'Jagung'],
                ['Nama' => 'Mamox', 'No faktur' => 06055, 'kd_barang' => 'B1', 'Harga' => 2000,'Harga' => 2000,,'Qty' => 10,'Nama barang' => 'Ubi'],
                ['Nama' => 'Mamox', 'No faktur' => 06055, 'kd_barang' => 'B2', 'Harga' => 1000,'Harga' => 2000,.'Qty' => 10,'Nama barang' => 'Singkong']
            ];

            // Looping untuk menampilkan data
            foreach ($data as $penjualan) {
                echo "<tr>";
                echo "<td>{$mahasiswa['Nama']}</td>";
                echo "<td>{$mahasiswa['No faktur']}</td>";
                echo "<td>{$mahasiswa['kd_barang']}</td>";
                echo "<td>{$mahasiswa['Harga']}</td>";
                echo "<td>{$mahasiswa['Qty']}</td>";
                echo "<td>{$mahasiswa['Nama barang']}</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>