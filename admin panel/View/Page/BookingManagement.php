<?php
require_once __DIR__ . "/../../Controller/BookingController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/Style.css">
    <script src="../JS/admin.js" defer></script>
    <title>Booking &amp; Ticket Management - Admin</title>
</head>
<body>
    <div class="brand-hero">
        <img src="../Images/logo.jpg" id="logo" alt="Bus Logo">
        <h1>Bus Management System</h1>
        <p>Administration &amp; Fleet Operations Control</p>
    </div>

    <div class="main-content">
        <div class="admin-nav">
            <a href="../../../index.php" class="nav-home">&larr; Portal Home</a>
            <a href="Logout.php" class="nav-logout">Logout</a>
            <a href="Dashboard.php">Dashboard</a>
            <a href="BusManagement.php">Bus Fleet</a>
            <a href="RouteSchedule.php">Routes &amp; Schedules</a>
            <a href="BookingManagement.php" class="active">Bookings</a>
            <a href="UserManagement.php">Users</a>
        </div>

        <form id="bookingForm" method="post" action="">
            <input type="hidden" name="editId" value="<?php echo $EditId; ?>">
            <fieldset>
                <legend>Issue / Register Passenger Booking</legend>
                <table class="form-layout">
                    <tr>
                        <td class="label-col"><label for="bookingId">Booking PNR / ID:</label></td>
                        <td>
                            <input type="text" name="bookingId" id="bookingId" class="form-control" placeholder="e.g. BKG-101 or BKG-1001" value="<?php echo htmlspecialchars((string)$BookingId); ?>">
                            <p id="BookingIdError" class="input-error"><?php echo $BookingIdError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="passengerName">Passenger Name:</label></td>
                        <td>
                            <input type="text" name="passengerName" id="passengerName" class="form-control" placeholder="Enter Full Passenger Name" value="<?php echo htmlspecialchars((string)$PassengerName); ?>">
                            <p id="PassengerNameError" class="input-error"><?php echo $PassengerNameError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="passengerPhone">Mobile Contact:</label></td>
                        <td>
                            <input type="text" name="passengerPhone" id="passengerPhone" class="form-control" placeholder="01XXXXXXXXX (11 digits)" value="<?php echo htmlspecialchars((string)$PassengerPhone); ?>">
                            <p id="PassengerPhoneError" class="input-error"><?php echo $PassengerPhoneError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="routeSelect">Booking Route:</label></td>
                        <td>
                            <select name="routeSelect" id="routeSelect" class="form-control">
                                <option value="">Select Route</option>
                                <?php foreach ($routes as $routeOpt) { $optVal = $routeOpt["start_location"] . " to " . $routeOpt["destination"]; ?>
                                <option value="<?php echo htmlspecialchars($optVal); ?>" <?php if ($RouteSelect == $optVal) echo "selected"; ?>><?php echo htmlspecialchars($optVal); ?></option>
                                <?php } ?>
                            </select>
                            <p id="RouteSelectError" class="input-error"><?php echo $RouteSelectError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="seatNumber">Seat Allocation:</label></td>
                        <td>
                            <input type="text" name="seatNumber" id="seatNumber" class="form-control" placeholder="e.g. A1, B2, C4" value="<?php echo htmlspecialchars((string)$SeatNumber); ?>">
                            <p id="SeatNumberError" class="input-error"><?php echo $SeatNumberError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="fare">Fare Amount (BDT):</label></td>
                        <td>
                            <input type="number" name="fare" id="fare" class="form-control" placeholder="e.g. 850" value="<?php echo htmlspecialchars((string)$Fare); ?>">
                            <p id="FareError" class="input-error"><?php echo $FareError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label>Booking Status:</label></td>
                        <td>
                            <label class="choice-label"><input type="radio" name="bookingStatus" id="statusConfirmed" value="Confirmed" <?php if ($BookingStatus == "Confirmed") echo "checked"; ?>> Confirmed</label>
                            <label class="choice-label"><input type="radio" name="bookingStatus" id="statusPending" value="Pending" <?php if ($BookingStatus == "Pending") echo "checked"; ?>> Pending</label>
                            <label class="choice-label"><input type="radio" name="bookingStatus" id="statusCancelled" value="Cancelled" <?php if ($BookingStatus == "Cancelled") echo "checked"; ?>> Cancelled</label>
                            <p id="BookingStatusError" class="input-error"><?php echo $BookingStatusError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="terms">Counter Verification:</label></td>
                        <td>
                            <label class="choice-label">
                                <input type="checkbox" name="terms" id="terms" <?php if ($Terms) echo "checked"; ?>>
                                Passenger payment and NID verified at counter
                            </label>
                            <p id="TermsError" class="input-error"><?php echo $TermsError; ?></p>
                        </td>
                    </tr>
                </table>

                <p id="ResultText"><?php echo $Message; ?></p>

                <div class="form-buttons">
                    <input type="submit" id="submit" value="<?php echo $EditId > 0 ? "Update Booking" : "Confirm Booking"; ?>">
                    <input type="reset" id="reset" value="Clear Form">
                </div>
            </fieldset>
        </form>

        <fieldset>
            <legend>Recent Passenger Manifest</legend>
            <table class="data-table" id="bookingTable">
                <tr>
                    <th>PNR ID</th>
                    <th>Passenger</th>
                    <th>Mobile</th>
                    <th>Route</th>
                    <th>Seat</th>
                    <th>Fare</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                <?php if (empty($bookings)) { ?>
                <tr id="emptyBookingRow">
                    <td colspan="8">No passenger reservations issued yet.</td>
                </tr>
                <?php } else { foreach ($bookings as $booking) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($booking["booking_id"]); ?></td>
                    <td><?php echo htmlspecialchars($booking["passenger_name"]); ?></td>
                    <td><?php echo htmlspecialchars($booking["passenger_phone"]); ?></td>
                    <td><?php echo htmlspecialchars($booking["route_select"]); ?></td>
                    <td><?php echo htmlspecialchars($booking["seat_number"]); ?></td>
                    <td><?php echo htmlspecialchars($booking["fare"]); ?> BDT</td>
                    <td><?php echo htmlspecialchars($booking["booking_status"]); ?></td>
                    <td><a href="BookingManagement.php?edit=<?php echo $booking["id"]; ?>">Edit</a> | <a href="BookingManagement.php?delete=<?php echo $booking["id"]; ?>" onclick="return confirm('Delete this booking?');">Delete</a></td>
                </tr>
                <?php } } ?>
            </table>
        </fieldset>
    </div>

    <div class="site-footer">
        <h5>Bus Management System &bull; Final Course Project</h5>
    </div>
</body>
</html>
