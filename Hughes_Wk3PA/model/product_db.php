<?php
require_once(__DIR__ .  "/database.php");

//class for performing product table queries
//provides functions for getting all products,
//getting a single product by its product number,
//adding a product, updating a product, and deleting a product
class ProductDB {
    //get all products in the DB
    //returns false if the database connection fails
    public static function getProducts() {
        //get the DB connection
        $db = new Database();
        $dbConn = $db->getDbConn();

        if ($dbConn) {
            //create the query and execute it
            $query = "SELECT * FROM products 
                        INNER JOIN categories
                        ON products.CategoryNo = categories.CategoryNo
                        ORDER BY products.ProductNo";

            return $dbConn->query($query);
        }
        else {
            return false;
        }
    }

    //function to get a specific product by its product number
    public static function getProduct($productNo) {
        //get the DB connection
        $db = new Database();
        $dbConn = $db->getDbConn();

        if ($dbConn) {
            //create the query and execute it
            $query = "SELECT * FROM products 
                        INNER JOIN categories
                        ON products.CategoryNo = categories.CategoryNo
                        WHERE ProductNo = $productNo";

            $result = $dbConn->query($query);

            if ($result) {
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

    //function to delete a product by its product number
    public static function deleteProduct($productNo) {
        //get the DB connection
        $db = new Database();
        $dbConn = $db->getDbConn();

        if ($dbConn) {
            //create the query and execute it
            $query = "DELETE FROM products WHERE ProductNo = $productNo";

            //return true if the query was successful, else return false
            return $dbConn->query($query) === TRUE;
        }
        else {
            return false;
        }
    }

    //function to add a product to the DB
    public static function addProduct($code, $name, $categoryNo, $price) {
        //get the DB connection
        $db = new Database();
        $dbConn = $db->getDbConn();

        if ($dbConn) {
            //alter user entered strings before inserting
            $code = $dbConn->real_escape_string($code);
            $name = $dbConn->real_escape_string($name);

            //create the query and execute it
            $query = "INSERT INTO products (ProductCode, ProductName, CategoryNo, ProductPrice)
                        VALUES ('$code', '$name', $categoryNo, $price)";

            //return true if the query was successful, else return false
            return $dbConn->query($query) === TRUE;
        }
        else {
            return false;
        }
    }

    //function to update a product's information
    //returns True if successful, else returns false
    public static function updateProduct($productNo, $code, $name, $categoryNo, $price) {
        //get the DB connection
        $db = new Database();
        $dbConn = $db->getDbConn();

        if ($dbConn) {
            //alter user entered strings before inserting
            $code = $dbConn->real_escape_string($code);
            $name = $dbConn->real_escape_string($name);

            //create the query and execute it
            $query = "UPDATE products 
                        SET ProductCode = '$code', 
                            ProductName = '$name', 
                            CategoryNo = $categoryNo, 
                            ProductPrice = $price
                        WHERE ProductNo = $productNo";

            //return true if the query was successful, else return false
            return $dbConn->query($query) === TRUE;
        }
        else {
            return false;
        }
    }
}
?>