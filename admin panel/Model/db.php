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
//       ticket_price INT NOT NULL,
//       bus_id INT NULL,
//       CONSTRAINT fk_routes_bus FOREIGN KEY (bus_id) REFERENCES buses(id) ON DELETE SET NULL
//   );
//   CREATE TABLE bookings (
//       id INT AUTO_INCREMENT PRIMARY KEY,
//       booking_id VARCHAR(20) NOT NULL UNIQUE,
//       passenger_name VARCHAR(100) NOT NULL,
//       passenger_phone VARCHAR(20) NOT NULL,
//       route_select VARCHAR(100) NOT NULL,
//       seat_number VARCHAR(10) NOT NULL,
//       fare INT NOT NULL,
//       booking_status VARCHAR(20) NOT NULL,
//       route_id INT NULL,
//       CONSTRAINT fk_bookings_route FOREIGN KEY (route_id) REFERENCES routes(id) ON DELETE SET NULL
//   );
//   CREATE TABLE staff (
//       id INT AUTO_INCREMENT PRIMARY KEY,
//       user_code VARCHAR(20) NOT NULL UNIQUE,
//       name VARCHAR(100) NOT NULL,
//       email VARCHAR(100) NOT NULL UNIQUE,
//       role VARCHAR(50) NOT NULL,
//       status VARCHAR(20) NOT NULL
//   );
// ===== ADMIN MEMBER (above sections: users, buses, routes, bookings, staff) =====
//
// ===== CUSTOMER MEMBER (tables added to group6_db) =====
//   users_role_extension: ALTER TABLE users ADD role VARCHAR(20) NULL,
//       gender VARCHAR(20) NULL, dob DATE NULL, nid VARCHAR(30) NULL, address TEXT NULL;
//   buses_customer_extension: ALTER TABLE buses ADD bus_name VARCHAR(50) NULL,
//       coach_type VARCHAR(50) NULL, total_seats INT NULL;
//   CREATE TABLE schedules (
//       id INT AUTO_INCREMENT PRIMARY KEY, bus_id INT NULL,
//       from_city VARCHAR(50) NOT NULL, to_city VARCHAR(50) NOT NULL,
//       travel_date DATE NOT NULL, departure_time VARCHAR(10) NOT NULL, fare DECIMAL(10,2) NOT NULL,
//       FOREIGN KEY (bus_id) REFERENCES buses(id) ON DELETE SET NULL
//   );
//   CREATE TABLE tickets (
//       id INT AUTO_INCREMENT PRIMARY KEY, ticket_no VARCHAR(20) NOT NULL UNIQUE,
//       customer_id INT NOT NULL, schedule_id INT NOT NULL,
//       seat_no VARCHAR(10) NOT NULL, fare DECIMAL(10,2) NOT NULL,
//       status VARCHAR(20) NOT NULL DEFAULT 'Confirmed', booked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
//       FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE,
//       FOREIGN KEY (schedule_id) REFERENCES schedules(id) ON DELETE CASCADE
//   );
//   CREATE TABLE support_messages (
//       id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL,
//       email VARCHAR(100) NOT NULL, issue_type VARCHAR(50) NOT NULL, message TEXT NOT NULL
//   );
//
// ===== SUPERVISOR MEMBER (tables added to group6_db; buses renamed sup_buses) =====
//   CREATE TABLE supervisors (
//       id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL,
//       email VARCHAR(190) UNIQUE NOT NULL, phone VARCHAR(20) NOT NULL,
//       username VARCHAR(50) UNIQUE NOT NULL, password_hash VARCHAR(255) NOT NULL
//   );
//   CREATE TABLE sup_buses (
//       id VARCHAR(80) PRIMARY KEY, number VARCHAR(500) NOT NULL UNIQUE,
//       type VARCHAR(500) NOT NULL, status VARCHAR(500) NOT NULL
//   );
//   CREATE TABLE trips (
//       id VARCHAR(80) PRIMARY KEY, route VARCHAR(500) NOT NULL, bus VARCHAR(500) NULL,
//       departure VARCHAR(500) NOT NULL, status VARCHAR(500) NOT NULL,
//       FOREIGN KEY (bus) REFERENCES sup_buses(number) ON DELETE SET NULL
//   );
//   CREATE TABLE ticketCheckers (
//       id VARCHAR(80) PRIMARY KEY, name VARCHAR(500) NOT NULL,
//       phone VARCHAR(500) NOT NULL, assigned VARCHAR(500) NOT NULL
//   );
//   CREATE TABLE complaints (
//       id VARCHAR(80) PRIMARY KEY, customer VARCHAR(500) NOT NULL,
//       subject VARCHAR(500) NOT NULL, date VARCHAR(500) NOT NULL, status VARCHAR(500) NOT NULL
//   );
//   CREATE TABLE maintenanceRequests (
//       id VARCHAR(80) PRIMARY KEY, bus VARCHAR(500) NULL,
//       issue VARCHAR(500) NOT NULL, status VARCHAR(500) NOT NULL,
//       FOREIGN KEY (bus) REFERENCES sup_buses(number) ON DELETE SET NULL
//   );
//
// ===== TICKET CHECKER MEMBER (tables added to group6_db; schedules/bookings renamed) =====
//   CREATE TABLE agents (
//       id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL,
//       email VARCHAR(150) NOT NULL UNIQUE, phone VARCHAR(30) NOT NULL,
//       username VARCHAR(60) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL,
//       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
//   );
//   CREATE TABLE agent_schedules (
//       id INT AUTO_INCREMENT PRIMARY KEY, bus_number VARCHAR(30) NOT NULL UNIQUE,
//       route_from VARCHAR(80) NOT NULL, route_to VARCHAR(80) NOT NULL,
//       departure_time VARCHAR(20) NOT NULL, total_seats INT NOT NULL DEFAULT 40,
//       available_seats INT NOT NULL DEFAULT 40, fare DECIMAL(10,2) NOT NULL
//   );
//   CREATE TABLE agent_bookings (
//       id INT AUTO_INCREMENT PRIMARY KEY, ticket_code VARCHAR(30) NOT NULL UNIQUE,
//       passenger_name VARCHAR(100) NOT NULL, passenger_phone VARCHAR(30) NOT NULL,
//       bus_number VARCHAR(30) NULL, route VARCHAR(160) NOT NULL,
//       seat_number VARCHAR(20) NOT NULL, travel_date DATE NOT NULL,
//       fare DECIMAL(10,2) NOT NULL,
//       status ENUM('Confirmed', 'Verified', 'Cancelled') DEFAULT 'Confirmed',
//       agent_id INT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
//       FOREIGN KEY (agent_id) REFERENCES agents(id) ON DELETE SET NULL,
//       FOREIGN KEY (bus_number) REFERENCES agent_schedules(bus_number) ON DELETE SET NULL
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

    public function createRoute($tripId, $start, $dest, $bus, $driver, $departure, $price, $busId = null)
    {
        $sql = "INSERT INTO routes (trip_id, start_location, destination, bus_select, driver_name, departure_time, ticket_price, bus_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssssii", $tripId, $start, $dest, $bus, $driver, $departure, $price, $busId);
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

    public function updateRoute($id, $tripId, $start, $dest, $bus, $driver, $departure, $price, $busId = null)
    {
        $sql = "UPDATE routes SET trip_id = ?, start_location = ?, destination = ?, bus_select = ?, driver_name = ?, departure_time = ?, ticket_price = ?, bus_id = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssssiii", $tripId, $start, $dest, $bus, $driver, $departure, $price, $busId, $id);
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

    public function createBooking($bookingId, $name, $phone, $route, $seat, $fare, $status, $routeId = null)
    {
        $sql = "INSERT INTO bookings (booking_id, passenger_name, passenger_phone, route_select, seat_number, fare, booking_status, route_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssssisi", $bookingId, $name, $phone, $route, $seat, $fare, $status, $routeId);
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

    public function updateBooking($id, $bookingId, $name, $phone, $route, $seat, $fare, $status, $routeId = null)
    {
        $sql = "UPDATE bookings SET booking_id = ?, passenger_name = ?, passenger_phone = ?, route_select = ?, seat_number = ?, fare = ?, booking_status = ?, route_id = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssssisii", $bookingId, $name, $phone, $route, $seat, $fare, $status, $routeId, $id);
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

