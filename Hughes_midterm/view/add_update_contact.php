<?php
require_once(__DIR__ . '/../controller/contact_controller.php');
require_once(__DIR__ . '/../controller/contact.php');


use Controllers\ContactController;
use Controllers\Contact;

//default contact for add - empty fields and contact number of -1
$contact = new Contact("", "", "", "", "", "", "", "", "", "", "");
$contact->setContactNo(-1);
$pageTitle = "Add a New Contact";

//array to hold validation error messages
$errors = array(
    "firstName" => "",
    "lastName" => "",
    "addressLine1" => "",
    "city" => "",
    "state" => "",
    "zip" => "",
    "birthdate" => "",
    "email" => "",
    "phone" => "",
    "notes" => ""
);

//Retrieve the contact number from the query string and
//use it to create a contact object for that ContactNo
if (isset($_GET['cNo'])) {
    $contactNo = $_GET['cNo'];
    $contact = ContactController::getContactByNo($contactNo);

    if ($contact) {
        $pageTitle = "Update an Existing Contact: " . $contact->getFormattedName();
    }
    else {
        //if the contact number is invalid, redirect back to the display contacts page
        header("Location: ./display_contacts.php");
        exit();
    }
}

//function to check if the form data is valid
function validateContact($contact)
{
    $errors = array(
        "firstName" => "",
        "lastName" => "",
        "addressLine1" => "",
        "city" => "",
        "state" => "",
        "zip" => "",
        "birthdate" => "",
        "email" => "",
        "phone" => "",
        "notes" => ""
    );

    //validate first name
    if (strlen($contact->getFirstName()) < 2)
        {
            $errors['firstName'] = "First name is required and must be at least 2 characters long.";
        }

    //validate last name
    if (strlen($contact->getLastName()) < 2)
        {
            $errors['lastName'] = "Last name is required and must be at least 2 characters long.";
        }

    //validate address line 1
    if (strlen($contact->getAddressLine1()) < 1)
        {
            $errors['addressLine1'] = "Address Line 1 is required and must be at least 1 characters long.";
        }

    //validate city
    if (strlen($contact->getCity()) < 2)
        {
            $errors['city'] = "City is required and must be at least 2 characters long.";
        }

    //validate state as 2 uppercase letters
    if (!preg_match("/^[A-Z]{2}$/", $contact->getState()))
        {
            $errors['state'] = "State is required and must be 2 uppercase letters.";
        }

    //validate zip as 5 digits
    if (!preg_match("/^[0-9]{5}$/", $contact->getZip()))
        {
            $errors['zip'] = "Zip code is required and must be 5 digits.";
        }

    //validate birthdate as a valid date in the past
    if (!strtotime($contact->getBirthdate()) || strtotime($contact->getBirthdate()) >= time())
        {
            $errors['birthdate'] = "Birthdate is required and must be a valid date in the past.";
        }

    //validate email format
    if (!filter_var($contact->getEmail(), FILTER_VALIDATE_EMAIL))
        {
            $errors['email'] = "A valid email address is required.";
        }

    //validate phone as (XXX)XXX-XXXX
    if (!preg_match("/^\([0-9]{3}\)[0-9]{3}-[0-9]{4}$/", $contact->getPhone()))
        {
            $errors['phone'] = "Phone is required and must be in the format (XXX)XXX-XXXX.";
        }

    //validate notes as less than 50 characters
    if (strlen($contact->getNotes()) > 50)
        {
            $errors['notes'] = "Notes must be less than 50 characters.";
        }

    return $errors;
}

//function to check if there are any validation errors
function hasErrors($errors)
{
    foreach ($errors as $error) {
        if (!empty($error)) {
            return true;
        }
    }
    return false;
}

