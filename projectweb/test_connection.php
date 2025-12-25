<?php
$link = mysqli_connect('localhost', 'root', '1234', 'TechStore', 3306);

if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
} else {
    echo "Connected successfully to TechStore database!";
}
mysqli_close($link);
?>