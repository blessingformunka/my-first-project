<?php
include'connect.php';


$id =$_GET['id']??'';
$id =(int)$id;

    $sql="DELETE FROM crud  WHERE id =?";
    $stmt =$conn->prepare($sql);
    $stmt->bind_param("i" ,$id);
    $stmt->execute();
    //go back to list after update
    header("Location: student.php");
    exit();

?>