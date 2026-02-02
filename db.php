<?php
$host="localhost";
$user="root";
$password="";
$database="wtlab";


$connection=mysqli_connect($host,$user,$password,$database);

if(!$connection){
die("database connecion failed");
}

?>