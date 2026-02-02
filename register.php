<?php
include "db.php";
global $connection;
$username=$_POST['username'];
$email=$_POST['email'];
$password=$_POST['password'];

$sql="insert into users(username,email,password) values('$username','$email','$password')";
$result=mysqli_query($connection,$sql);

if($result){
echo"registration succesful";
}
else{
echo"error";
}

?>