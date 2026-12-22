<?php
require_once __DIR__ . "/../Model/db.php";

session_start();
if (empty($_SESSION["loged_in"]))
    {
        header("Location: Login.php");
        exit();
    }

function validateBookingId($BookingId)
{
    if ($BookingId == "")
        {
            return "Enter Booking ID";
        }
    if (!preg_match("/^BKG-\d{3,4}$/", $BookingId))
        {
            return "Booking ID format must be BKG-101 or BKG-1001";
        }
    return "";
}

function validatePassengerName($Name)
{
    if ($Name == "")
        {
            return "Enter passenger name";
        }
    if (strlen($Name) < 3)
        {
            return "Passenger name must be at least 3 characters";
        }
    if (!preg_match("/^[A-Za-z\s.]+$/", $Name))
        {
            return "Passenger name can only contain letters, dots, and spaces";
        }
    return "";
}

function validatePassengerPhone($Phone)
{
    if ($Phone == "")
        {
            return "Enter phone number";
        }
    if (!preg_match("/^01[3-9]\d{8}$/", $Phone))
        {
            return "Enter valid 11-digit BD phone number starting with 01 (e.g. 01712345678)";
        }
    return "";
}

function validateRouteSelect($Route)
{
    if ($Route == "")
        {
            return "Select an assigned route";
        }
    return "";
}

function validateSeatNumber($Seat)
{
    if ($Seat == "")
        {
            return "Enter seat number";
        }
    if (!preg_match("/^[A-J][1-4]$/", $Seat))
        {
            return "Seat format must be A1 to J4 (e.g. A1, B2, C4)";
        }
    return "";
}

function validateFare($Fare)
{
    if ($Fare == "")
        {
            return "Enter fare amount";
        }
    if (!preg_match("/^\d+$/", $Fare))
        {
            return "Fare must be a whole number between 50 and 5000 BDT";
        }
    $num = (int)$Fare;
    if ($num < 50 || $num > 5000)
        {
            return "Fare must be a whole number between 50 and 5000 BDT";
        }
    return "";
}

function validateBookingStatus($Status)
{
    if (!in_array($Status, ["Confirmed", "Pending", "Cancelled"], true))
        {
            return "Select booking status";
        }
    return "";
}

$EditId = 0;
$BookingId = $PassengerName = $PassengerPhone = $RouteSelect = $SeatNumber = $BookingStatus = "";
$Fare = "";
$RouteId = "";
$Terms = false;
$BookingIdError = $PassengerNameError = $PassengerPhoneError = $RouteSelectError = $SeatNumberError = $FareError = $BookingStatusError = $TermsError = "";
$Message = "";

if (isset($_GET["delete"]))
    {
        $db = new Database();
        $db->deleteBooking((int)$_GET["delete"]);
        header("Location: BookingManagement.php");
        exit();
    }

if (isset($_GET["edit"]))
    {
        $EditId = (int)$_GET["edit"];
        $db = new Database();
        $row = $db->getBooking($EditId);
        if ($row)
            {
                $BookingId = $row["booking_id"];
                $PassengerName = $row["passenger_name"];
                $PassengerPhone = $row["passenger_phone"];
                $RouteSelect = $row["route_select"];
                $RouteId = $row["route_id"] ?? "";
                $SeatNumber = $row["seat_number"];
                $Fare = $row["fare"];
                $BookingStatus = $row["booking_status"];
            }
    }

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $EditId = (int)($_POST["editId"] ?? 0);
        $BookingId = trim($_POST["bookingId"] ?? "");
        $PassengerName = trim($_POST["passengerName"] ?? "");
        $PassengerPhone = trim($_POST["passengerPhone"] ?? "");
        $RouteId = trim($_POST["routeSelect"] ?? "");
        $SeatNumber = trim($_POST["seatNumber"] ?? "");
        $Fare = trim($_POST["fare"] ?? "");
        $BookingStatus = trim($_POST["bookingStatus"] ?? "");
        $Terms = isset($_POST["terms"]);

        $BookingIdError = validateBookingId($BookingId);
        $PassengerNameError = validatePassengerName($PassengerName);
        $PassengerPhoneError = validatePassengerPhone($PassengerPhone);
        $RouteSelectError = validateRouteSelect($RouteId);
        $SeatNumberError = validateSeatNumber($SeatNumber);
        $FareError = validateFare($Fare);
        $BookingStatusError = validateBookingStatus($BookingStatus);
        $TermsError = $Terms ? "" : "Payment and verification confirmation is required";

        if ($BookingIdError == "" && $PassengerNameError == "" && $PassengerPhoneError == "" && $RouteSelectError == "" && $SeatNumberError == "" && $FareError == "" && $BookingStatusError == "" && $TermsError == "")
            {
                $db = $db ?? new Database();
                $routeRow = $db->getRoute((int)$RouteId);
                if (!$routeRow)
                    {
                        $RouteSelectError = "Select an assigned route";
                    }
                else if ($db->bookingExist($BookingId, $EditId))
                    {
                        $BookingIdError = "Booking ID already exists";
                    }
                else
                    {
                        $RouteSelect = $routeRow["start_location"] . " to " . $routeRow["destination"];
                        if ($EditId > 0)
                            {
                                $db->updateBooking($EditId, $BookingId, $PassengerName, $PassengerPhone, $RouteSelect, $SeatNumber, (int)$Fare, $BookingStatus, (int)$RouteId);
                            }
                        else
                            {
                                $db->createBooking($BookingId, $PassengerName, $PassengerPhone, $RouteSelect, $SeatNumber, (int)$Fare, $BookingStatus, (int)$RouteId);
                            }
                        header("Location: BookingManagement.php");
                        exit();
                    }
            }
    }

$db = $db ?? new Database();
$bookings = $db->getBookings();
$routes = $db->getRoutes();
?>
