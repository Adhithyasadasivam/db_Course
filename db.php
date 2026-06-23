<?php
$server_name="127.0.0.1:3307";
$user="root";
$pwd="";
$database="student_db";

$conn=mysqli_connect($server_name,$user,$pwd,$database);

if(!$conn)
{
    die("connection error: ".mysqli_connect_error());
}
else
{
    echo "connection done";
}

mysqli_close($conn);
//print_r($conn);
?>