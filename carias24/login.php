<?php

$conn = mysqli_connect("localhost","root","","carias");

if(!$conn){
    die("Connection failed: ". mysqli_connect_error());
}

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM instructors WHERE username = '$username' AND password = '$password'";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0) {
    header("Location:home.html");
    exit();

} else {
    echo "Invalid Credentials!";
}

mysqli_close($conn);

?>