<?php
include('fconect.php');

$no = $_POST['no'];
$tgl_faktur = $_POST['nama_faktur'];
$tempo =md5( $_POST['harga']);

mysqli_query($conn,"INSERT INTO user (id,barang,harga) VALUES('$id','$nama_barang','$harga')");

header('location:flogin.php');
?>