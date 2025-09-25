<?php
var_dump($_POST);
$username = $_POST["username"];
$password = $_POST["password"];

 $conn = new mysqli("localhost", "root", "", "departmentdb");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
$sql = "SELECT * FROM user WHERE username = '$username' AND password = '$password'";
$result = $conn->query($sql);   
if($result->num_rows>0)
    {
        $user = $result->fetch_assoc();
        header('Location:fees.php?id='.$user["id"]);
    }
    else
        {
            header('Location:login.php?msg=invalid');
        }
?>