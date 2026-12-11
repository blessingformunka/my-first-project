<?php
require "connect.php";

$id =$_GET['id']??'';
$id =(int)$id;
// get existing student record


//proceed to updating
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']??'');
    $email =trim($_POST['email']??'');
    $mobile = trim($_POST['mobile']??'');
    $password = trim($_POST['password']??'');



    $sql="UPDATE crud SET name =?,email=? ,mobile =?,password =? WHERE id =?";
    $stmt =$conn->prepare($sql);
    $stmt->bind_param("ssssi" ,$name, $email, $mobile, $password,$id);
    $stmt->execute();
    //go back to list after update
    header("Location: student.php");
    exit();
}
$sql ="SELECT * FROM crud wHERE id =?";
$stmt= $conn->prepare($sql);
$stmt->bind_param("i",$id);
$stmt-> execute();
$result = $stmt->get_result();
$crud =$result->fetch_assoc();

if(!$crud){
  echo"Students not found!";
  exit();
}
?>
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
    <h1>FORM REGISTRATION</h1>
    <form action ="update.php?id=<?php echo $id;?>"  method="POST">
        <label for ="name">Name:</label> 
        <input type ="text"   name= "name" value ="<?php echo $crud['name'];?>"required> <br><br>
          <label for ="Email" >Email:</label>
        <input type ="text"  name ="email"  value ="<?php echo $crud['email'];?>" requred><br><br>
        <label for ="name">Mobile:</label>
        <input type ="text"   name= "mobile"  value ="<?php echo $crud['mobile'];?>" required><br><br>
          <label for ="Email" >Password:</label>
        <input type ="password"  name ="password"  value ="<?php echo $crud['password'];?>" required><br><br>
        <button type ="submit">UPDATE</button>

</div>

        
        
</body>
</html>