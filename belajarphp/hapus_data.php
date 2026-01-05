<?php
include('conect.php');
$kode = $_GET['kode'];
mysqli_query($conn,"delete from pelanggan where nama ='$kode'"); 
header('location:.php');
?>