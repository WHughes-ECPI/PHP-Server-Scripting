<?php
require_once(__DIR__ . '/../controller/contact_controller.php');
require_once(__DIR__ . '/../controller/contact.php');

use Controllers\ContactController;
use Controllers\Contact;

if (isset($_POST['update']))
    {
        //update button pressed for a contact
        if (isset($_POST['contactNoUpd']))
        {
            header("Location: ./add_update_contact.php?cNo=" . $_POST['contactNoUpd']);
            exit();
        }

        unset($_POST['update']);
        unset($_POST['contactNoUpd']);
    }

if (isset($_POST['delete']))
{
    //delete button pressed for a contact
    if (isset($_POST['contactNoDel']))
    {
        ContactController::deleteContact($_POST['contactNoDel']);
        header("Location: ./display_contacts.php");
        exit();
    }

    unset($_POST['delete']);
    unset($_POST['contactNoDel']);
}

?>


<html>
    <head>
        <title>Will Hughes Midterm Practical</title>
        <link rel="stylesheet" type="text/css" href="../style.css">
    </head>
    <body>
        <h1>Will Hughes Midterm Practical</h1>
        <h1>My Contacts</h1>

        <h2><a href="./add_update_contact.php">Add Contact</a></h2>

        <table>
            <tr>
                <th>User ID</th>
                <th>Name</th>
                <th>Street Address</th>
                <th>Apt/Office/Suite</th>
                <th>City</th>
                <th>State</th>
                <th>Zip Code</th>
                <th>DOB</th>
                <th>E-mail Address</th>
                <th>Phone Number</th>
                <th>Additional Notes</th>
                <th>&nbsp;</th>
                <th>&nbsp;</th>
            </tr>

            <?php $contacts = ContactController::getAllContacts(); ?>

            <?php if ($contacts) : ?>
                <?php foreach ($contacts as $contact) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($contact->getContactNo()); ?></td>
                        <td><?php echo htmlspecialchars($contact->getFormattedName()); ?></td>
                        <td><?php echo htmlspecialchars($contact->getAddressLine1()); ?></td>
                        <td><?php echo htmlspecialchars($contact->getAddressLine2()); ?></td>
                        <td><?php echo htmlspecialchars($contact->getCity()); ?></td>
                        <td><?php echo htmlspecialchars($contact->getState()); ?></td>
                        <td><?php echo htmlspecialchars($contact->getZip()); ?></td>
                        <td><?php echo htmlspecialchars($contact->getBirthdate()); ?></td>
                        <td><?php echo htmlspecialchars($contact->getEmail()); ?></td>
                        <td><?php echo htmlspecialchars($contact->getPhone()); ?></td>
                        <td><?php echo htmlspecialchars($contact->getNotes()); ?></td>
                        <td>
                            <form method="post" action="">
                                <input type="hidden" name="contactNoUpd" value="<?php echo $contact->getContactNo(); ?>">
                                <input type="submit" name="update" value="Update">
                            </form>
                        </td>
                        <td>
                            <form method="post" action="">
                                <input type="hidden" name="contactNoDel" value="<?php echo $contact->getContactNo(); ?>">
                                <input type="submit" name="delete" value="Delete">
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>

        <h3><a href="../index.php">Home</a></h3>
    </body>
</html>