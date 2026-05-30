<?php
include_once(__DIR__ . "/../model/product_db.php");
include_once(__DIR__ . "/product.php");
include_once(__DIR__ . "/category.php");

class ProductController {
    //helper function to take all information
    //from a product info query result and converting
    //it into a Product object
    private static function rowToProduct($row) {
        $product = new Product(
            $row["ProductCode"],
            $row["ProductName"],
            $row["ProductPrice"],
            new Category($row["CategoryNo"], $row["CategoryName"])
        );
        $product->setProductNo($row["ProductNo"]);
        return $product;
    }

    //function to get all products in the DB
    public static function getAllProducts() {
        $queryRes = ProductDB::getProducts();

        if($queryRes) {
            //process the results into an array of Product objects
            $products = array();

            foreach ($queryRes as $row) {
                $products[] = self::rowToProduct($row);
            }

            //return the array of Product information
            return $products;
        }
        else {
            return false;
        }
    }

    //function to get a specific product by its product number
    public static function getProductByNo($productNo) {
        $queryRes = ProductDB::getProduct($productNo);

        if($queryRes) {
            return self::rowToProduct($queryRes);
        }
        else {
            return false;
        }
    }

    //function to delete a product by its product number
    public static function deleteProduct($productNo) {
        return ProductDB::deleteProduct($productNo);
    }

    //function to add a product to the DB
    public static function addProduct($product) {
        return ProductDB::addProduct(
            $product->getProductCode(),
            $product->getProductName(),
            $product->getCategory()->getCategoryNo(),
            $product->getProductPrice()
        );
    }

    //function to update a product in the DB
    public static function updateProduct($product) {
        return ProductDB::updateProduct(
            $product->getProductNo(),
            $product->getProductCode(),
            $product->getProductName(),
            $product->getCategory()->getCategoryNo(),
            $product->getProductPrice()
        );
    }
}
?>