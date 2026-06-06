<?php
namespace Controllers;

//contact class to represent a single entry in the contacts table
class Contact
{
    private $contactNo;
    private $firstName;
    private $lastName;
    private $addressLine1;
    private $addressLine2;
    private $city;
    private $state;
    private $zip;
    private $birthdate;
    private $email;
    private $phone;
    private $notes;

    function __construct($firstName, $lastName, $addressLine1, $addressLine2, 
                            $city, $state, $zip, $birthdate, $email, $phone, $notes)
    {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->addressLine1 = $addressLine1;
        $this->addressLine2 = $addressLine2;
        $this->city = $city;
        $this->state = $state;
        $this->zip = $zip;
        $this->birthdate = $birthdate;
        $this->email = $email;
        $this->phone = $phone;
        $this->notes = $notes;
    }

    //get and set methods for the contact properties
    function getContactNo()
    {
        return $this->contactNo;
    }

    function setContactNo($value)
    {
        $this->contactNo = $value;
    }

    function getFirstName()
    {
        return $this->firstName;
    }

    function setFirstName($value)
    {
        $this->firstName = $value;
    }

    function getLastName()
    {
        return $this->lastName;
    }

    function setLastName($value)
    {
        $this->lastName = $value;
    }

    function getAddressLine1()
    {
        return $this->addressLine1;
    }

    function setAddressLine1($value)
    {
        $this->addressLine1 = $value;
    }

    function getAddressLine2()
    {
        return $this->addressLine2;
    }

    function setAddressLine2($value)
    {
        $this->addressLine2 = $value;
    }

    function getCity()
    {
        return $this->city;
    }

    function setCity($value)
    {
        $this->city = $value;
    }

    function getState()
    {
        return $this->state;
    }

    function setState($value)
    {
        $this->state = $value;
    }

    function getZip()
    {
        return $this->zip;
    }

    function setZip($value)
    {
        $this->zip = $value;
    }

    function getBirthdate()
    {
        return $this->birthdate;
    }

    function setBirthdate($value)
    {
        $this->birthdate = $value;
    }

    function getEmail()
    {
        return $this->email;
    }

    function setEmail($value)
    {
        $this->email = $value;
    }

    function getPhone()
    {
        return $this->phone;
    }

    function setPhone($value)
    {
        $this->phone = $value;
    }

    function getNotes()
    {
        return $this->notes;
    }

    function setNotes($value)
    {
        $this->notes = $value;
    }

    //format the contact name as Last, First
    function getFormattedName()
    {
        return $this->lastName . ", " . $this->firstName;
    }
}
?>