<?php
//data connection

$host = "localhost";// where our db is running
$username ="root";//who is running the db
$password ="";//password to the server running the db
$database ="crud_operations";//which database we are trying to connect

$conn = new  mysqli(
$host,
$username,
$password,
$database,
);
if($conn -> connect_error){
    die("connection Error:". $conn -> connect_error);
}else{
    echo "Connected Successfully";
}

?>