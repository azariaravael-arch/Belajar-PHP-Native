<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karyawan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color:rgb(255, 255, 255);
            margin: 0;
            padding: 20px;
        }

        h1 {
            color: #333;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #ddd;
        }

        @media (max-width: 600px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }

            th {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }

            tr {
                margin-bottom: 15px;
            }

            td {
                text-align: right;
                padding-left: 50%;
                position: relative;
            }

            td:before {
                content: attr(data-label);
                position: absolute;
                left: 10px;
                width: 45%;
                padding-right: 10px;
                text-align: left;
                font-weight: bold;
            }
        }
    </style>

</head>
<body>
    <h1>Data Karyawan</h1>
    <table border="1">
        <thead>
        <tr>
            <th>Nama</th>
            <th>Posisi</th>
            <th>Gaji</th>
        </tr>
        </thead>
        <tbody>
            <?php
            $data = [
                ['Nama' => 'Ahmad', 'Posisi' => 'Manager', 'Gaji' => 12000000],
                ['Nama' => 'Siti', 'Posisi' => 'Staff', 'Gaji' => 5000000],
                ['Nama' => 'Rina', 'Posisi' => 'Supervisor', 'Gaji' => 8000000],
                ['Nama' => 'Budi', 'Posisi' => 'Staff', 'Gaji' => 4500000],
                ['Nama' => 'Ahmad', 'Posisi' => 'Manager', 'Gaji' => 15000000]
            ];

            // Looping untuk menampilkan semua karyawan
            foreach ($data as $karyawan) {
                echo "<tr>";
                echo "<td>{$karyawan['Nama']}</td>";
                echo "<td>{$karyawan['Posisi']}</td>";
                echo "<td>" . number_format($karyawan['Gaji'], 0, ',', '.') . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
<p><P></P></p>
    <h1>Data Staff</h1>
    <table border="1">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Posisi</th>
                <th>Gaji</th>
            </tr>
        </thead>
        <tbody>
        <?php
            $staff = [
                ['Nama' => 'Siti', 'Posisi' => 'Staff', 'Gaji' => 5000000],
                ['Nama' => 'Budi', 'Posisi' => 'Staff', 'Gaji' => 4500000]
            ];
            // Menampilkan staff saja
            foreach ($staff as $saja) {
                echo "<tr>";
                echo "<td>{$saja['Nama']}</td>";
                echo "<td>{$saja['Posisi']}</td>";
                echo "<td>" . number_format($saja['Gaji'], 0, ',', '.') . "</td>";
                echo "</tr>";
            }
        ?>
        </tbody>
    </table>
<p><P></P></p>
    <h1>Data Karyawan yang Bergaji Lebih dari 8.000.000</h1>
    <table border="1">
        <thead>
        <tr>
            <th>Nama</th>
            <th>Posisi</th>
            <th>Gaji</th>
        </tr>
        </thead>
        <tbody>
            <?php
            // Menampilkan karyawan dengan gaji lebih dari 8.000.000
            foreach ($data as $karyawan) {
                if ($karyawan['Gaji'] > 8000000) {
                    echo "<tr>";
                    echo "<td>{$karyawan['Nama']}</td>";
                    echo "<td>{$karyawan['Posisi']}</td>";
                    echo "<td>" . number_format($karyawan['Gaji'], 0, ',', '.') . "</td>";
                    echo "</tr>";
                }
            }
            ?>
        </tbody>
    </table>
</body>
</html>