<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
    <h1>Data Mahasiswa</h1>

    <table border="1">
        <thead>
            <tr>
                <th>No urut</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Jurusan</th>
                <th>IPK</th>
            </tr>
        </thead>
        <tbody>
            <?php
            //data yang akan di-looping
            $data = [
                ['No urut' => 1, 'Nama' => 'Ravael', 'NIM' => 1234, 'Jurusan' => 'Informatika', 'IPK' => 3],
                ['No urut' => 2, 'Nama' => 'Wahyudi', 'NIM' => 5678, 'Jurusan' => 'Hukum', 'IPK' => 3],
                ['No urut' => 3, 'Nama' => 'Matthew', 'NIM' => 5644, 'Jurusan' => 'Ilmu politik', 'IPK' => 3],
                ['No urut' => 4, 'Nama' => 'Randy', 'NIM' => 4575, 'Jurusan' => 'Kedokteran', 'IPK' => 3],
                ['No urut' => 5, 'Nama' => 'Hezki', 'NIM' => 8764, 'Jurusan' => 'Astronomi', 'IPK' => 3]
            ];


            // Looping untuk menampilkan data
            foreach ($data as $mahasiswa) {
                echo "<tr>";
                echo "<td>{$mahasiswa['No urut']}</td>";
                echo "<td>{$mahasiswa['Nama']}</td>";
                echo "<td>{$mahasiswa['NIM']}</td>";
                echo "<td>{$mahasiswa['Jurusan']}</td>";
                echo "<td>{$mahasiswa['IPK']}</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</body>

</html>