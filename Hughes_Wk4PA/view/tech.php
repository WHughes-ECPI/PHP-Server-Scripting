<?php
session_start();

require_once(__DIR__ . "/../util/security.php");

Security::checkHTTPS();
Security::checkAuthority(3);

if(isset($_POST['logout'])) {
    Security::logout();
}
?>

<html>
    <head>
        <title>Will Hughes Wk 4 Performance Assessment</title>
    </head>
    <body>
        <h1>Will Hughes Wk 4 Performance Assessment</h1>
        <h2>Manage Incidents</h2>

        <ul>
            <li><a href="tech_view_incidents.php">View Open Incidents</a></li>
        </ul>

        <form method="POST">
            <input type="submit" value="Logout" name="logout">
        </form>
    </body>
</html>