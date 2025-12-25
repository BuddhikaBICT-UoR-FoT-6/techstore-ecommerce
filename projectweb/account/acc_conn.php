
<?php
$sever = 'localhost';
$user = "root";
$pass = "1234";

$conn = mysqli_connect($sever,$user,$pass);
if(!$conn){
	die("connection_error".mysqli_error($conn));
}  
?>

