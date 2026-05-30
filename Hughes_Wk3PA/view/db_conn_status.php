<?php
require_once(__DIR__ . "/../model/database.php");

//set error reporting to errors only
error_reporting(E_ERROR);

//create an instance of the Database class
$db = new Database();
?>

<html>
    <head>
        <title>Will Hughes Wk 3 PA Performance Assessment</title>
    </head>
    <body>
        <h1>Will Hughes Wk 3 Performance Assessment</h1>
        <h1>Database Connection Status</h1>
        <ul>
            <li><?php echo "Database Name: " . $db->getDbName(); ?></li>
            <li><?php echo "Database User: " . $db->getDbUser(); ?></li>
            <li><?php echo "Database User Password: " . $db->getDbUserPw(); ?></li>
        </ul>
        <?php if (strlen($db->getDbError()) > 0) : ?>
            <h2><?php echo "Database Connection Error: " . $db->getDbError(); ?></h2>
        <?php else : ?>
            <h2>Connection Successful!</h2>
        <?php endif;  ?>
        <h3><a href="../index.php">Home</a></h3>
    </body>
</html>