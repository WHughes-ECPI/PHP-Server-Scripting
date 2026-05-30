<?php
include_once(__DIR__ . "/../model/category_db.php");
include_once(__DIR__ . "/category.php");

class CategoryController {
    public static function getAllCategories() {
        $queryRes = CategoryDB::getCategories();

        if($queryRes) {
            //process the results into an array of Category objects
            $categories = array();

            foreach ($queryRes as $row) {
                $categories[] = new Category($row["CategoryNo"], $row["CategoryName"]);
            }

            //return the array of Category information
            return $categories;
        }
        else {
            return false;
        }
    }

    //get a single category by its category number
    public static function getCategoryByNo($categoryNo) {
        $categories = self::getAllCategories();

        if($categories) {
            foreach ($categories as $category) {
                if ($category->getCategoryNo() == $categoryNo) {
                    return $category;
                }
            }

            //return false if no category with the given category number is found
            return false;
        }
        else {
            return false;
        }
    }
}
?>