<?php
class Database {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "group6_db";
    private $conn;

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if ($this->conn->connect_error) {
            die("database connection failed" . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function __destruct() {
        if ($this->conn) {
            $this->conn->close();
        }
    }

    public function userExist($username, $email) {
        $sql = "SELECT id FROM users WHERE username = ? OR email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    public function createuser($name, $phone, $email, $username, $password, $gender = null, $dob = null, $nid = null, $address = null) {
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

    public function loginUser($UserName, $Password) {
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
        $stmt->close();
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
}
?>