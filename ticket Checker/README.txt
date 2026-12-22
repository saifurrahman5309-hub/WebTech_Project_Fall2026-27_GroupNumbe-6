Ticket Agent Module - Bus Management System (MVC Architecture)
================================================================

Folder Structure:
- index.html                      -> Entry point (redirects to Login.php)
- database.sql                    -> MySQL database schema + sample data
- model/
    - db.php                      -> MySQLi database connection
    - agentModel.php              -> Database helper functions (prepared statements)
    - sampleData.js               -> Initial sample data reference
- controller/
    - loginController.php         -> Handles agent login, session & remember_user cookie
    - registrationController.php  -> Handles agent validation & database registration
    - logout.php                  -> Destroys session & clears cookie
    - storage.js                  -> Client-side helper storage
- views/
    - css/style.css               -> Unified stylesheet
    - js/
        - agent.js                -> Dashboard interactions
        - booking.js              -> Ticket booking logic
        - schedule.js             -> Bus schedule filtering & display
        - verification.js         -> Ticket verification logic
    - pages/
        - Login.php               -> Agent login portal
        - Registration.php        -> Agent registration portal
        - agent.php               -> Protected Agent Dashboard (requires login)
        - booking.php             -> Protected Ticket Booking page
        - schedule.php            -> Protected Bus Schedule page
        - verification.php        -> Protected Ticket Verification page

Setup Instructions (XAMPP):
1. Copy the 'Ticket_Agent_Module' folder into C:\xampp\htdocs\
2. Start Apache and MySQL in XAMPP Control Panel.
3. Open http://localhost/phpmyadmin
4. Import 'database.sql' to create the 'bus_management' database and tables.
5. Open http://localhost/Ticket_Agent_Module/ in your browser.
6. Register a new agent account or log in with the default account:
   - Username: agent1
   - Password: password123
