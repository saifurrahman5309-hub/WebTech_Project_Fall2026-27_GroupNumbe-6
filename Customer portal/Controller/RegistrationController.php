<?php
require_once __DIR__ . "/../Model/db.php";

function validateName($Name) {
    if ($Name == "") return "Name Required";
    if (!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $Name)) {
        return "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
    }
    return "";
}

function validatePhone($Phone) {
    if ($Phone == "") return "Phone Number Required";
    if (!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/", $Phone)) {
        return "Enter a valid Bangladeshi number (e.g. 01712345678)";
    }
    return "";
}

function validateEmail($Email) {
    if ($Email == "") return "Email Is Required";
    if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) return "Enter a Valid Email Address";
    return "";
}

function validateUserName($UserName) {
    if ($UserName == "") return "Username Is Required";
    if (!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $UserName)) {
        return "Username Must be 4-20 characters (letters, numbers, underscore)";
    }
    return "";
}

function validatePassword($Password) {
    if ($Password == "") return "Password Is Required";
    if (strlen($Password) < 8) return "Password Must be at least 8 characters";
    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password)) {
        return "Password must contain uppercase, lowercase, number and special character";
    }
    return "";
}

$Name = $Password = $Email = $UserName = $Phone = $Gender = $DOB = $NID = $Address = "";
$NameError = $PhoneError = $EmailError = $UserNameError = $PasswordError = "";
$GenderError = $DOBError = $NIDError = $AddressError = $ConfirmError = "";

// ---------- AJAX USERNAME CHECK ----------
if (isset($_POST["checkUser"])) {
    $UserName = trim($_POST["username"] ?? "");
    $UserNameError = validateUserName($UserName);
    if ($UserNameError == "") {
        $db = new Database();
        if ($db->userExist($UserName, "")) {
            $UserNameError = "UserName Exist";
        }
    }
    echo $UserNameError == "" ? "<span class='success'> User Name Available </span>" : $UserNameError;
    exit();
}

// ---------- REGISTRATION FORM SUBMIT ----------
if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $Name     = trim($_POST["Name"] ?? "");
    $Phone    = trim($_POST["Phone"] ?? "");
    $Email    = trim($_POST["Email"] ?? "");
    $UserName = trim($_POST["username"] ?? "");
    $Password = $_POST["password"] ?? "";
    $Confirm  = $_POST["confirm_password"] ?? "";
    $Gender   = $_POST["gender"] ?? "";
    $DOB      = $_POST["dob"] ?? "";
    $NID      = trim($_POST["nid"] ?? "");
    $Address  = trim($_POST["address"] ?? "");

    $NameError     = validateName($Name);
    $PhoneError    = validatePhone($Phone);
    $EmailError    = validateEmail($Email);
    $UserNameError = validateUserName($UserName);
    $PasswordError = validatePassword($Password);

    if ($Gender === "") {
        $GenderError = "Please select a gender.";
    }
    if ($DOB === "") {
        $DOBError = "Please select your DOB.";
    } else {
        $age = (new DateTime())->diff(new DateTime($DOB))->y;
        if ($age < 16) $DOBError = "Must be at least 16 years old.";
    }
    if (!preg_match("/^[0-9]{10}$/", $NID)) $NIDError = "NID must be exactly 10 digits.";
    if (strlen($Address) < 10) $AddressError = "Address must be at least 10 characters.";
    if ($Confirm !== $Password) $ConfirmError = "Passwords do not match.";

    if ($NameError == "" && $PhoneError == "" && $EmailError == "" &&
        $UserNameError == "" && $PasswordError == "" && $GenderError == "" &&
        $DOBError == "" && $NIDError == "" && $AddressError == "" && $ConfirmError == "") {

        $db = new Database();
        if ($db->userExist($UserName, $Email)) {
            $UserNameError = "UserName or Email Already Exist";
        } else if ($db->customerCreateUser($Name, $Phone, $Email, $UserName, $Password, $Gender, $DOB, $NID, $Address)) {
            header("Location: CustomerLogin.php");
            exit();
        } else {
            $UserNameError = "Registration Failed, try again";
        }
    }
}
?>