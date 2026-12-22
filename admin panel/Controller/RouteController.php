<?php
require_once __DIR__ . "/../Model/db.php";

session_start();
if (empty($_SESSION["loged_in"]))
    {
        header("Location: Login.php");
        exit();
    }

function validateTripId($TripId)
{
    if ($TripId == "")
        {
            return "Enter Trip ID";
        }
    if (!preg_match("/^TRP-\d{3,4}$/", $TripId))
        {
            return "Trip ID format must be TRP-101 or TRP-1001";
        }
    return "";
}

function validateStart($Start)
{
    if ($Start == "")
        {
            return "Enter start location";
        }
    if (strlen($Start) < 3)
        {
            return "Start location must be at least 3 characters";
        }
    if (!preg_match("/^[A-Za-z\s]+$/", $Start))
        {
            return "Start location must contain letters only";
        }
    return "";
}

function validateDest($Dest, $Start)
{
    if ($Dest == "")
        {
            return "Enter destination";
        }
    if (strlen($Dest) < 3)
        {
            return "Destination must be at least 3 characters";
        }
    if (!preg_match("/^[A-Za-z\s]+$/", $Dest))
        {
            return "Destination must contain letters only";
        }
    if (strtolower($Start) == strtolower($Dest))
        {
            return "Start location and destination cannot be the same";
        }
    return "";
}

function validateBusSelect($BusSelect)
{
    if ($BusSelect == "")
        {
            return "Select an assigned bus";
        }
    return "";
}

function validateDriver($Driver)
{
    if ($Driver == "")
        {
            return "Enter driver name";
        }
    if (strlen($Driver) < 3)
        {
            return "Driver name must be at least 3 characters";
        }
    if (!preg_match("/^[A-Za-z\s.]+$/", $Driver))
        {
            return "Driver name can only contain letters, dots, and spaces";
        }
    return "";
}

function validateDeparture($Departure)
{
    if ($Departure == "")
        {
            return "Select departure time";
        }
    return "";
}

function validatePrice($Price)
{
    if ($Price == "")
        {
            return "Enter ticket price";
        }
    if (!preg_match("/^\d+$/", $Price))
        {
            return "Price must be a whole number between 50 and 5000 BDT";
        }
    $num = (int)$Price;
    if ($num < 50 || $num > 5000)
        {
            return "Price must be a whole number between 50 and 5000 BDT";
        }
    return "";
}

$EditId = 0;
$TripId = $StartLocation = $Destination = $BusSelect = $DriverName = $DepartureTime = "";
$TicketPrice = "";
$BusId = "";
$ScheduleConfirm = false;
$TripIdError = $StartError = $DestError = $BusSelectError = $DriverError = $DepartureError = $PriceError = $ConfirmError = "";
$Message = "";

if (isset($_GET["delete"]))
    {
        $db = new Database();
        $db->deleteRoute((int)$_GET["delete"]);
        header("Location: RouteSchedule.php");
        exit();
    }

if (isset($_GET["edit"]))
    {
        $EditId = (int)$_GET["edit"];
        $db = new Database();
        $row = $db->getRoute($EditId);
        if ($row)
            {
                $TripId = $row["trip_id"];
                $StartLocation = $row["start_location"];
                $Destination = $row["destination"];
                $BusSelect = $row["bus_select"];
                $BusId = $row["bus_id"] ?? "";
                $DriverName = $row["driver_name"];
                $DepartureTime = $row["departure_time"];
                $TicketPrice = $row["ticket_price"];
            }
    }

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $EditId = (int)($_POST["editId"] ?? 0);
        $TripId = trim($_POST["tripId"] ?? "");
        $StartLocation = trim($_POST["startLocation"] ?? "");
        $Destination = trim($_POST["destination"] ?? "");
        $BusId = trim($_POST["busSelect"] ?? "");
        $DriverName = trim($_POST["driverName"] ?? "");
        $DepartureTime = trim($_POST["departureTime"] ?? "");
        $TicketPrice = trim($_POST["ticketPrice"] ?? "");
        $ScheduleConfirm = isset($_POST["scheduleConfirm"]);

        $TripIdError = validateTripId($TripId);
        $StartError = validateStart($StartLocation);
        $DestError = validateDest($Destination, $StartLocation);
        $BusSelectError = validateBusSelect($BusId);
        $DriverError = validateDriver($DriverName);
        $DepartureError = validateDeparture($DepartureTime);
        $PriceError = validatePrice($TicketPrice);
        $ConfirmError = $ScheduleConfirm ? "" : "You must confirm this route";

        if ($TripIdError == "" && $StartError == "" && $DestError == "" && $BusSelectError == "" && $DriverError == "" && $DepartureError == "" && $PriceError == "" && $ConfirmError == "")
            {
                $db = $db ?? new Database();
                $busRow = $db->getBus((int)$BusId);
                if (!$busRow)
                    {
                        $BusSelectError = "Select an assigned bus";
                    }
                else if ($db->routeExist($TripId, $EditId))
                    {
                        $TripIdError = "Trip ID already exists";
                    }
                else
                    {
                        $BusSelect = $busRow["bus_number"] . " (" . $busRow["bus_type"] . ")";
                        if ($EditId > 0)
                            {
                                $db->updateRoute($EditId, $TripId, $StartLocation, $Destination, $BusSelect, $DriverName, $DepartureTime, (int)$TicketPrice, (int)$BusId);
                            }
                        else
                            {
                                $db->createRoute($TripId, $StartLocation, $Destination, $BusSelect, $DriverName, $DepartureTime, (int)$TicketPrice, (int)$BusId);
                            }
                        header("Location: RouteSchedule.php");
                        exit();
                    }
            }
    }

$db = $db ?? new Database();
$routes = $db->getRoutes();
$buses = $db->getBuses();
?>
