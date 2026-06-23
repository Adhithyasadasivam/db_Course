<?php

header("Content-Type: application/json");

/* GET METHOD */

if($_SERVER['REQUEST_METHOD'] == "GET"){

if(isset($_GET['name'])){
echo json_encode([
"method"=>"GET",
"message"=>"Hello ".$_GET['name']
]);
}else{
echo json_encode([
"method"=>"GET",
"message"=>"No parameter passed"
]);
}

}


/* POST METHOD (FETCH DATA) */

if($_SERVER['REQUEST_METHOD'] == "POST"){

$data = json_decode(file_get_contents("php://input"), true);

$fname = $data['first_name'];
$sname = $data['second_name'];
$pwd = $data['password'];
$email = $data['email'];
$mobile = $data['mobile'];

echo json_encode([
"method"=>"POST",
"status"=>"success",
"first_name"=>$fname,
"second_name"=>$sname,
"email"=>$email,
"mobile"=>$mobile
]);

}


/* PUT METHOD */

if($_SERVER['REQUEST_METHOD'] == "PUT"){

$data = json_decode(file_get_contents("php://input"), true);

echo json_encode([
"method"=>"PUT",
"message"=>"Data Updated",
"data"=>$data
]);

}


/* DELETE METHOD */

if($_SERVER['REQUEST_METHOD'] == "DELETE"){

$data = json_decode(file_get_contents("php://input"), true);

echo json_encode([
"method"=>"DELETE",
"message"=>"Data Deleted",
"data"=>$data
]);

}


/* REQUEST METHOD */

if(isset($_REQUEST['test'])){

echo json_encode([
"method"=>"REQUEST",
"value"=>$_REQUEST['test']
]);

}

?>