<?php

$conn = mysqli_connect("localhost","root","","loginpage");

if(!$conn) {
    die("Connection Failed");
}

$id = $_POST['id'];
$password = $_POST['password'];


$sql = "SELECT * FROM admin WHERE id= '$id' AND password='$password' ";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0 ) {
    echo "Sucess =)";
    exit();
}
else {
    echo "Login failed!";
}

mysqli_close($conn);
?>
