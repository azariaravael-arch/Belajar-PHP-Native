<?php
session_start();

include('conect.php');  

$email = $_POST['email'];
$password =md5( $_POST['password']);

$sql = mysqli_query($conn,"SELECT * FROM user WHERE email='$email'
AND password='$password'");

$cek=mysqli_num_rows($sql);

if($cek > 0){
    $_SESSION['status'] = 'login';
    header('location:.php');
}else{
    header('location:login.php');
}
?>