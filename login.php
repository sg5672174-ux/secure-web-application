<?php
session_start();
include 'config.php';

if(isset($_POST['username']) && isset($_POST['password'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    if(empty($username) || empty($password)){
    echo "Please fill all fields!";
    exit();
}

    $stmt = $conn->prepare("SELECT password FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if($stmt->num_rows > 0){

        $stmt->bind_result($hashed_password);
        $stmt->fetch();

        if(password_verify($password, $hashed_password)){
            $_SESSION['user'] = $username;
            header("Location: dashboard.php");
        } else {
            echo "Wrong password!";
        }

    } else {
        echo "User not found!";
    }

} else {
    echo "Please login properly!";
}
?>