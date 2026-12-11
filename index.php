<?php
require 'connect.php';
$errorMessage ="";
$message ="";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']??'');
    $email =trim($_POST['email']??'');
    $mobile = trim($_POST['mobile']??'');
    $password = trim($_POST['password']??'');
    

    // Perform validation
    if (empty($name) || empty($email) || empty($mobile) || empty($password)) {
        $errorMessage = "All fields are required.";
    } 
    else{
    $sql ="INSERT INTO crud(name, email, mobile, password) VALUES (?,?,?,?)";
    $stmt= $conn->prepare($sql);
    $stmt->bind_param(
         "ssss",
         $name,
         $email,
         $mobile,
         $password
       );
       $result = $stmt -> execute();
       if ($result){
         $message = "student saved to databased successfully";
         header("Location: student.php");
          exit();

       }else{
        $errorMessage =" Error saving  student to the database";

        }
    $stmt->close();  
    }
  }
        
        ?>
    
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" href="user.css">
</head>
<body>
    <div class="container">
    <h1>FORM REGISTRATION</h1>
    <form action =""  method="POST">
        <label for ="name">Name:</label>
        <input type ="text"   name= "name" placeholder ="Enter your name"><br><br>
          <label for ="email" >Email:</label>
        <input type ="text"  name ="email" placeholder ="Enter your Email"><br><br>
        <label for ="mobile">Mobile:</label>
        <input type ="string"   name= "mobile" placeholder ="Enter your mobile"><br><br>
          <label for ="password" >Password:</label>
        <input type ="password"  name ="password" placeholder ="Enter your password"><br><br>
        <button type ="submit">SUBMIT</button>
</div>
</body>
</html>