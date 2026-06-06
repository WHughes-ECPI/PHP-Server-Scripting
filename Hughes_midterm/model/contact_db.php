<?php
namespace Models;

require_once(__DIR__ . '/database.php');

//class for performing contacts table queries
//provides functions for getting all contacts
//getting a single contact by contact number,
//adding a contact, updating a contact, and deleting a contact
class ContactDB
{
    //get all contacts in the DB
    //returns false if the database connection fails
    public static function getContacts()
    {
        //get the DB connection
        $db = new Database();
        $dbConn = $db->getDbConn();

        if($dbConn) {
            //create the query and execute it
            $query = "SELECT * FROM contacts 
                      ORDER BY ContactNo";

            return $dbConn->query($query);
        }
        else {
                return false;
        }
    }

    //get a single contact by its contact number
    public static function getContactByNo($contactNo)
    {
        //get the DB connection
        $db = new Database();
        $dbConn = $db->getDbConn();

        if($dbConn) {
            //make sure the contact number is an integer
            $contactNo = intval($contactNo);

            //create the query and execute it
            $query = "SELECT * FROM contacts 
                      WHERE ContactNo = $contactNo";

            $result = $dbConn->query($query);

            if($result) {
                return $result->fetch_assoc();
            }
            else {
                return false;
            }
        }
        else {
                return false;
        }
    }


    //function to delete a contact by its contact number
    public static function deleteContact($contactNo)
    {
        //get the DB connection
        $db = new Database();
        $dbConn = $db->getDbConn();

        if($dbConn) {
            //make sure the contact number is an integer
            $contactNo = intval($contactNo);

            //create the query and execute it
            $query = "DELETE FROM contacts 
                      WHERE ContactNo = $contactNo";

            //return true if the query executes successfully, false otherwise
            return $dbConn->query($query) === TRUE;
        }
        else {
            return false;
        }
    }

    //function to add a contact to the DB
    public static function addContact($firstName, $lastName, $addressLine1, $addressLine2, 
                                        $city, $state, $zip, $birthdate, $email, $phone, $notes)
    {
        //get the DB connection
        $db = new Database();
        $dbConn = $db->getDbConn();

        if($dbConn) {
            //alter user entered strings before inserting
            $firstName = $dbConn->real_escape_string($firstName);
            $lastName = $dbConn->real_escape_string($lastName);
            $addressLine1 = $dbConn->real_escape_string($addressLine1);
            $addressLine2 = $dbConn->real_escape_string($addressLine2);
            $city = $dbConn->real_escape_string($city);
            $state = $dbConn->real_escape_string($state);
            $zip = $dbConn->real_escape_string($zip);
            $birthdate = $dbConn->real_escape_string($birthdate);
            $email = $dbConn->real_escape_string($email);
            $phone = $dbConn->real_escape_string($phone);
            $notes = $dbConn->real_escape_string($notes);

            //create the query and execute it
            $query = "INSERT INTO contacts (ContactFirstName, ContactLastName, ContactAddressLine1, ContactAddressLine2, 
                                            ContactCity, ContactState, ContactZip, ContactBirthdate, 
                                            ContactEMail, ContactPhone, ContactNotes) 
                      VALUES ('$firstName', '$lastName', '$addressLine1', '$addressLine2', 
                              '$city', '$state', '$zip', '$birthdate', '$email', '$phone', '$notes')";

            if ($dbConn->query($query) === TRUE) {
                return true;
            }
            else {
            echo "<h3>Insert Error: " . $dbConn->error . "</h3>";
            return false;
            }
        }
        else
            {
                echo "<h3>Database Connection Error: " . $db->getDbError() . "</h3>";
                return false;
            }

    }

    //function to update a contact in the DB
    public static function updateContact($contactNo, $firstName, $lastName, $addressLine1, $addressLine2, 
                                        $city, $state, $zip, $birthdate, $email, $phone, $notes)
    {
        //get the DB connection
        $db = new Database();
        $dbConn = $db->getDbConn();

        if($dbConn) {
            //make sure the contact number is an integer
            $contactNo = intval($contactNo);

            //alter user entered strings before inserting
            $firstName = $dbConn->real_escape_string($firstName);
            $lastName = $dbConn->real_escape_string($lastName);
            $addressLine1 = $dbConn->real_escape_string($addressLine1);
            $addressLine2 = $dbConn->real_escape_string($addressLine2);
            $city = $dbConn->real_escape_string($city);
            $state = $dbConn->real_escape_string($state);
            $zip = $dbConn->real_escape_string($zip);
            $birthdate = $dbConn->real_escape_string($birthdate);
            $email = $dbConn->real_escape_string($email);
            $phone = $dbConn->real_escape_string($phone);
            $notes = $dbConn->real_escape_string($notes);

            //create the query and execute it
            $query = "UPDATE contacts 
                      SET ContactFirstName='$firstName', ContactLastName='$lastName', ContactAddressLine1='$addressLine1', 
                          ContactAddressLine2='$addressLine2', ContactCity='$city', ContactState='$state', ContactZip='$zip', 
                          ContactBirthdate='$birthdate', ContactEMail='$email', ContactPhone='$phone', ContactNotes='$notes' 
                      WHERE ContactNo=$contactNo";

            return $dbConn->query($query) === TRUE;
        }
        else {
            return false;
        }
    }
}
?>