<?php
require_once (__DIR__ . '/database.php');

//class for doing queries on the people table; provides
//functions for getting all people, getting people by
//their role, getting an individual person, adding a
//person, updating a person, and deleting a person
class PersonDB {
    //get all people in the DB; returns false if the 
    //database connection fails
    public static function getPeople() {
        //get the DB connection
        $db = new Database();
        $dbConn = $db->getDbConn();

        if ($dbConn) {
            //create the query string; join the person
            //table with the roles table to get the role
            //info for the pseron object
            $query = 'SELECT * FROM people
                      INNER JOIN roles
                        ON people.RoleNo = roles.RoleNo';

            //execute the query and get the results
            return $dbConn->query($query);
        }
        else {
            return false;
        }
    }

    //function to get all people in a specific role;
    //returns false if the database connection fails
    public static function getPeopleByRole($roleNo) {
        //get the DB connection
        $db = new Database();
        $dbConn = $db->getDbConn();

        if ($dbConn) {
            //create the query string; join the person
            //table with the roles table to get the role
            //info for the pseron object; filter by role
            $query = "SELECT * FROM people
                      INNER JOIN roles
                        ON people.RoleNo = roles.RoleNo
                      WHERE people.RoleNo = $roleNo";

            //execute the query and get the results
            return $dbConn->query($query);
        }
        else {
            return false;
        }
    }

    //function to get a specific person by their PersonNo
    public static function getPerson($personNo) {
        //get the DB connection
        $db = new Database();
        $dbConn = $db->getDbConn();

        if ($dbConn) {
            //create the query string
            $query = "SELECT * FROM people
                      INNER JOIN roles
                        ON people.RoleNo = roles.RoleNo
                      WHERE PersonNo = '$personNo'";

            $result = $dbConn->query($query);

            //execute the query and get the results
            return $result->fetch_assoc();
        }
        else {
            return false;
        }
    }

    //function to delete a person by their PersonNo
    //returns True on success, False on failure or
    //database connection failure
    public static function deletePerson($personNo) {
        //get the DB connection
        $db = new Database();
        $dbConn = $db->getDbConn();

        if ($dbConn) {
            //create the query string; delete the person
            //with the given PersonNo
            $query = "DELETE FROM people
                      WHERE PersonNo = $personNo";

            //execute the query and return true on success
            return $dbConn->query($query) === TRUE;
        }
        else {
            return false;
        }
    }

    //function to add a person to the DB
    //returns True on success, False on failure or
    //database connection failure
    public static function addPerson($fName, $lName, $start, $roleNo) {
        //get the DB connection
        $db = new Database();
        $dbConn = $db->getDbConn();

        if ($dbConn) {
            //create the query string - PersonNo is an
            //auto-incrementing field, so no need to
            //specify it
            $query = "INSERT INTO people (PersonFirstName, PersonLastName, PersonStartDate, RoleNo)
                      VALUES ('$fName', '$lName', '$start', $roleNo)";
            //execute the query and return true on success
            return $dbConn->query($query) === TRUE;
        }
        else {
            return false;
        }
    }

    //function to update a person's information; returns
    //True on success, False on failure or database
    //connection failure
    public static function updatePerson($pNo, $fName, $lName, $start, $roleNo) {
        //get the DB connection
        $db = new Database();
        $dbConn = $db->getDbConn();

        if ($dbConn) {
            //create the query string; update the person's
            //info with the given PersonNo
            $query = "UPDATE people
                      SET PersonFirstName = '$fName',
                          PersonLastName = '$lName',
                          PersonStartDate = '$start',
                          RoleNo = $roleNo
                      WHERE PersonNo = $pNo";

            //execute the query and return true on success
            return $dbConn->query($query) === TRUE;
        }
        else {
            return false;
        }
    }
}