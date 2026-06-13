
<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

?>


<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h2>Register</h2>

<form action="../../controllers/AuthController.php?action=register" method="POST">

    <input
        type="text"
        name="name"
        placeholder="Full Name"
        required
    >

    <br><br>

    <input
        type="text"
        name="username"
        placeholder="Username"
        required
    >

    <br><br>

    <input
        type="email"
        name="email"
        placeholder="Email"
        required
    >

    <br><br>

    <input
        type="password"
        name="password"
        placeholder="Password"
        required
    >

    <br><br>

    <input
        type="password"
        name="confirm_password"
        placeholder="Confirm Password"
        required
    >

    <br><br>

    <button type="submit">
        Register
    </button>

</form>

</body>
</html>