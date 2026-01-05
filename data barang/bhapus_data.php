<?php
include('bconect.php');
$kode = $_GET['kode'];
mysqli_query($conn,"delete from barang where nama_barang ='$kode'"); 
header('location:barang.php');
?>