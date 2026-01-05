<?php
include('fconect.php');

$nomor = $_POST['no'];
$faktur = $_POST['faktur'];
$tempo =md5( $_POST['tempo']);

mysqli_query($conn,"INSERT INTO user (nomor,faktur,tempo) VALUES('$no','$faktur','$tempo')");

header('location:flogin.php');
?>