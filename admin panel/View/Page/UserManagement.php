<?php
require_once __DIR__ . "/../../Controller/UserController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/Style.css">
    <script src="../JS/admin.js" defer></script>
    <title>User &amp; Staff Management - Admin</title>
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
            <a href="BookingManagement.php">Bookings</a>
            <a href="UserManagement.php" class="active">Users</a>
        </div>

        <form id="userForm" method="post" action="">
            <input type="hidden" name="editId" value="<?php echo $EditId; ?>">
            <fieldset>
                <legend>Register System User / Staff Account</legend>
                <table class="form-layout">
                    <tr>
                        <td class="label-col"><label for="userId">Employee / User ID:</label></td>
                        <td>
                            <input type="text" name="userId" id="userId" class="form-control" placeholder="e.g. USR-101 or USR-1001" value="<?php echo htmlspecialchars((string)$UserCode); ?>">
                            <p id="UserIdError" class="input-error"><?php echo $UserCodeError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="name">Full Name:</label></td>
                        <td>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Enter Full Name" value="<?php echo htmlspecialchars((string)$Name); ?>">
                            <p id="NameError" class="input-error"><?php echo $NameError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="email">Corporate / Personal Email:</label></td>
                        <td>
                            <input type="email" name="email" id="email" class="form-control" placeholder="e.g. employee@busms.com" value="<?php echo htmlspecialchars((string)$Email); ?>">
                            <p id="EmailError" class="input-error"><?php echo $EmailError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="role">Assigned System Role:</label></td>
                        <td>
                            <select name="role" id="role" class="form-control">
                                <option value="">Select Role</option>
                                <option value="Admin" <?php if ($Role == "Admin") echo "selected"; ?>>Admin</option>
                                <option value="Customer" <?php if ($Role == "Customer") echo "selected"; ?>>Customer</option>
                                <option value="Ticket Checker" <?php if ($Role == "Ticket Checker") echo "selected"; ?>>Ticket Checker</option>
                                <option value="Supervisor" <?php if ($Role == "Supervisor") echo "selected"; ?>>Supervisor</option>
                            </select>
                            <p id="RoleError" class="input-error"><?php echo $RoleError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label>Access Status:</label></td>
                        <td>
                            <label class="choice-label"><input type="radio" name="accountStatus" id="statusActive" value="Active" <?php if ($AccountStatus == "Active") echo "checked"; ?>> Active</label>
                            <label class="choice-label"><input type="radio" name="accountStatus" id="statusInactive" value="Inactive" <?php if ($AccountStatus == "Inactive") echo "checked"; ?>> Inactive</label>
                            <p id="AccountStatusError" class="input-error"><?php echo $AccountStatusError; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col"><label for="terms">Authorization:</label></td>
                        <td>
                            <label class="choice-label">
                                <input type="checkbox" name="terms" id="terms" <?php if ($Terms) echo "checked"; ?>>
                                Account vetted and authorized by System Administrator
                            </label>
                            <p id="TermsError" class="input-error"><?php echo $TermsError; ?></p>
                        </td>
                    </tr>
                </table>

                <p id="ResultText"><?php echo $Message; ?></p>

                <div class="form-buttons">
                    <input type="submit" id="submit" value="<?php echo $EditId > 0 ? "Update Account" : "Register Account"; ?>">
                    <input type="reset" id="reset" value="Clear Form">
                </div>
            </fieldset>
        </form>

        <fieldset>
            <legend>Authorized System Users</legend>
            <table class="data-table" id="userTable">
                <tr>
                    <th>User ID</th>
                    <th>Full Name</th>
                    <th>Email Address</th>
                    <th>Assigned Role</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                <?php if (empty($staffList)) { ?>
                <tr id="emptyUserRow">
                    <td colspan="6">No users registered yet.</td>
                </tr>
                <?php } else { foreach ($staffList as $staffRow) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($staffRow["user_code"]); ?></td>
                    <td><?php echo htmlspecialchars($staffRow["name"]); ?></td>
                    <td><?php echo htmlspecialchars($staffRow["email"]); ?></td>
                    <td><?php echo htmlspecialchars($staffRow["role"]); ?></td>
                    <td><?php echo htmlspecialchars($staffRow["status"]); ?></td>
                    <td><a href="UserManagement.php?edit=<?php echo $staffRow["id"]; ?>">Edit</a> | <a href="UserManagement.php?delete=<?php echo $staffRow["id"]; ?>" onclick="return confirm('Delete this user?');">Delete</a></td>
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
