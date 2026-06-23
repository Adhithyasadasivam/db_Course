<?php
$server_name="127.0.0.1:3307";
$user="root";
$pwd="";
$database="student_db";

$conn=mysqli_connect($server_name,$user,$pwd,$database);

if($conn->connect_error){
    die("Database Connection Failed");
}

if(isset($_POST['submit'])){
    $roll = $_POST['roll_no'];
    $name = $_POST['name'];
    $grade = $_POST['grade'];
    $marks = $_POST['marks'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $city = $_POST['city'];

    $sql = "INSERT INTO student_details (roll_no,name,grade,marks,email,phone,city)
            VALUES('$roll','$name','$grade','$marks','$email','$phone','$city')";

    if($conn->query($sql)){
        $data = "$roll, $name, $grade, $marks, $email, $phone, $city\n";
        file_put_contents("students.txt", $data, FILE_APPEND);
        echo "<script>alert('Student Data Saved Successfully');</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Professional Student Form</title>
    <style>
        /* Full Page Styling */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            /* Background Image and Color Overlay */
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), 
                        url('https://images.unsplash.com/photo-1523050853064-8521a3998af7?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        /* Form Container */
        .form-container {
            background: rgba(255, 255, 255, 0.95); /* Slight transparency */
            width: 100%;
            max-width: 450px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            margin: 20px;
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 25px;
            text-transform: uppercase;
            letter-spacing: 2px;
            border-bottom: 2px solid #27ae60;
            padding-bottom: 10px;
        }

        /* Grouping Labels and Inputs */
        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #34495e;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box; /* Proper alignment */
            transition: 0.3s;
        }

        input:focus {
            border-color: #27ae60;
            outline: none;
            box-shadow: 0 0 8px rgba(39, 174, 96, 0.3);
        }

        /* Modern Button Styling */
        button {
            background: #27ae60;
            color: white;
            padding: 14px;
            border: none;
            width: 100%;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
            margin-top: 10px;
        }

        button:hover {
            background: #219150;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

    </style>
</head>
<body>

<div class="form-container">
    <h2>Student Registration</h2>

    <form method="POST">
        <div class="form-group">
            <label>Roll Number</label>
            <input type="number" name="roll_no" placeholder="Enter Roll No" required>
        </div>

        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" placeholder="Enter Full Name" required>
        </div>

        <div style="display: flex; gap: 15px;">
            <div class="form-group" style="flex: 1;">
                <label>Grade</label>
                <input type="text" name="grade" placeholder="e.g. A">
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Marks</label>
                <input type="number" name="marks" placeholder="0-100">
            </div>
        </div>

        <div class="form-group">
            <label>Email ID</label>
            <input type="email" name="email" placeholder="example@mail.com">
        </div>

        <div class="form-group">
            <label>Phone Number</label>
            <input type="text" name="phone" placeholder="9876543210">
        </div>

        <div class="form-group">
            <label>City</label>
            <input type="text" name="city" placeholder="e.g. Chennai">
        </div>

        <button type="submit" name="submit">SAVE STUDENT DATA</button>
    </form>
</div>

</body>
</html>