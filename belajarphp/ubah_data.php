<?php
include('conect.php');

$data = $_GET['kode'];
$query = mysqli_query($conn,"SELECT * from pelanggan where nama ='$data'");
$data = mysqli_fetch_array($query);

echo "
<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Ubah Data Pelanggan</title>
    <style>
        /* Reset some default styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }

        /* Style for the form container */
        h2 {
            text-align: center;
            color: #333;
        }

        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: 0 auto;
        }

        /* Style for the table */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 10px;
            border: 1px solid #ddd;
        }

        /* Style for input fields */
        input[type='text'] {
            width: calc(100% - 20px);
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        /* Style for the submit button */
        input[type='submit'] {
            background-color: #5cb85c;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        input[type='submit']:hover {
            background-color: #4cae4c;
        }
    </style>
</head>
<body>
    <h2>Ubah Data Pelanggan: $data[nama]</h2>
    <form method='post' action='update_data.php'>
        <input type='hidden' name='x' value='$data[nama]'>

        <table>
            <tr>
                <td>Nama</td>
                <td><input type='text' name='nama' value='$data[nama]'></td>
            </tr>

            <tr>
                <td>Alamat</td>
                <td><input type='text' name='alamat' value='$data[alamat]'></td>
            </tr>

            <tr>
                <td>Telepon</td>
                <td><input type='text' name='telepon' value='$data[telepon]'></td>
            </tr>

            <tr>
                <td colspan='2'>
                    <input type='submit' value='Simpan'>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>
";
?>