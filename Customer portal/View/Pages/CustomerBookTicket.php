<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: CustomerLogin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/Customer.css">
    <script src="../JS/Customer.js" defer></script>
    <title>Book Ticket - Bus Management System</title>
</head>
<body>
    <div class="brand-hero">
        <img src="../../Images/logo.jpg" id="logo" alt="Bus Management Logo">
        <h1>Bus Management System</h1>
        <p>Search &amp; Book Tickets</p>
    </div>

    <div class="main-content">
        <div class="admin-nav">
            <a href="CustomerRegistration.php">Registration</a>
            <a href="CustomerDashboard.php">Dashboard</a>
            <a href="CustomerBookTicket.php" class="active">Book Ticket</a>
            <a href="CustomerTickets.php">My Tickets</a>
            <a href="CustomerProfile.php">Profile</a>
            <a href="CustomerSupport.php">Support</a>
            <a href="../../Controller/LogoutController.php" class="nav-home">Logout</a>
        </div>

        <fieldset>
            <legend>Search Available Buses</legend>
            <form onsubmit="return searchBusesAJAX()" novalidate>
                <table class="form-layout">
                    <tr><td>Departure City:</td><td>
                        <select id="FromCity">
                            <option value="">-- Select --</option>
                            <option>Dhaka</option>
                            <option>Chittagong</option>
                            <option>Sylhet</option>
                            <option>Rajshahi</option>
                            <option>Khulna</option>
                        </select>
                        <p class="input-error" id="FromError"></p>
                    </td></tr>
                    <tr><td>Destination City:</td><td>
                        <select id="ToCity">
                            <option value="">-- Select --</option>
                            <option>Chittagong</option>
                            <option>Dhaka</option>
                            <option>Cox's Bazar</option>
                            <option>Sylhet</option>
                        </select>
                        <p class="input-error" id="ToError"></p>
                    </td></tr>
                    <tr><td>Travel Date:</td><td>
                        <input type="date" id="TravelDate">
                        <p class="input-error" id="TravelDateError"></p>
                    </td></tr>
                    <tr><td>Coach Type:</td><td>
                        <select id="CoachType">
                            <option>Any</option>
                            <option>AC Business</option>
                            <option>AC Sleeper</option>
                            <option>Non-AC</option>
                        </select>
                    </td></tr>
                </table>
                <div class="form-buttons">
                    <input type="submit" id="submit" value="Search Available Buses">
                </div>
            </form>
            <div id="SearchResult" style="margin-top:15px;"></div>
        </fieldset>

        <fieldset>
            <legend>Select Your Seat</legend>
            <p id="busLabel" style="text-align:center; font-weight:bold; color:#4c1d95;">Please search and select a bus first.</p>

            <div class="seat-container">
                <div class="steering-wheel">⭕</div>
                <div class="seat-grid">
                    <div class="seat">A1</div><div class="seat">A2</div><div class="aisle"></div><div class="seat">A3</div><div class="seat">A4</div>
                    <div class="seat">B1</div><div class="seat">B2</div><div class="aisle"></div><div class="seat">B3</div><div class="seat">B4</div>
                    <div class="seat">C1</div><div class="seat">C2</div><div class="aisle"></div><div class="seat">C3</div><div class="seat">C4</div>
                    <div class="seat">D1</div><div class="seat">D2</div><div class="aisle"></div><div class="seat">D3</div><div class="seat">D4</div>
                    <div class="seat">E1</div><div class="seat">E2</div><div class="aisle"></div><div class="seat">E3</div><div class="seat">E4</div>
                    <div class="seat">F1</div><div class="seat">F2</div><div class="aisle"></div><div class="seat">F3</div><div class="seat">F4</div>
                    <div class="seat">G1</div><div class="seat">G2</div><div class="aisle"></div><div class="seat">G3</div><div class="seat">G4</div>
                    <div class="seat">H1</div><div class="seat">H2</div><div class="aisle"></div><div class="seat">H3</div><div class="seat">H4</div>
                    <div class="seat">I1</div><div class="seat">I2</div><div class="aisle"></div><div class="seat">I3</div><div class="seat">I4</div>
                    <div class="seat">J1</div><div class="seat">J2</div><div class="aisle"></div><div class="seat">J3</div><div class="seat">J4</div>
                </div>
                <div class="seat-legend">
                    <div><span class="legend-box" style="background-color: white; border: 2px solid #c4b5fd;"></span> Available</div>
                    <div><span class="legend-box" style="background-color: #7c3aed;"></span> Selected</div>
                    <div><span class="legend-box" style="background-color: #ffe4e6; border: 2px solid #fecdd3;"></span> Booked</div>
                </div>
            </div>

            <p class="input-error" id="SeatError" style="text-align:center;"></p>
            <div class="form-buttons" style="text-align: center; margin-top: 20px;">
                <input type="button" id="PayBtn" value="Confirm Selection &amp; Pay" onclick="validateSeatSelection()">
            </div>
            <p id="SeatResult"></p>
        </fieldset>
    </div>
    <div class="site-footer"><h5>Bus Management System &bull; Final Course Project</h5></div>
</body>
</html>