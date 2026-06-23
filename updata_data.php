<?php
include "db.php";
$sql="update student_detail set student_name= 'aishu',age=24,mobile_number='7890654321', city='cbe',";
$result=mysqli_query($conn,$sql);
if($result)
    {
        echo "data updated";
    }
    else{
        echo "not worked";
    }
?>