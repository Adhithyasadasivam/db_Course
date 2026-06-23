<?php
include("db.php");
$data = json_decode(file_get_contents("php://input"), true);
$fname = $data["first_name"];
$age = $data["age"];
$mobile_no = $data["mobile_no"];
$city = $data["city"];
$sql = "insert into student_detail value('','$fname',$age,'$mobile_no','$city') ";
$result = mysqli_query($conn,$sql);
if($result){
    echo "data inserted";
}
else {
    echo "not insert";
}


?>