<?php
require_once __DIR__ . "/../../Controller/BusController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/Style.css">
    <script src="../JS/admin.js" defer></script>
    <title>Bus Fleet Management - Admin</title>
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
            <a href="BusManagement.php" class="active">Bus Fleet</a>
            <a href="RouteSchedule.php">Routes &amp; Schedules</a>
            <a href="BookingManagement.php">Bookings</a>
            <a href="UserManagement.php">Users</a>
        </div>

        <form id="busForm" method="post" action="">
            <input type="hidden" name="editId" value="<?php echo $EditId; ?>">
            <fieldset>
                <legend>Register New Bus to Fleet</legend>
                <table class="form-layout">
                    <tr>
                        <td class="label-col"><label for="busId">Bus ID:</label></td>
                        <td>
                            <input type="text" name="busId" id="busId" class="form-control" placeholder="e.g. B-101 or B-1001" value="<?php echo htmlspecialchars((string)$BusId); ?>">
                            <p id="BusIdError" class="input-error"><?php echo $BusIdError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="busNumber">Bus Plate Number:</label></td>
                        <td>
                            <input type="text" name="busNumber" id="busNumber" class="form-control" placeholder="e.g. DHAKA-METRO-1101" value="<?php echo htmlspecialchars((string)$BusNumber); ?>">
                            <p id="BusNumberError" class="input-error"><?php echo $BusNumberError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="busType">Coach Type:</label></td>
                        <td>
                            <select name="busType" id="busType" class="form-control">
                                <option value="">Select Bus Type</option>
                                <option value="AC Deluxe" <?php if ($BusType == "AC Deluxe") echo "selected"; ?>>AC Deluxe</option>
                                <option value="Non-AC" <?php if ($BusType == "Non-AC") echo "selected"; ?>>Non-AC</option>
                                <option value="Sleeper Coach" <?php if ($BusType == "Sleeper Coach") echo "selected"; ?>>Sleeper Coach</option>
                            </select>
                            <p id="BusTypeError" class="input-error"><?php echo $BusTypeError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="capacity">Seating Capacity:</label></td>
                        <td>
                            <input type="number" name="capacity" id="capacity" class="form-control" placeholder="10 to 80 passenger seats" value="<?php echo htmlspecialchars((string)$Capacity); ?>">
                            <p id="CapacityError" class="input-error"><?php echo $CapacityError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label>Operational Status:</label></td>
                        <td>
                            <label class="choice-label"><input type="radio" name="status" id="activeStatus" value="Active" <?php if ($Status == "Active") echo "checked"; ?>> Active</label>
                            <label class="choice-label"><input type="radio" name="status" id="inactiveStatus" value="Inactive" <?php if ($Status == "Inactive") echo "checked"; ?>> Inactive</label>
                            <label class="choice-label"><input type="radio" name="status" id="maintStatus" value="Maintenance" <?php if ($Status == "Maintenance") echo "checked"; ?>> Maintenance</label>
                            <p id="StatusError" class="input-error"><?php echo $StatusError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="fitnessCert">BRTA Fitness:</label></td>
                        <td>
                            <label class="choice-label">
                                <input type="checkbox" name="fitnessCert" id="fitnessCert" <?php if ($Fitness) echo "checked"; ?>>
                                Verified BRTA fitness certificate up to date
                            </label>
                            <p id="FitnessError" class="input-error"><?php echo $FitnessError; ?></p>
                        </td>
                    </tr>
                </table>

                <p id="ResultText"><?php echo $Message; ?></p>

                <div class="form-buttons">
                    <input type="submit" id="submit" value="<?php echo $EditId > 0 ? "Update Bus" : "Register Bus"; ?>">
                    <input type="reset" id="reset" value="Clear Form">
                </div>
            </fieldset>
        </form>

        <fieldset>
            <legend>Registered Fleet Vehicles</legend>
            <table class="data-table" id="busTable">
                <tr>
                    <th>Bus ID</th>
                    <th>Plate Number</th>
                    <th>Type</th>
                    <th>Capacity</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                <?php if (empty($buses)) { ?>
                <tr id="emptyRow">
                    <td colspan="6">No vehicles registered yet in the active fleet.</td>
                </tr>
                <?php } else { foreach ($buses as $bus) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($bus["bus_id"]); ?></td>
                    <td><?php echo htmlspecialchars($bus["bus_number"]); ?></td>
                    <td><?php echo htmlspecialchars($bus["bus_type"]); ?></td>
                    <td><?php echo htmlspecialchars($bus["capacity"]); ?> Seats</td>
                    <td><?php echo htmlspecialchars($bus["status"]); ?></td>
                    <td><a href="BusManagement.php?edit=<?php echo $bus["id"]; ?>">Edit</a> | <a href="BusManagement.php?delete=<?php echo $bus["id"]; ?>" onclick="return confirm('Delete this bus?');">Delete</a></td>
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
