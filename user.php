<?php
require "connect.php";
//Request methods
//PUT , POST ,GET ,DELETE
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name = trim($_POST['name']);
        $email =trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $password =trim($_POST['password']);
if( $name === ""){
    echo "Name is required";
}elseif( $email === ""){
echo "Email is required";
}elseif( $mobile=== ""){
echo "Mobile is required";
}elseif( $password=== ""){
echo "password is required";
}else{
    echo"Registration Succesful"."<br>";
    echo "Name".$name."<br>"."Email".$email."<br>"."mobile".$mobile."<br>"."password".$password;
} 
}
?>
<!--trim()removes whitespaces-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" href="user.css">
</head>
<body>
    <div class="container">
    <h1>FORM REGISTRAION</h1>
    <form action =""  method="POST">
        <label for ="name">Name:</label>
        <input type ="text"   name= "name" placeholder ="Enter your name"><br><br>
          <label for ="Email" >Email:</label>
        <input type ="text"  name ="email" placeholder ="Enter your Email"><br><br>
        <label for ="name">Mobile:</label>
        <input type ="string"   name= "mobile" placeholder ="Enter your mobile"><br><br>
          <label for ="Email" >Password:</label>
        <input type ="password"  name ="password" placeholder ="Enter your password"><br><br>
        <button type ="submit">SUBMIT</button>
</div>
        
        
</body>
</html>