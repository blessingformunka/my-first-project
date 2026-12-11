<?php
require "connect.php";
$sql ="SELECT * FROM crud";
$result = $conn -> query($sql);


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Db Table</title>
    <link rel="stylesheet" href="student.CSS">
</head>
<body>
    <h1> Students List</th1>
    <table border =1>
    <tr>
        <th>Id</th>
        <th>Name</th>
        <th>Email</th>
        <th>Mobile</th>
        <th>Password</th>
        <th>Action</th>
        
    </tr>
    <?php
    while($row = $result-> fetch_assoc()){

    
    ?>
    <tr>
     
        <td><?php echo $row["id"];?></td>
        <td><?php echo $row['name'];?></td>
        <td><?php echo $row['email'];?></td>
        <td><?php echo $row['mobile'];?></td>
        <td><?php echo $row['password'];?></td>
        <td>
            <!--UPDATE button for this row-->
            <a href ="update.php?id=<?php echo $row['id']; ?>">
                UPDATE
            </a>
               <!--DELETE button for this row-->
            <a href="delete.php?id=<?php echo $row['id']; ?>" Onclick="return confirm('Are you sure you want to delete?')">
                DELETE
            </a>
</td>
  
</tr>
<?php
 };
 ?>
 </table>
    
</body>
</html>