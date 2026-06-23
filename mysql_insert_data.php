<?php
include("db.php");
$sql="insert into student_details values('','adhii',23,'99887765432','london')";

$result=mysqli_query($conn,$sql);

if($result){
echo "data inserted";
}
else{
    echo"not insert";
}
    print_r($result);
    
?>