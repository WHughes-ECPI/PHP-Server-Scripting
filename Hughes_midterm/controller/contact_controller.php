<?php
namespace Controllers;

require_once(__DIR__ . '/../model/contact_db.php');
require_once(__DIR__ . '/contact.php');

use Models\ContactDB;

class ContactController
{
    //helper function to take all information
    //from a contact info query result and converting
    //it into a Contact object
    private static function rowToContact($row)
    {
        $contact = new Contact(
            $row['ContactFirstName'],
            $row['ContactLastName'],
            $row['ContactAddressLine1'],
            $row['ContactAddressLine2'],
            $row['ContactCity'],
            $row['ContactState'],
            $row['ContactZip'],
            $row['ContactBirthdate'],
            $row['ContactEMail'],
            $row['ContactPhone'],
            $row['ContactNotes']
        );

        $contact->setContactNo($row['ContactNo']);
        return $contact;
    }

    //function to get all contacts from the DB
    public static function getAllContacts()
    {
        $queryRes = ContactDB::getContacts();

        if($queryRes) {
            //process the results into an array of Contact objects
            $contacts = array();
            foreach ($queryRes as $row) {
                $contacts[] = self::rowToContact($row);
        }

        //return the array of contact information
        return $contacts;
        }
            else {
                return false;
            }
        }

    //function to add get a specific contact by its contact number
    public static function getContactByNo($contactNo)
    {
        $queryRes = ContactDB::getContactByNo($contactNo);

        if($queryRes) {
            //process the result into a Contact object and return it
            return self::rowToContact($queryRes);
        } 
        else {
            return false;
        }
    }

    //function to delete a contact by its contact number
    public static function deleteContact($contactNo)
    {
        return ContactDB::deleteContact($contactNo);
    }

    //function to add a contact to the DB
    public static function addContact($contact) 
    {
        return ContactDB::addContact(
            $contact->getFirstName(),
            $contact->getLastName(),
            $contact->getAddressLine1(),
            $contact->getAddressLine2(),
            $contact->getCity(),
            $contact->getState(),
            $contact->getZip(),
            $contact->getBirthdate(),
            $contact->getEmail(),
            $contact->getPhone(),
            $contact->getNotes()
        );
    }

    //function to update a contact in the DB
    public static function updateContact($contact) 
    {
        return ContactDB::updateContact(
            $contact->getContactNo(),
            $contact->getFirstName(),
            $contact->getLastName(),
            $contact->getAddressLine1(),
            $contact->getAddressLine2(),
            $contact->getCity(),
            $contact->getState(),
            $contact->getZip(),
            $contact->getBirthdate(),
            $contact->getEmail(),
            $contact->getPhone(),
            $contact->getNotes()
        );
    }
}
?>