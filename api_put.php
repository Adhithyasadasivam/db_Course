<?php

/* API PART */

if($_SERVER['REQUEST_METHOD']=="PUT"){

$data = json_decode(file_get_contents("php://input"),true);

echo json_encode([
"method"=>"PUT",
"first_name"=>$data['first_name'],
"second_name"=>$data['second_name'],
"email"=>$data['email'],
"mobile"=>$data['mobile'],
"message"=>"Data received using PUT API"
]);

exit();
}

if($_SERVER['REQUEST_METHOD']=="POST"){

echo "POST METHOD<br>";
echo $_POST['first_name']."<br>";
echo $_POST['second_name']."<br>";
echo $_POST['email']."<br>";

}

if($_SERVER['REQUEST_METHOD']=="GET"){

if(isset($_GET['name'])){
echo "GET METHOD : ".$_GET['name'];
}

}

/* REQUEST */

if(isset($_REQUEST['first_name'])){
echo "<br>REQUEST VALUE : ".$_REQUEST['first_name'];
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Form Validation</title>

<style>

body{
font-family: Arial;
margin:40px;
}

form{
width:380px;
}

.form-group{
display:flex;
align-items:center;
margin-bottom:12px;
}

.form-group label{
width:140px;
}

.form-group input{
flex:1;
padding:6px;
}

button{
margin-left:140px;
padding:6px 15px;
}

</style>

</head>

<body>

<form id="form_val" method="POST">

<div class="form-group">
<label>First Name</label>
<input type="text" id="first_name" name="first_name">
</div>

<div class="form-group">
<label>Second Name</label>
<input type="text" id="second_name" name="second_name">
</div>

<div class="form-group">
<label>Password</label>
<input type="password" id="pwd" name="pwd">
</div>

<div class="form-group">
<label>Email</label>
<input type="text" id="email" name="email">
</div>

<div class="form-group">
<label>Mobile Number</label>
<input type="text" id="mobile_number" name="mobile_number">
</div>

<button type="submit">Submit</button>

</form>

<script>

document.getElementById("form_val").addEventListener("submit",function(e){

e.preventDefault();

let fname=document.getElementById("first_name").value.trim();
let sname=document.getElementById("second_name").value.trim();
let pwd=document.getElementById("pwd").value.trim();
let email=document.getElementById("email").value.trim();
let mobile=document.getElementById("mobile_number").value.trim();

const namePattern=/^[a-zA-Z\s]+$/;
const emailPattern=/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

if(fname===""){
alert("Enter First Name");
return;
}

if(!namePattern.test(fname)){
alert("Only alphabets allowed");
return;
}

if(pwd.length<6){
alert("Password must be 6 characters");
return;
}

if(!emailPattern.test(email)){
alert("Enter valid Email");
return;
}

if(!/^[0-9]{10}$/.test(mobile)){
alert("Mobile must be 10 digits");
return;
}

/* FETCH PUT API */

fetch("form_api.php",{

method:"PUT",

headers:{
"Content-Type":"application/json"
},

body:JSON.stringify({

first_name:fname,
second_name:sname,
password:pwd,
email:email,
mobile:mobile

})

})

.then(res=>res.json())
.then(data=>{

alert(data.message);

});

});

</script>

</body>
</html>