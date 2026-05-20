<?php
require_once 'display_name.php';

$dispName = new DisplayName();
$dispName->setName("Will", "Hughes");
?>

<html>
    <head>
        <title>Week 2 GP1 - Will Hughes</title>
    </head>

    <body>
        <h2>
            Hello! <?php echo $dispName->getName(); ?>! Welcome to Object Oriented PHP!
        </h2>
    </body>
</html>