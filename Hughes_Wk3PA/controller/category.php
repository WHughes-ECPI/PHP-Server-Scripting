<?php
//Category class to represent a single entry in the categories table
class Category {
    private $categoryNo;
    private $categoryName;

    function __construct($categoryNo, $name) {
        $this->categoryNo = $categoryNo;
        $this->categoryName = $name;
    }

    //get and set methods for the category properties
    function getCategoryNo() {
        return $this->categoryNo;
    }

    function setCategoryNo($value) {
        $this->categoryNo = $value;
    }

    function getCategoryName() {
        return $this->categoryName;
    }

    function setCategoryName($value) {
        $this->categoryName = $value;
    }
}
?>