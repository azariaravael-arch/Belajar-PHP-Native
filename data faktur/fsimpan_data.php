<?php
include('fconect.php');
$nomor = $_POST['no'];
$faktur = $_POST['faktur'];
$tempo = $_POST['tempo'];

mysqli_query($conn,"INSERT INTO faktur (nomor,faktur,tempo) VALUES ('$no','$faktur','$tempo')");

header('location:faktur.php');
?>
