<?php
require_once __DIR__ . "/../Model/db.php";

session_start();
if (empty($_SESSION["loged_in"]))
    {
        header("Location: Login.php");
        exit();
    }

function validateUserCode($UserCode)
{
    if ($UserCode == "")
        {
            return "Enter User ID";
        }
    if (!preg_match("/^USR-\d{3,4}$/", $UserCode))
        {
            return "User ID format must be USR-101 or USR-1001";
        }
    return "";
}

function validateStaffName($Name)
{
    if ($Name == "")
        {
            return "Enter your full name";
        }
    if (strlen($Name) < 3)
        {
            return "Name must be at least 3 characters";
        }
    if (!preg_match("/^[A-Za-z\s.]+$/", $Name))
        {
            return "Name can contain only letters, dots, and spaces";
        }
    return "";
}

function validateStaffEmail($Email)
{
    if ($Email == "")
        {
            return "Enter your email address";
        }
    if (!filter_var($Email, FILTER_VALIDATE_EMAIL))
        {
            return "Enter a valid email address (e.g. name@example.com)";
        }
    return "";
}

function validateRole($Role)
{
    if (!in_array($Role, ["Admin", "Customer", "Ticket Checker", "Supervisor"], true))
        {
            return "Select a role";
        }
    return "";
}

function validateAccountStatus($Status)
{
    if (!in_array($Status, ["Active", "Inactive"], true))
        {
            return "Select account status";
        }
    return "";
}

$EditId = 0;
$UserCode = $Name = $Email = $Role = $AccountStatus = "";
$Terms = false;
$UserCodeError = $NameError = $EmailError = $RoleError = $AccountStatusError = $TermsError = "";
$Message = "";

if (isset($_GET["delete"]))
    {
        $db = new Database();
        $db->deleteStaff((int)$_GET["delete"]);
        header("Location: UserManagement.php");
        exit();
    }

if (isset($_GET["edit"]))
    {
        $EditId = (int)$_GET["edit"];
        $db = new Database();
        $row = $db->getStaffById($EditId);
        if ($row)
            {
                $UserCode = $row["user_code"];
                $Name = $row["name"];
                $Email = $row["email"];
                $Role = $row["role"];
                $AccountStatus = $row["status"];
            }
    }

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $EditId = (int)($_POST["editId"] ?? 0);
        $UserCode = trim($_POST["userId"] ?? "");
        $Name = trim($_POST["name"] ?? "");
        $Email = trim($_POST["email"] ?? "");
        $Role = trim($_POST["role"] ?? "");
        $AccountStatus = trim($_POST["accountStatus"] ?? "");
        $Terms = isset($_POST["terms"]);

        $UserCodeError = validateUserCode($UserCode);
        $NameError = validateStaffName($Name);
        $EmailError = validateStaffEmail($Email);
        $RoleError = validateRole($Role);
        $AccountStatusError = validateAccountStatus($AccountStatus);
        $TermsError = $Terms ? "" : "Authorization confirmation is required";

        if ($UserCodeError == "" && $NameError == "" && $EmailError == "" && $RoleError == "" && $AccountStatusError == "" && $TermsError == "")
            {
                $db = $db ?? new Database();
                if ($db->staffExist($UserCode, $Email, $EditId))
                    {
                        $UserCodeError = "User ID or Email already exists";
                    }
                else if ($EditId > 0)
                    {
                        $db->updateStaff($EditId, $UserCode, $Name, $Email, $Role, $AccountStatus);
                        header("Location: UserManagement.php");
                        exit();
                    }
                else
                    {
                        $db->createStaff($UserCode, $Name, $Email, $Role, $AccountStatus);
                        header("Location: UserManagement.php");
                        exit();
                    }
            }
    }

$db = $db ?? new Database();
$staffList = $db->getStaff();
?>
