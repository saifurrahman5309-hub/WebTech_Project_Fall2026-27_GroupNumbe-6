<?php
// Database model for LoginController.php / RegistrationController.php.
// Expected schema (create once in phpMyAdmin):
//   CREATE DATABASE group6_db;
//   USE group6_db;
//   CREATE TABLE users (
//       id INT AUTO_INCREMENT PRIMARY KEY,
//       name VARCHAR(50) NOT NULL,
//       phone VARCHAR(20) NOT NULL,
//       email VARCHAR(100) NOT NULL UNIQUE,
//       username VARCHAR(20) NOT NULL UNIQUE,
//       password VARCHAR(255) NOT NULL
//   );
class Database {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "group6_db";

    private $conn;
    public function __construct()
    {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if ($this->conn->connect_error)
        {
            die("database connection failed" . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }
    public function __destruct()
    {
        if ($this->conn)
        {
            $this->conn->close();
        }
    }

    public function userExist($username, $email)
    {
        $sql = "SELECT id FROM users WHERE username = ? OR email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows() > 0;
        $stmt->close();
        return $exist;
    }

    public function createUser($name, $phone, $email, $username, $password)
    {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name, phone, email, username, password) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssss", $name, $phone, $email, $username, $hashpassword);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function userCount()
    {
        $sql = "SELECT COUNT(*) AS total FROM users";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return (int)$row["total"];
    }

    public function loginUser($UserName, $Password)
    {
        $sql = "SELECT id, name, username, password FROM users WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $UserName);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        if ($user && password_verify($Password, $user["password"]))
        {
            return $user;
        }
        return null;
    }
}
?>
