<?php
require_once(__DIR__ . "/database.php");

//class for performing category table queries
//only gets all existing categories currently
class CategoryDB {
    //get all categories in the DB
    //returns false if the database connection fails
    public static function getCategories() {
        //get the DB connection
        $db = new Database();
        $dbConn = $db->getDbConn();

        if ($dbConn) {
            //create the query and execute it
            $query = "SELECT * FROM categories ORDER BY CategoryNo";

            return $dbConn->query($query);
        }
        else {
            return false;
        }
    }
}
?>