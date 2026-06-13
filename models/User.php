<?php

class User
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function findByEmail($email)
    {
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("s", $email);
        $stmt->execute();

        return $stmt->get_result();
    }
    public function login($email)
{
    $sql = "SELECT * FROM users WHERE email = ?";

    $stmt = $this->conn->prepare($sql);

    $stmt->bind_param("s", $email);

    $stmt->execute();

    return $stmt->get_result();
}

    public function register($name, $username, $email, $password)
    {
        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $role = "reader";

        $sql = "INSERT INTO users
                (name, username, email, password_hash, role)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "sssss",
            $name,
            $username,
            $email,
            $hashedPassword,
            $role
        );

        return $stmt->execute();
    }
}