<?php
include('db.php');
$sql="select*from student_detail";
$resul=mysqli_query($conn,$sql);
//$result=$conn->query($sql);
print_r($result);

while($row=mysqli_fetch_assoc($result)){
    echo $row['age'] ."" 
.$row['student_name']
."".$row['mobile_number']
."". $row['city']."<br>";

};
 echo"<br> <br> mysqli_feact_array<br>;

$row=mysqli_fetch_array($result);
    echo $row["city"].<br>";
    echo 


$row=mysqli_fetch_array($result);
print_r($row);

$row=mysqli_fetch_row($result);
print_r($row);

$row=mysqli_fetch_all($result);
print_r($row);

?>