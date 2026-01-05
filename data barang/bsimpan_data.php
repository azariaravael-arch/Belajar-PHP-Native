<?php
include('bconect.php');
$id = $_POST['id'];
$barang = $_POST['nama'];
$harga = $_POST['harga'];

mysqli_query($conn,"INSERT INTO barang (id,nama_barang,harga) VALUES ('$id','$barang','$harga')");

header('location:barang.php');
?>
