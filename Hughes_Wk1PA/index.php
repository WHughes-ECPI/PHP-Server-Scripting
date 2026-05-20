<?php
require_once "validator.php";


/*
        Author: Will Hughes
        Assignment: Week 1 Performance Assessment - Form Validation
        Date: 05/13/2026
        Objective: This file serves as the main entry point for the form validation application. 
        It retrieves user input from a POST request, validates the input using functions defined in validator.php, and displays error messages or success messages based on the validation results. 
        The script handles five fields: name, birthdate, email, integer, and nickname. Each field is validated according to specific criteria, and any errors are displayed next to the corresponding input fields. 
        If all validations pass, a success message is shown to the user.
    */

//Declare and clear variables
$name = "";
$birthdate = "";
$email = "";
$integer = "";
$nickname = "";

//Declare and clear variables for error messages
$name_error = "";
$birthdate_error = "";
$email_error = "";
$integer_error = "";
$nickname_error = "";

//Retreive values from POST and store in local variables
if (isset($_POST["name"]))
    $name = $_POST["name"];

if (isset($_POST["birthdate"]))
    $birthdate = $_POST["birthdate"];

if (isset($_POST["email"]))
    $email = $_POST["email"];

if (isset($_POST["integer"]))
    $integer = $_POST["integer"];

if (isset($_POST["nickname"]))
    $nickname = $_POST["nickname"];


//Validate the values entered
$name_error = lastname_validator\nameValid($name);
$birthdate_error = lastname_validator\birthdateValid($birthdate);
$email_error = lastname_validator\emailValid($email);

try {
$integer_error = lastname_validator\integerValid($integer);
}
catch (\Exception $e) {
    $integer_error = "Invalid integer: " . $e->getMessage();
}

//Pass error message by reference
lastname_validator\nicknameValid($nickname, $nickname_error);

?>

<html>
    <head>
        <title>Will Hughes Wk1 Performance Assessment</title>
    </head>

<body>
    <h2>Enter data for Validation</h2>
    <form method="POST">
        <h3>Enter your name:
            <input type="text" name="name" value="<?php echo $name; ?>">
            <?php
                if (strlen($name_error) > 0)
                    echo "<span style='color: red;'>$name_error</span>";
            ?>
        </h3>

        <h3>Enter your birthdate:
            <input type="text" name="birthdate" value="<?php echo $birthdate; ?>">
            <?php
                if (strlen($birthdate_error) > 0)
                    echo "<span style='color: red;'>$birthdate_error</span>";
            ?>
        </h3>

        <h3>Enter your email:
            <input type="text" name="email" value="<?php echo $email; ?>">
            <?php
                if (strlen($email_error) > 0)
                    echo "<span style='color: red;'>$email_error</span>";
            ?>
        </h3>

        <h3>Enter your favorite integer:
            <input type="text" name="integer" value="<?php echo $integer; ?>">
            <?php
                if (strlen($integer_error) > 0)
                    echo "<span style='color: red;'>$integer_error</span>";
            ?>
        </h3>

        <h3>Enter your nickname:
            <input type="text" name="nickname" value="<?php echo $nickname; ?>">
            <?php
                if (strlen($nickname_error) > 0)
                    echo "<span style='color: red;'>$nickname_error</span>";
            ?>
        </h3>

        <input type="submit" value="Validate Values">
    </form>

    <h3>
        <?php
            if (strlen($name_error) > 0 || strlen($birthdate_error) > 0 
                || strlen($email_error) > 0 || strlen($integer_error) > 0 
                || strlen($nickname_error) > 0) {
                    echo "Errors found, please check your entries.</span>";
            }
            else if (isset($_POST["name"])) {
                echo "All fields valid!</span>";
            }
        ?>
    </h3>
</body>
</html>