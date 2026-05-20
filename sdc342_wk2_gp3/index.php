<?php
require_once("display_name.php");
require_once("greetings.php");

// Create an instance of the DisplayName class for yourself and three friends
$myName = new DisplayName("Will", "Hughes");
$friendOne = new DisplayName("Ben", "Tainter");
$friendTwo = new DisplayName("Steve", "Hainzer");
$friendThree = new DisplayName("Eric", "Lantz");
?>

<html>
<head>
    <title>Week2 GP3 - Will Hughes</title>
</head>
<body>
    <h2>
        <?php echo Greetings::myName() . $myName->getFullName(); ?>
    </h2>
    <ul>
        <li>
            <?php echo Greetings::friend("first") . $friendOne->getFullName(); ?>
        </li>
        <li>
            <?php echo Greetings::friend("second") . $friendTwo->getFullName(); ?>
        </li>
        <li>
            <?php echo Greetings::friend("third") . $friendThree->getFullName(); ?> 
        </li>
    </ul>
</body>
</html>