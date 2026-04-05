<?php
include 'config.php';

if(isset($_POST['username']) && isset($_POST['password'])){

    $username = htmlspecialchars($_POST['username']);
    $password = $_POST['password']; 

    if(strlen($password) < 6){
        header("Location: signup.html?error=Password must be at least 6 characters");
        exit();
    }

    if(empty($username)){
        header("Location: signup.html?error=Username cannot be empty");
        exit();
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $hashed_password);

    if($stmt->execute()){
        header("Location: signup.html?success=Registration successful! Please login");
        exit();
    } else {
        header("Location: signup.html?error=User already exists");
        exit();
    }

} else {
    header("Location: signup.html?error=Invalid request");
    exit();
}
?>