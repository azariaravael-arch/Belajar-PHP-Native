<?php
include('bconect.php');

$id = $_POST['id'];
$Barang = $_POST['nama_barang'];
$harga = $_POST['harga'];

mysqli_query($conn, "update barang set id='$id',nama_barang='$Barang',harga='$harga'  where id = '$id'");
header('location:barang.php');
?>