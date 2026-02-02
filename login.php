<?php
include "db.php";

global $connection;
$email=$_POST['email'];
$password=$_POST['password'];

$sql="select * from users where email='$email' and password='$password' ";

$result=mysqli_query($connection,$sql);

if(mysqli_num_rows($result)>0){
print"login successful";
}
else{
print"login failed";
}

 ?>