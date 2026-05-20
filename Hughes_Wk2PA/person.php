<?php
class Person {
    // Properties
    private $first_name;
    private $last_name;
    private $address_line1;
    private $address_line2;
    private $city;
    private $state;
    private $zip_code;

    // Constructor
    function __construct($first_name, $last_name, $address_line1, $address_line2, $city, $state, $zip_code) {
        $this->first_name = $first_name;
        $this->last_name = $last_name;
        $this->address_line1 = $address_line1;
        $this->address_line2 = $address_line2;
        $this->city = $city;
        $this->state = $state;
        $this->zip_code = $zip_code;
    }

    // Get and set methods for first name
    function setFirstName($first_name) {
        $this->first_name = $first_name;
    }

    function getFirstName() {
        return $this->first_name;
    }

    // Set and get methods for last name
    function setLastName($last_name) {
        $this->last_name = $last_name;
    }

    function getLastName() {
        return $this->last_name;
    }

    // Set and get methods for address line 1
    function setAddressLine1($address_line1) {
        $this->address_line1 = $address_line1;
    }

    function getAddressLine1() {
        return $this->address_line1;
    }

    // Set and get methods for address line 2
    function setAddressLine2($address_line2) {
        $this->address_line2 = $address_line2;
    }

    function getAddressLine2() {
        return $this->address_line2;
    }

    // Set and get methods for city
    function setCity($city) {
        $this->city = $city;
    }

    function getCity() {
        return $this->city;
    }

    // Set and get methods for state
    function setState($state) {
        $this->state = $state;
    }

    function getState() {
        return $this->state;
    }

    // Set and get methods for zip code
    function setZipCode($zip_code) {
        $this->zip_code = $zip_code;
    }

    function getZipCode() {
        return $this->zip_code;
    }

    // Non static method to return the full name of the person
    function getFullName() {
        return $this->first_name . ' ' . $this->last_name;
    }

    // Non static method to return the full address of the person
    function getAddress() {
        // If address line 2 is empty, return only address line 1 with no comma, otherwise return both address lines separated by a comma
        if (empty($this->address_line2)) {
            return $this->address_line1;
        }
        return $this->address_line1 . ', ' . $this->address_line2;
    }

    function getAddressLocation() {
        return $this->city . ', ' . $this->state . " " . $this->zip_code;
    }

    //Static label methods
    public static function getHeaderLabel() {
        return "Name and Address Information:";
    }

    public static function getFullNameLabel() {
        return "Full Name: ";
    }

    public static function getAddressLabel() {
        return "Address: ";
    }

    public static function getCityStateZipLabel() {
        return "City, State, Zip Code: ";
    }
}
?>