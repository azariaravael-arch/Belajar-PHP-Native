<?php
include('conect.php');
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$telepon = $_POST['telepon'];

mysqli_query($conn,"insert into pelanggan(nama,alamat,telepon) values ('$nama','$alamat','$telepon')");

header('location:.php');
?>