// ===== CUSTOMER MEMBER =====
// Tables: users (role/gender/dob/nid/address added), schedules (FK bus_id -> buses.id),
//         tickets (FK customer_id -> users.id, FK schedule_id -> schedules.id), support_messages.
// userExist() above (admin section) is shared with the customer module (same users table check).
public function customerCreateUser($name, $phone, $email, $username, $password, $gender = null, $dob = null, $nid = null, $address = null) {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        $role = "customer";
        $sql = "INSERT INTO users (name, phone, email, username, password, role, gender, dob, nid, address)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssssssss", $name, $phone, $email, $username, $hashpassword, $role, $gender, $dob, $nid, $address);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    
public function customerLoginUser($UserName, $Password) {
        $sql = "SELECT * FROM users WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $UserName);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        if ($user && password_verify($Password, $user["password"])) {
            return $user;
        }
        return null;
    }

    
public function getUserById($id) {
        $sql = "SELECT * FROM users WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $res;
    }

    public function updateCustomer($id, $name, $email, $phone, $address) {
        $sql = "UPDATE users SET name=?, email=?, phone=?, address=? WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssi", $name, $email, $phone, $address, $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function searchBuses($from, $to, $date, $coachType = "Any") {
        $sql = "SELECT s.id, s.from_city, s.to_city, s.travel_date, s.departure_time, s.fare,
                       b.bus_name, b.coach_type, b.total_seats
                FROM schedules s
                JOIN buses b ON s.bus_id = b.id
                WHERE s.from_city = ? AND s.to_city = ? AND s.travel_date = ?";
        if ($coachType !== "" && $coachType !== "Any") {
            $sql .= " AND b.coach_type = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ssss", $from, $to, $date, $coachType);
        } else {
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("sss", $from, $to, $date);
        }
        $stmt->execute();
        $res = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $res;
    }

    public function getBookedSeats($schedule_id) {
        $stmt = $this->conn->prepare("SELECT seat_no FROM tickets WHERE schedule_id = ? AND status != 'Cancelled'");
        $stmt->bind_param("i", $schedule_id);
        $stmt->execute();
        $res = $stmt->get_result();
        $seats = [];
        while ($row = $res->fetch_assoc()) {
            $seats[] = $row["seat_no"];
        }
        $stmt->close();
        return $seats;
    }

    public function createTicket($customer_id, $schedule_id, $seat_no, $fare) {
        $ticket_no = "TK-" . rand(1000, 9999);
        $stmt = $this->conn->prepare(
            "INSERT INTO tickets (ticket_no, customer_id, schedule_id, seat_no, fare, status)
             VALUES (?, ?, ?, ?, ?, 'Confirmed')"
        );
        $stmt->bind_param("siisd", $ticket_no, $customer_id, $schedule_id, $seat_no, $fare);
        $ok = $stmt->execute();
        $ticketId = $this->conn->insert_id;
        $stmt->close();
        if ($ok) {
            // Sync into admin bookings (FK bookings.route_id -> admin routes.id)
            try {
                $sStmt = $this->conn->prepare("SELECT s.from_city, s.to_city, s.bus_id, b.bus_number, b.bus_type FROM schedules s LEFT JOIN buses b ON b.id = s.bus_id WHERE s.id = ?");
                $sStmt->bind_param("i", $schedule_id);
                $sStmt->execute();
                $sched = $sStmt->get_result()->fetch_assoc();
                $sStmt->close();
                $uStmt = $this->conn->prepare("SELECT name, phone FROM users WHERE id = ?");
                $uStmt->bind_param("i", $customer_id);
                $uStmt->execute();
                $custRow = $uStmt->get_result()->fetch_assoc();
                $uStmt->close();
                if ($sched) {
                    $routeId = null;
                    $rStmt = $this->conn->prepare("SELECT id FROM routes WHERE start_location = ? AND destination = ? AND bus_id <=> ? LIMIT 1");
                    $rStmt->bind_param("ssi", $sched["from_city"], $sched["to_city"], $sched["bus_id"]);
                    $rStmt->execute();
                    $routeRow = $rStmt->get_result()->fetch_assoc();
                    $rStmt->close();
                    if ($routeRow) {
                        $routeId = (int)$routeRow["id"];
                    } else {
                        $tripCode = "TRP-9" . str_pad((string)$schedule_id, 2, "0", STR_PAD_LEFT);
                        $busText = $sched["bus_number"] ? $sched["bus_number"] . " (" . $sched["bus_type"] . ")" : "Customer Portal";
                        $rIns = $this->conn->prepare("INSERT INTO routes (trip_id, start_location, destination, bus_select, driver_name, departure_time, ticket_price, bus_id) VALUES (?, ?, ?, ?, 'Customer Portal', '09:00', ?, ?)");
                        $rIns->bind_param("ssssii", $tripCode, $sched["from_city"], $sched["to_city"], $busText, $fare, $sched["bus_id"]);
                        $rIns->execute();
                        $routeId = $this->conn->insert_id;
                        $rIns->close();
                    }
                    $bIns = $this->conn->prepare("INSERT INTO bookings (booking_id, passenger_name, passenger_phone, route_select, seat_number, fare, booking_status, route_id) VALUES (?, ?, ?, ?, ?, ?, 'Confirmed', ?)");
                    $adminBookingId = "BKG-C" . $ticketId;
                    $routeText = $sched["from_city"] . " to " . $sched["to_city"];
                    $pName = $custRow["name"] ?? "Customer";
                    $pPhone = $custRow["phone"] ?? "";
                    $bIns->bind_param("sssssii", $adminBookingId, $pName, $pPhone, $routeText, $seat_no, $fare, $routeId);
                    $bIns->execute();
                    $bIns->close();
                }
            } catch (Throwable $e) { error_log($e->getMessage()); }
        }
        return $ok ? $ticket_no : false;
    }

    public function getTicketsByCustomer($customer_id) {
        $stmt = $this->conn->prepare(
            "SELECT t.*, s.from_city, s.to_city, s.travel_date, s.departure_time
             FROM tickets t
             JOIN schedules s ON t.schedule_id = s.id
             WHERE t.customer_id = ?
             ORDER BY t.booked_at DESC"
        );
        $stmt->bind_param("i", $customer_id);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $res;
    }

    public function cancelTicket($ticket_id, $customer_id) {
        $stmt = $this->conn->prepare(
            "UPDATE tickets SET status='Cancelled'
             WHERE id = ? AND customer_id = ? AND status != 'Completed'"
        );
        $stmt->bind_param("ii", $ticket_id, $customer_id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function saveSupportMessage($name, $email, $issue, $message) {
        $stmt = $this->conn->prepare(
            "INSERT INTO support_messages (name, email, issue_type, message) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $name, $email, $issue, $message);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

// ===== SUPERVISOR MEMBER =====
// Tables: supervisors, sup_buses (renamed from buses to avoid clash with admin buses),
//         trips (FK bus -> sup_buses.number), ticketCheckers, complaints,
//         maintenanceRequests (FK bus -> sup_buses.number).
public function connection() { return $this->conn; }
    public function supervisorUserExist($username, $email) {
        $stmt = $this->conn->prepare('SELECT id FROM supervisors WHERE username=? OR email=?');
        $stmt->bind_param('ss', $username, $email);
        $stmt->execute(); $stmt->store_result();
        $exists = $stmt->num_rows > 0; $stmt->close(); return $exists;
    }
    public function supervisorCreateUser($name, $phone, $email, $username, $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare('INSERT INTO supervisors(name,phone,email,username,password_hash) VALUES(?,?,?,?,?)');
        $stmt->bind_param('sssss', $name, $phone, $email, $username, $hash);
        $ok = $stmt->execute(); $stmt->close(); return $ok;
    }
    public function supervisorLoginUser($username, $password) {
        $stmt = $this->conn->prepare('SELECT id,name,username,password_hash FROM supervisors WHERE username=?');
        $stmt->bind_param('s', $username); $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc(); $stmt->close();
        return $row && password_verify($password, $row['password_hash']) ? $row : null;
    }
    public function syncSupervisorTripToAdmin($tripId, $route, $bus, $departure) {
        $parts = explode(" - ", $route, 2);
        $start = trim($parts[0]);
        $dest = isset($parts[1]) ? trim($parts[1]) : $start;
        $adminTripId = (strpos($tripId, "TR-") === 0) ? "TRP-" . substr($tripId, 3) : "TRP-S-" . $tripId;
        $stmt = $this->conn->prepare("SELECT id FROM routes WHERE trip_id = ?");
        $stmt->bind_param("s", $adminTripId);
        $stmt->execute();
        $existing = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if ($existing) {
            $upd = $this->conn->prepare("UPDATE routes SET start_location = ?, destination = ?, bus_select = ?, departure_time = ? WHERE trip_id = ?");
            $upd->bind_param("sssss", $start, $dest, $bus, $departure, $adminTripId);
            $upd->execute();
            $upd->close();
        } else {
            $ins = $this->conn->prepare("INSERT INTO routes (trip_id, start_location, destination, bus_select, driver_name, departure_time, ticket_price) VALUES (?, ?, ?, ?, 'Supervisor', ?, 0)");
            $ins->bind_param("sssss", $adminTripId, $start, $dest, $bus, $departure);
            $ins->execute();
            $ins->close();
        }
    }


// ===== TICKET CHECKER MEMBER =====
// Tables: agents, agent_schedules (renamed from schedules), agent_bookings
//         (renamed from bookings; FK agent_id -> agents.id, FK bus_number -> agent_schedules.bus_number).
    public function ticketConnection()
    {
        return $this->conn;
    }
    public function syncTicketBookingToAdmin($agentBookingId, $passengerName, $passengerPhone, $route, $seat, $fare, $status, $busNumber, $departureTime) {
        $parts = explode(" to ", $route, 2);
        $start = trim($parts[0]);
        $dest = isset($parts[1]) ? trim($parts[1]) : $start;
        $stmt = $this->conn->prepare("SELECT id FROM routes WHERE start_location = ? AND destination = ? AND bus_id IS NULL LIMIT 1");
        $stmt->bind_param("ss", $start, $dest);
        $stmt->execute();
        $routeRow = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if ($routeRow) {
            $routeId = (int)$routeRow["id"];
        } else {
            $tripCode = "TRP-T" . $agentBookingId;
            $ins = $this->conn->prepare("INSERT INTO routes (trip_id, start_location, destination, bus_select, driver_name, departure_time, ticket_price) VALUES (?, ?, ?, ?, 'Ticket Checker', ?, ?)");
            $fareInt = (int)$fare;
            $ins->bind_param("sssssi", $tripCode, $start, $dest, $busNumber, $departureTime, $fareInt);
            $ins->execute();
            $routeId = $this->conn->insert_id;
            $ins->close();
        }
        $bIns = $this->conn->prepare("INSERT INTO bookings (booking_id, passenger_name, passenger_phone, route_select, seat_number, fare, booking_status, route_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $adminBookingId = "BKG-T" . $agentBookingId;
        $fareInt = (int)$fare;
        $bIns->bind_param("sssssisi", $adminBookingId, $passengerName, $passengerPhone, $route, $seat, $fareInt, $status, $routeId);
        $bIns->execute();
        $bIns->close();
    }
}

function database() { static $db; if (!$db) $db = new Database(); return $db; }
function db() { return database()->connection(); }
function runQuery($db, $sql, $params = []) {
    $stmt = $db->prepare($sql);
    if ($params) $stmt->bind_param(str_repeat('s', count($params)), ...$params);
    $stmt->execute(); return $stmt;
}
function databaseError($e) {
    error_log($e->getMessage());
    switch ((int)$e->getCode()) {
        case 1049: return 'Database group6_db not found. Create it matching the schema at the top of db.php.';
        case 1045: return 'MySQL access denied. Check username and password in Database.php.';
        case 2002: case 2003: return 'Cannot connect to MySQL. Start MySQL in XAMPP and check its port.';
        case 1146: case 1054: return 'Database table or column missing. Check the schema in database.sql.';
        case 1062: return 'Username or email already exists.';
        default: return 'Database operation failed. Check the Apache PHP error log and enable mysqli.';
    }
}


// ===== TICKET CHECKER MEMBER (agentModel functions) =====
function ticketDbConnection()
{
    static $ticketDb;
    if (!$ticketDb) {
        $ticketDb = new Database();
    }
    return $ticketDb->connection();
}

function findAgentByUsernameOrEmail($conn, $identifier) {
    $stmt = $conn->prepare("SELECT id, name, email, phone, username, password FROM agents WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $identifier, $identifier);
    $stmt->execute();
    $result = $stmt->get_result();
    $agent = $result->fetch_assoc();
    $stmt->close();
    return $agent;
}

function agentExists($conn, $email, $username) {
    $stmt = $conn->prepare("SELECT id FROM agents WHERE email = ? OR username = ?");
    $stmt->bind_param("ss", $email, $username);
    $stmt->execute();
    $stmt->store_result();
    $exists = $stmt->num_rows > 0;
    $stmt->close();
    return $exists;
}

function createAgent($conn, $name, $email, $phone, $username, $hashedPassword) {
    $stmt = $conn->prepare("INSERT INTO agents (name, email, phone, username, password) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $phone, $username, $hashedPassword);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

function getAllSchedules($conn) {
    $schedules = [];
    $result = $conn->query("SELECT * FROM agent_schedules ORDER BY id ASC");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $schedules[] = $row;
        }
    }
    return $schedules;
}

function getAgentBookings($conn, $agentId) {
    $bookings = [];
    $stmt = $conn->prepare("SELECT * FROM agent_bookings WHERE agent_id = ? ORDER BY id DESC");
    $stmt->bind_param("i", $agentId);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $bookings[] = $row;
    }
    $stmt->close();
    return $bookings;
}

function findBookingByCode($conn, $ticketCode) {
    $stmt = $conn->prepare("SELECT * FROM agent_bookings WHERE ticket_code = ?");
    $stmt->bind_param("s", $ticketCode);
    $stmt->execute();
    $result = $stmt->get_result();
    $booking = $result->fetch_assoc();
    $stmt->close();
    return $booking;
}
?>