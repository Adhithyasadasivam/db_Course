<?php
include"connect.php";
$sql="select * from student_detail";

$list1=$conn->query($sql);
$list=$list1->fetch_all();

if( ($file = fopen("student_detail.csv","w")))
/*print_r($list);
die();
*/
foreach($list as $i){
    fputcsv($file,$i);
}


  fclose($file);

?>