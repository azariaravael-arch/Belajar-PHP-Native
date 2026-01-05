<?php
include('fconect.php');
$kode = $_GET['kode'];
mysqli_query($conn,"delete from faktur where nama_faktur ='$kode'"); 
header('location:faktur.php');
?>