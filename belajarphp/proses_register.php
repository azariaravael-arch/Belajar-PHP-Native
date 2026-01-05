<?php
include('conect.php');

$nama = $_POST['nama'];
$email = $_POST['email'];
$password =md5( $_POST['password']);

mysqli_query($conn,"INSERT INTO user (nama,email,password) VALUES('$nama','$email','$password')");

header('location:login.php');
?>