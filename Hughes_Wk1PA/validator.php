<?php
    namespace lastname_validator;


    /*
        Author: Will Hughes
        Assignment: Week 1 Performance Assessment - Form Validation
        Date: 05/13/2026
        Objective:This file contains validation functions for form fields. Each function checks a specific field and returns an error message if the validation fails. 
        If the validation passes, it returns an empty string. The functions cover required fields, name format, birthdate format, email format, integer validation, and nickname format. 
        Some functions use regular expressions, while others utilize PHP's built-in functions and exception handling for robust validation.
    */
        
    //Validate required fields
    //Parameter passed by value and returns a value
    function requiredValid($val) {
        if (strlen($val) == 0) 
            return "Required";
        else 
            return "";
    }
    

    //Validate name format as Lastname, Firstname
    //Uses REGEX and control logic
    function nameValid($val) {
        if (strlen($val) == 0)
            return "Required";

        if (!preg_match("/,/", $val))
            return "Name format is Last, First - comma required";

        $name_parts = explode(",", $val);

        $last_name = trim($name_parts[0]);
        $first_name = trim($name_parts[1]);

        $msg = "";

        if (strlen($last_name) < 2)
            $msg .= "Last Name Error. Must be at least 2 characters. ";
        if (strlen($first_name) < 2)
            $msg .= "First Name Error. Must be at least 1 character. ";

        return $msg;
    }

    //Validate birthdate format as MM/DD/YYYY
    //Uses REGEX and exceptions
    function birthdateValid($val) {
        if (strlen($val) == 0)
            return "Required";

        if (!preg_match("/^\d{2}\/\d{2}\/\d{4}$/", $val))
            return "Birthdate format is MM/DD/YYYY";

        $date_parts = explode("/", $val);

        $month = (int) $date_parts[0];
        $day = (int) $date_parts[1];
        $year = (int) $date_parts[2];

        try {
            if (!checkdate($month, $day, $year))
                throw new \Exception("Invalid date");
        } 
        catch (\Exception $e) {
            return "Invalid birthdate: " . $e->getMessage();
        }

        return "";
    }

    //Validate email format
    //Uses PHP built-in filter_var function
    function emailValid($val) {
        if (strlen($val) == 0)
            return "Required";

        if (!filter_var($val, FILTER_VALIDATE_EMAIL))
            return "Invalid email format";
        else
            return "";
    }

    //Validate favorite integer
    //Uses exception handling
    function integerValid($val) {
        if (strlen($val) == 0)
            return "Required";

        if (!filter_var($val, FILTER_VALIDATE_INT)) {
                throw new \Exception("Not an integer");
        }

        return "";
    }

    //Validate nickname format
    //Error message passed by reference
    function nicknameValid($val, &$error_msg) {
        $val = trim($val);

        if (strlen($val) > 0) {
            if (strlen($val) < 2) 
                $error_msg = "Must be at least 2 characters.";   
        }
        else {
            $error_msg = "";
        }
    }
    ?>    