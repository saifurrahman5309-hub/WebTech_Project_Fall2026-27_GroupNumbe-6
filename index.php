<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Management System</title>
    <style>
        * { box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            font-size: 15px;
            background-color: #f4f6f9;
            color: #222222;
            margin: 0;
            padding: 0;
        }

        /* Header */
        .brand-hero {
            background-color: #2c3e50;
            color: white;
            text-align: center;
            padding: 20px;
            border-bottom: 4px solid #e67e22;
        }

        #logo {
            width: 85px;
            height: 85px;
            border-radius: 50%;
            display: block;
            margin: 0 auto 10px;
            border: 2px solid white;
            object-fit: cover;
            background-color: white;
        }

        h1 {
            font-size: 24px;
            color: #ecf0f1;
            margin: 0;
        }

        .brand-hero p {
            font-size: 14px;
            color: #ecf0f1;
            margin: 5px 0 0;
        }

        /* Main */
        .main-content {
            max-width: 800px;
            width: 100%;
            margin: 20px auto;
            padding: 0 15px;
        }

        .portal-section-title {
            text-align: center;
            font-size: 18px;
            margin-bottom: 20px;
        }

        .portal-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 16px;
        }

        /* Default Card (Admin / Checker / Supervisor) */
        .portal-card {
            width: 375px;
            background-color: #ffffff;
            border: 1px solid #cccccc;
            border-top: 4px solid #34495e;
            border-radius: 6px;
            padding: 16px;
            text-align: center;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .portal-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.08);
        }

        .portal-tag {
            font-size: 11px;
            font-weight: bold;
            color: #666666;
            text-transform: uppercase;
            display: block;
            margin-bottom: 6px;
        }

        .portal-card h3 {
            margin: 0 0 6px 0;
            font-size: 18px;
        }

        .portal-card p {
            font-size: 13px;
            color: #555555;
            margin: 0 0 14px 0;
            min-height: 36px;
        }

        .btn-portal {
            display: inline-block;
            width: 100%;
            padding: 10px;
            background-color: #34495e;
            color: #ffffff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
            transition: background-color 0.2s;
        }

        .btn-portal:hover {
            background-color: #2c3e50;
        }

        /* ===== CUSTOMER PORTAL HIGHLIGHT (ORANGE) ===== */
        .portal-card.customer-portal {
            border: 1px solid #f5cba7;
            border-top: 4px solid #e67e22;
            background-color: #fff8f0;
            box-shadow: 0 4px 14px rgba(230, 126, 34, 0.18);
        }

        .portal-card.customer-portal .portal-tag {
            color: #d35400;
        }

        .portal-card.customer-portal h3 {
            color: #d35400;
        }

        .portal-card.customer-portal .btn-portal {
            background-color: #e67e22;
        }

        .portal-card.customer-portal .btn-portal:hover {
            background-color: #d35400;
        }

        /* Footer */
        .site-footer {
            text-align: center;
            color: #777777;
            font-size: 13px;
            padding: 15px 0;
            margin-top: 30px;
        }

        .site-footer h5 {
            margin: 0;
            font-weight: normal;
        }
    </style>
</head>
<body>
    <div class="brand-hero">
        <img src="Customer portal/Images/logo.jpg" id="logo" alt="Bus Management Logo">
        <h1>Bus Management System</h1>
        <p>Inter-City Rapid Transit &amp; Operations Network</p>
    </div>

    <div class="main-content">
        <h2 class="portal-section-title">Select User Portal to Access</h2>

        <div class="portal-grid">
            <!-- Admin Panel -->
            <div class="portal-card">
                <span class="portal-tag">System Control</span>
                <h3>Admin Panel</h3>
                <p>Manage fleet buses, routes, schedules, passenger tickets and system user accounts.</p>
                <a href="admin panel/View/Page/Login.php" class="btn-portal">Access Admin Panel &rarr;</a>
            </div>

            <!-- Customer Portal (HIGHLIGHTED ORANGE) -->
            <div class="portal-card customer-portal">
                <span class="portal-tag">Passenger Services &bull; My Module</span>
                <h3>Customer Portal</h3>
                <p>Search available inter-district routes, check live seat layouts and purchase tickets online.</p>
                <a href="Customer portal/View/Pages/CustomerLogin.php" class="btn-portal">Access Customer Portal &rarr;</a>
            </div>

            <!-- Ticket Checker -->
            <div class="portal-card">
                <span class="portal-tag">Terminal Operations</span>
                <h3>Ticket Checker</h3>
                <p>Scan passenger boarding passes, verify seat assignments and validate departures.</p>
                <a href="ticket Checker/views/pages/Login.php" class="btn-portal">Ticket Checker Portal</a>
            </div>

            <!-- Supervisor Portal -->
            <div class="portal-card">
                <span class="portal-tag">Fleet Oversight</span>
                <h3>Supervisor Portal</h3>
                <p>Monitor real-time bus dispatches, driver assignments and generate operational audit reports.</p>
                <a href="supervisor/views/pages/login.php" class="btn-portal">Enter Supervisor Portal</a>
            </div>
        </div>
    </div>

    <div class="site-footer">
        <h5>Bus Management System &bull; Final Course Project</h5>
    </div>
</body>
</html>