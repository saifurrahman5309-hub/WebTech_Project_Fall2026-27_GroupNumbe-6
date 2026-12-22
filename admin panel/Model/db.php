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
//   CREATE TABLE buses (
//       id INT AUTO_INCREMENT PRIMARY KEY,
//       bus_id VARCHAR(20) NOT NULL UNIQUE,
//       bus_number VARCHAR(50) NOT NULL UNIQUE,
//       bus_type VARCHAR(50) NOT NULL,
//       capacity INT NOT NULL,
//       status VARCHAR(20) NOT NULL,
//       fitness TINYINT(1) NOT NULL DEFAULT 0
//   );
//   CREATE TABLE routes (
//       id INT AUTO_INCREMENT PRIMARY KEY,
//       trip_id VARCHAR(20) NOT NULL UNIQUE,
//       start_location VARCHAR(50) NOT NULL,
//       destination VARCHAR(50) NOT NULL,
//       bus_select VARCHAR(100) NOT NULL,
//       driver_name VARCHAR(100) NOT NULL,
//       departure_time VARCHAR(10) NOT NULL,
//       ticket_price INT NOT NULL
//   );
//   CREATE TABLE bookings (
//       id INT AUTO_INCREMENT PRIMARY KEY,
//       booking_id VARCHAR(20) NOT NULL UNIQUE,
//       passenger_name VARCHAR(100) NOT NULL,
//       passenger_phone VARCHAR(20) NOT NULL,
//       route_select VARCHAR(100) NOT NULL,
//       seat_number VARCHAR(10) NOT NULL,
//       fare INT NOT NULL,
//       booking_status VARCHAR(20) NOT NULL
//   );
//   CREATE TABLE staff (
//       id INT AUTO_INCREMENT PRIMARY KEY,
//       user_code VARCHAR(20) NOT NULL UNIQUE,
//       name VARCHAR(100) NOT NULL,
//       email VARCHAR(100) NOT NULL UNIQUE,
//       role VARCHAR(50) NOT NULL,
//       status VARCHAR(20) NOT NULL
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

    public function usernameExist($username)
    {
        $sql = "SELECT id FROM users WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows() > 0;
        $stmt->close();
        return $exist;
    }

    public function emailExist($email)
    {
        $sql = "SELECT id FROM users WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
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

    public function countRows($table)
    {
        $allowed = ["users", "buses", "routes", "bookings", "staff"];
        if (!in_array($table, $allowed, true))
        {
            return 0;
        }
        $sql = "SELECT COUNT(*) AS total FROM " . $table;
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return (int)$row["total"];
    }

    public function createBus($busId, $busNumber, $busType, $capacity, $status, $fitness)
    {
        $sql = "INSERT INTO buses (bus_id, bus_number, bus_type, capacity, status, fitness) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssisi", $busId, $busNumber, $busType, $capacity, $status, $fitness);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function getBuses()
    {
        $sql = "SELECT * FROM buses ORDER BY id ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function getBus($id)
    {
        $sql = "SELECT * FROM buses WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row;
    }

    public function busExist($busId, $busNumber, $excludeId = 0)
    {
        $sql = "SELECT id FROM buses WHERE (bus_id = ? OR bus_number = ?) AND id <> ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssi", $busId, $busNumber, $excludeId);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows() > 0;
        $stmt->close();
        return $exist;
    }

    public function updateBus($id, $busId, $busNumber, $busType, $capacity, $status, $fitness)
    {
        $sql = "UPDATE buses SET bus_id = ?, bus_number = ?, bus_type = ?, capacity = ?, status = ?, fitness = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssisii", $busId, $busNumber, $busType, $capacity, $status, $fitness, $id);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function deleteBus($id)
    {
        $sql = "DELETE FROM buses WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function createRoute($tripId, $start, $dest, $bus, $driver, $departure, $price)
    {
        $sql = "INSERT INTO routes (trip_id, start_location, destination, bus_select, driver_name, departure_time, ticket_price) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssssi", $tripId, $start, $dest, $bus, $driver, $departure, $price);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function getRoutes()
    {
        $sql = "SELECT * FROM routes ORDER BY id ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function getRoute($id)
    {
        $sql = "SELECT * FROM routes WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row;
    }

    public function routeExist($tripId, $excludeId = 0)
    {
        $sql = "SELECT id FROM routes WHERE trip_id = ? AND id <> ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $tripId, $excludeId);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows() > 0;
        $stmt->close();
        return $exist;
    }

    public function updateRoute($id, $tripId, $start, $dest, $bus, $driver, $departure, $price)
    {
        $sql = "UPDATE routes SET trip_id = ?, start_location = ?, destination = ?, bus_select = ?, driver_name = ?, departure_time = ?, ticket_price = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssssii", $tripId, $start, $dest, $bus, $driver, $departure, $price, $id);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function deleteRoute($id)
    {
        $sql = "DELETE FROM routes WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function createBooking($bookingId, $name, $phone, $route, $seat, $fare, $status)
    {
        $sql = "INSERT INTO bookings (booking_id, passenger_name, passenger_phone, route_select, seat_number, fare, booking_status) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssssis", $bookingId, $name, $phone, $route, $seat, $fare, $status);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function getBookings()
    {
        $sql = "SELECT * FROM bookings ORDER BY id ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function getBooking($id)
    {
        $sql = "SELECT * FROM bookings WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row;
    }

    public function bookingExist($bookingId, $excludeId = 0)
    {
        $sql = "SELECT id FROM bookings WHERE booking_id = ? AND id <> ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $bookingId, $excludeId);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows() > 0;
        $stmt->close();
        return $exist;
    }

    public function updateBooking($id, $bookingId, $name, $phone, $route, $seat, $fare, $status)
    {
        $sql = "UPDATE bookings SET booking_id = ?, passenger_name = ?, passenger_phone = ?, route_select = ?, seat_number = ?, fare = ?, booking_status = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssssisi", $bookingId, $name, $phone, $route, $seat, $fare, $status, $id);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function deleteBooking($id)
    {
        $sql = "DELETE FROM bookings WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function createStaff($userCode, $name, $email, $role, $status)
    {
        $sql = "INSERT INTO staff (user_code, name, email, role, status) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssss", $userCode, $name, $email, $role, $status);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function getStaff()
    {
        $sql = "SELECT * FROM staff ORDER BY id ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function getStaffById($id)
    {
        $sql = "SELECT * FROM staff WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row;
    }

    public function staffExist($userCode, $email, $excludeId = 0)
    {
        $sql = "SELECT id FROM staff WHERE (user_code = ? OR email = ?) AND id <> ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssi", $userCode, $email, $excludeId);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows() > 0;
        $stmt->close();
        return $exist;
    }

    public function updateStaff($id, $userCode, $name, $email, $role, $status)
    {
        $sql = "UPDATE staff SET user_code = ?, name = ?, email = ?, role = ?, status = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssssi", $userCode, $name, $email, $role, $status, $id);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function deleteStaff($id)
    {
        $sql = "DELETE FROM staff WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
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
