<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "bus_management";


$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}


$conn->query("CREATE DATABASE IF NOT EXISTS `$dbname`");
$conn->select_db($dbname);
$conn->set_charset("utf8mb4");


$conn->query("CREATE TABLE IF NOT EXISTS agents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(30) NOT NULL,
    username VARCHAR(60) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->query("CREATE TABLE IF NOT EXISTS schedules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bus_number VARCHAR(30) NOT NULL UNIQUE,
    route_from VARCHAR(80) NOT NULL,
    route_to VARCHAR(80) NOT NULL,
    departure_time VARCHAR(20) NOT NULL,
    total_seats INT NOT NULL DEFAULT 40,
    available_seats INT NOT NULL DEFAULT 40,
    fare DECIMAL(10,2) NOT NULL
)");

$conn->query("CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ticket_code VARCHAR(30) NOT NULL UNIQUE,
    passenger_name VARCHAR(100) NOT NULL,
    passenger_phone VARCHAR(30) NOT NULL,
    bus_number VARCHAR(30) NOT NULL,
    route VARCHAR(160) NOT NULL,
    seat_number VARCHAR(20) NOT NULL,
    travel_date DATE NOT NULL,
    fare DECIMAL(10,2) NOT NULL,
    status ENUM('Confirmed', 'Verified', 'Cancelled') DEFAULT 'Confirmed',
    agent_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (agent_id) REFERENCES agents(id) ON DELETE SET NULL
)");


$conn->query("INSERT IGNORE INTO agents (name, email, phone, username, password)
    VALUES ('Demo Agent', 'agent1@busms.com', '01700000000', 'agent1', '\$2y\$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi')");


$checkSchedules = $conn->query("SELECT COUNT(*) AS cnt FROM schedules");
if ($checkSchedules && $checkSchedules->fetch_assoc()['cnt'] == 0) {
    $conn->query("INSERT INTO schedules (bus_number, route_from, route_to, departure_time, total_seats, available_seats, fare) VALUES
        ('BMS-101', 'Dhaka', 'Chattogram', '08:00 AM', 40, 32, 800.00),
        ('BMS-102', 'Dhaka', 'Sylhet', '09:30 AM', 40, 28, 700.00),
        ('BMS-103', 'Dhaka', 'Rajshahi', '11:00 AM', 36, 20, 650.00),
        ('BMS-104', 'Dhaka', 'Khulna', '02:00 PM', 40, 35, 750.00)");
}
?>
