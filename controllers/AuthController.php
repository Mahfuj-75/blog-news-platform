<?php

require_once "../config/database.php";
require_once "../models/User.php";
require_once "../includes/session.php";

$userModel = new User($conn);

/*
|--------------------------------------------------------------------------
| REGISTER
|--------------------------------------------------------------------------
*/

if (
    isset($_GET['action']) &&
    $_GET['action'] == 'register'
) {

    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    if ($password != $confirmPassword) {
        die("Passwords do not match");
    }

    $existingUser = $userModel->findByEmail($email);

    if ($existingUser->num_rows > 0) {
        die("Email already exists");
    }

    $success = $userModel->register(
        $name,
        $username,
        $email,
        $password
    );

    if ($success) {
        echo "Registration Successful";
    } else {
        echo "Registration Failed";
    }
}


/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

if (
    isset($_GET['action']) &&
    $_GET['action'] == 'login'
) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $result = $userModel->login($email);

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        if (
            password_verify(
                $password,
                $user['password_hash']
            )
        ) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            echo "Login Successful";

        } else {

            echo "Wrong Password";
        }

    } else {

        echo "User Not Found";
    }
}