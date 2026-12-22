<?php
require_once __DIR__ . "/../../Controller/RouteController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/Style.css">
    <script src="../JS/admin.js" defer></script>
    <title>Route &amp; Schedule Management - Admin</title>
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
            <a href="RouteSchedule.php" class="active">Routes &amp; Schedules</a>
            <a href="BookingManagement.php">Bookings</a>
            <a href="UserManagement.php">Users</a>
        </div>

        <form id="tripForm" method="post" action="">
            <input type="hidden" name="editId" value="<?php echo $EditId; ?>">
            <fieldset>
                <legend>Add Inter-City Route &amp; Departure Schedule</legend>
                <table class="form-layout">
                    <tr>
                        <td class="label-col"><label for="tripId">Schedule ID:</label></td>
                        <td>
                            <input type="text" name="tripId" id="tripId" class="form-control" placeholder="e.g. TRP-101 or TRP-1001" value="<?php echo htmlspecialchars((string)$TripId); ?>">
                            <p id="TripIdError" class="input-error"><?php echo $TripIdError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="startLocation">Departure City:</label></td>
                        <td>
                            <input type="text" name="startLocation" id="startLocation" class="form-control" placeholder="e.g. Dhaka" value="<?php echo htmlspecialchars((string)$StartLocation); ?>">
                            <p id="StartError" class="input-error"><?php echo $StartError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="destination">Destination City:</label></td>
                        <td>
                            <input type="text" name="destination" id="destination" class="form-control" placeholder="e.g. Chittagong" value="<?php echo htmlspecialchars((string)$Destination); ?>">
                            <p id="DestError" class="input-error"><?php echo $DestError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="busSelect">Assigned Coach:</label></td>
                        <td>
                            <select name="busSelect" id="busSelect" class="form-control">
                                <option value="">Select Assigned Bus</option>
                                <?php foreach ($buses as $busOpt) { $optVal = $busOpt["bus_number"] . " (" . $busOpt["bus_type"] . ")"; ?>
                                <option value="<?php echo htmlspecialchars($optVal); ?>" <?php if ($BusSelect == $optVal) echo "selected"; ?>><?php echo htmlspecialchars($optVal); ?></option>
                                <?php } ?>
                            </select>
                            <p id="BusSelectError" class="input-error"><?php echo $BusSelectError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="driverName">Assigned Driver:</label></td>
                        <td>
                            <input type="text" name="driverName" id="driverName" class="form-control" placeholder="e.g. Rafiqul Islam" value="<?php echo htmlspecialchars((string)$DriverName); ?>">
                            <p id="DriverError" class="input-error"><?php echo $DriverError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="departureTime">Departure Time:</label></td>
                        <td>
                            <input type="time" name="departureTime" id="departureTime" class="form-control" value="<?php echo htmlspecialchars((string)$DepartureTime); ?>">
                            <p id="DepartureError" class="input-error"><?php echo $DepartureError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="ticketPrice">Ticket Fare (BDT):</label></td>
                        <td>
                            <input type="number" name="ticketPrice" id="ticketPrice" class="form-control" placeholder="e.g. 850" value="<?php echo htmlspecialchars((string)$TicketPrice); ?>">
                            <p id="PriceError" class="input-error"><?php echo $PriceError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="scheduleConfirm">Route Authorization:</label></td>
                        <td>
                            <label class="choice-label">
                                <input type="checkbox" name="scheduleConfirm" id="scheduleConfirm" <?php if ($ScheduleConfirm) echo "checked"; ?>>
                                Certified route timing and road permit approved
                            </label>
                            <p id="ConfirmError" class="input-error"><?php echo $ConfirmError; ?></p>
                        </td>
                    </tr>
                </table>

                <p id="ResultText"><?php echo $Message; ?></p>

                <div class="form-buttons">
                    <input type="submit" id="submit" value="<?php echo $EditId > 0 ? "Update Route" : "Schedule Route"; ?>">
                    <input type="reset" id="reset" value="Clear Form">
                </div>
            </fieldset>
        </form>

        <fieldset>
            <legend>Active Route Schedules</legend>
            <table class="data-table" id="tripTable">
                <tr>
                    <th>Schedule ID</th>
                    <th>Transit Route</th>
                    <th>Assigned Bus</th>
                    <th>Driver</th>
                    <th>Departure</th>
                    <th>Fare</th>
                    <th>Action</th>
                </tr>
                <?php if (empty($routes)) { ?>
                <tr id="emptyTripRow">
                    <td colspan="7">No scheduled trips configured yet.</td>
                </tr>
                <?php } else { foreach ($routes as $route) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($route["trip_id"]); ?></td>
                    <td><?php echo htmlspecialchars($route["start_location"]); ?> to <?php echo htmlspecialchars($route["destination"]); ?></td>
                    <td><?php echo htmlspecialchars($route["bus_select"]); ?></td>
                    <td><?php echo htmlspecialchars($route["driver_name"]); ?></td>
                    <td><?php echo htmlspecialchars($route["departure_time"]); ?></td>
                    <td><?php echo htmlspecialchars($route["ticket_price"]); ?> BDT</td>
                    <td><a href="RouteSchedule.php?edit=<?php echo $route["id"]; ?>">Edit</a> | <a href="RouteSchedule.php?delete=<?php echo $route["id"]; ?>" onclick="return confirm('Delete this route?');">Delete</a></td>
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
