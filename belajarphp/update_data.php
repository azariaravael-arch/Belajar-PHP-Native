<?php
include('conect.php');
$x = $_POST['x'];
$data = $_POST['nama'];
$alm = $_POST['alamat'];
$telp = $_POST['telepon'];

mysqli_query($conn, "update pelanggan set nama='$data',alamat='$alm',telepon='$telp'  where nama = '$x'");
header('location:.php');
?>