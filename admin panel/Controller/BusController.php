<?php
require_once __DIR__ . "/../Model/db.php";

session_start();
if (empty($_SESSION["loged_in"]))
    {
        header("Location: Login.php");
        exit();
    }

function validateBusId($BusId)
{
    if ($BusId == "")
        {
            return "Enter Bus ID";
        }
    if (!preg_match("/^B-\d{3,4}$/", $BusId))
        {
            return "Bus ID format must be B-101 or B-1001";
        }
    return "";
}

function validateBusNumber($BusNumber)
{
    if ($BusNumber == "")
        {
            return "Enter Bus Number";
        }
    if (strlen($BusNumber) < 5)
        {
            return "Bus number must be at least 5 characters";
        }
    if (!preg_match("/^[A-Za-z0-9\- ]+$/", $BusNumber))
        {
            return "Bus number can only contain letters, numbers, hyphens, and spaces";
        }
    return "";
}

function validateBusType($BusType)
{
    if (!in_array($BusType, ["AC Deluxe", "Non-AC", "Sleeper Coach"], true))
        {
            return "Select Bus Type";
        }
    return "";
}

function validateCapacity($Capacity)
{
    if ($Capacity == "")
        {
            return "Enter bus capacity";
        }
    if (!preg_match("/^\d+$/", $Capacity))
        {
            return "Capacity must be a whole number between 10 and 80";
        }
    $num = (int)$Capacity;
    if ($num < 10 || $num > 80)
        {
            return "Capacity must be a whole number between 10 and 80";
        }
    return "";
}

function validateBusStatus($Status)
{
    if (!in_array($Status, ["Active", "Inactive", "Maintenance"], true))
        {
            return "Select a bus status";
        }
    return "";
}

$EditId = 0;
$BusId = $BusNumber = $BusType = $Status = "";
$Capacity = "";
$Fitness = false;
$BusIdError = $BusNumberError = $BusTypeError = $CapacityError = $StatusError = $FitnessError = "";
$Message = "";

if (isset($_GET["delete"]))
    {
        $db = new Database();
        $db->deleteBus((int)$_GET["delete"]);
        header("Location: BusManagement.php");
        exit();
    }

if (isset($_GET["edit"]))
    {
        $EditId = (int)$_GET["edit"];
        $db = new Database();
        $row = $db->getBus($EditId);
        if ($row)
            {
                $BusId = $row["bus_id"];
                $BusNumber = $row["bus_number"];
                $BusType = $row["bus_type"];
                $Capacity = $row["capacity"];
                $Status = $row["status"];
                $Fitness = ((int)$row["fitness"] == 1);
            }
    }

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $EditId = (int)($_POST["editId"] ?? 0);
        $BusId = trim($_POST["busId"] ?? "");
        $BusNumber = trim($_POST["busNumber"] ?? "");
        $BusType = trim($_POST["busType"] ?? "");
        $Capacity = trim($_POST["capacity"] ?? "");
        $Status = trim($_POST["status"] ?? "");
        $Fitness = isset($_POST["fitnessCert"]);

        $BusIdError = validateBusId($BusId);
        $BusNumberError = validateBusNumber($BusNumber);
        $BusTypeError = validateBusType($BusType);
        $CapacityError = validateCapacity($Capacity);
        $StatusError = validateBusStatus($Status);
        $FitnessError = $Fitness ? "" : "Fitness certificate must be verified";

        if ($BusIdError == "" && $BusNumberError == "" && $BusTypeError == "" && $CapacityError == "" && $StatusError == "" && $FitnessError == "")
            {
                $db = $db ?? new Database();
                if ($db->busExist($BusId, $BusNumber, $EditId))
                    {
                        $BusIdError = "Bus ID or Plate Number already exists";
                    }
                else if ($EditId > 0)
                    {
                        $db->updateBus($EditId, $BusId, $BusNumber, $BusType, (int)$Capacity, $Status, $Fitness ? 1 : 0);
                        header("Location: BusManagement.php");
                        exit();
                    }
                else
                    {
                        $db->createBus($BusId, $BusNumber, $BusType, (int)$Capacity, $Status, $Fitness ? 1 : 0);
                        header("Location: BusManagement.php");
                        exit();
                    }
            }
    }

$db = $db ?? new Database();
$buses = $db->getBuses();
?>
