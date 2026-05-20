<?php
require_once 'person.php';

// Create 5 Person objects
$personOne = new Person("John", "Doe", "123 Main St", "Apt 4B", "New York", "NY", "10001");
$personTwo = new Person("Jane", "Smith", "456 Elm St", "", "Los Angeles", "CA", "90001");
$personThree = new Person("Michael", "Johnson", "789 Oak St", "Suite 200", "Chicago", "IL", "60601");
$personFour = new Person("Emily", "Davis", "321 Pine St", "", "Houston", "TX", "77001");
$personFive = new Person("David", "Wilson", "654 Maple St", "Apt 12B", "Phoenix", "AZ", "85001");

// Store objects in an array
$people = array($personOne, $personTwo, $personThree, $personFour, $personFive);
?>

<html>
    <head>
        <title>Will Hughes Wk 2 Performance Assessment</title>
    </head>

    <body>
        <h1>
            <?php echo Person::getHeaderLabel(); ?>
        </h1>
        
        <table border="1">
            <tr>
                <th><?php echo Person::getFullNameLabel(); ?></th>
                <th><?php echo Person::getAddressLabel(); ?></th>
                <th><?php echo Person::getCityStateZipLabel(); ?></th>
            </tr>

            <?php foreach ($people as $person) { ?>
                <tr>
                    <td><?php echo $person->getFullName(); ?></td>
                    <td><?php echo $person->getAddress(); ?></td>
                    <td><?php echo $person->getAddressLocation(); ?></td>
                </tr>
            <?php } ?>
        </table>
    </body>
</html>