if(isset($_POST['save']))
    {
        //save button - create the contact object from the form data
        $contact = new Contact(
            $_POST['firstName'],
            $_POST['lastName'],
            $_POST['addressLine1'],
            $_POST['addressLine2'],
            $_POST['city'],
            $_POST['state'],
            $_POST['zip'],
            $_POST['birthdate'],
            $_POST['email'],
            $_POST['phone'],
            $_POST['notes']
        );

        //set the contact number from the hidden form field
        $contact->setContactNo($_POST['contactNo']);

        //validate the contact data
        $errors = validateContact($contact);

        if(!hasErrors($errors)) {
            //if there are no validation errors, save the contact and redirect back to the display contacts page
            if ($contact->getContactNo() == -1) {
                //contactNo of -1 indicates this is a new contact, so call the addContact function
                $saved = ContactController::addContact($contact);
            }
            else {
                //otherwise, this is an existing contact being updated, so call the updateContact function
                $saved = ContactController::updateContact($contact);
            }

            if($saved) 
            {
                //redirect back to the display contacts page after saving
                header("Location: ./display_contacts.php");
                exit();
            }
            else {
                //stay on the form and display an error message if the save failed
                if($contact->getContactNo() == '-1') {
                    $pageTitle = "Add a New Contact";
                }
                else {
                    $pageTitle = "Update an Existing Contact: " . $contact->getFormattedName();
                }

                echo "<h3>There was an error saving the contact. Please try again.</h3>";
            }
                          
        }
        else 
            {
                //keep the form open and retain the entered data and error messages
                if($contact->getContactNo() == '-1') {
                    $pageTitle = "Add a New Contact";
                }
                else {
                    $pageTitle = "Update an Existing Contact: " . $contact->getFormattedName();
                }
            }
    }

if (isset($_POST['cancel']))
    {
        //cancel button pressed - redirect back to the display contacts page
        header("Location: ./display_contacts.php");
        exit();
    }

?>

<html>
    <head>
        <title>Will Hughes Midterm Practical</title>
        <link rel="stylesheet" type="text/css" href="../style.css">
    </head>
    <body>
        <h1>Will Hughes Midterm Practical</h1>
        <h2><?php echo $pageTitle; ?></h2>

        <form method="POST">
            <h3>First Name:
                <input type="text" name="firstName" value="<?php echo $contact->getFirstName(); ?>">
                <span class="error"><?php echo $errors['firstName']; ?></span>
            </h3>
            <h3>Last Name:
                <input type="text" name="lastName" value="<?php echo $contact->getLastName(); ?>">
                <span class="error"><?php echo $errors['lastName']; ?></span>
            </h3>
            <h3>Street Address:
                <input type="text" name="addressLine1" value="<?php echo $contact->getAddressLine1(); ?>">
                <span class="error"><?php echo $errors['addressLine1']; ?></span>
            </h3>
            <h3>Apt/Office/Suite:
                <input type="text" name="addressLine2" value="<?php echo $contact->getAddressLine2(); ?>">
            </h3>
            <h3>City:
                <input type="text" name="city" value="<?php echo $contact->getCity(); ?>">
                <span class="error"><?php echo $errors['city']; ?></span>
            </h3>
            <h3>State:
                <input type="text" name="state" value="<?php echo $contact->getState(); ?>">
                <span class="error"><?php echo $errors['state']; ?></span>
            </h3>
            <h3>Zip Code:
                <input type="text" name="zip" value="<?php echo $contact->getZip(); ?>">
                <span class="error"><?php echo $errors['zip']; ?></span>
            </h3>
            <h3>Date of Birth:
                <input type="date" name="birthdate" value="<?php echo $contact->getBirthdate(); ?>">
                <span class="error"><?php echo $errors['birthdate']; ?></span>
            </h3>
            <h3>E-Mail:
                <input type="text" name="email" value="<?php echo $contact->getEmail(); ?>">
                <span class="error"><?php echo $errors['email']; ?></span>
            </h3>
            <h3>Phone:
                <input type="text" name="phone" value="<?php echo $contact->getPhone(); ?>">
                <span class="error"><?php echo $errors['phone']; ?></span>
            </h3>
            <h3>Notes:
                <input type="text" name="notes" value="<?php echo $contact->getNotes(); ?>">
                <span class="error"><?php echo $errors['notes']; ?></span>
            </h3>

            <input type="hidden" name="contactNo" value="<?php echo $contact->getContactNo(); ?>">
            <input type="submit" name="save" value="Save">
            <input type="submit" name="cancel" value="Cancel">
        </form>
    </body>
</html>