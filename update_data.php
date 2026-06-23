<?php
include "db.php";

$sql = "update student_detail set student_name='adhii', age=23, mobile_number=9870877665, city='maxico' where roll_no=1";

$result = mysqli_query($conn, $sql);

if($result)
{
    echo "data updated";
}
else
{
    echo "not worked";
}
?>