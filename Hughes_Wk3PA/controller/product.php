<?php
//Product class to represent a single entry in the products table
class Product {
    private $productNo;
    private $productCode;
    private $productName;
    private $productPrice;
    private $category;

    function __construct($productCode, $productName, $productPrice, $category) {
        $this->productCode = $productCode;
        $this->productName = $productName;
        $this->productPrice = $productPrice;
        $this->category = $category;
    }

    //get and set methods for the product properties
    function getProductNo() {
        return $this->productNo;
    }

    function setProductNo($value) {
        $this->productNo = $value;
    }

    function getProductCode() {
        return $this->productCode;
    }

    function setProductCode($value) {
        $this->productCode = $value;
    }

    function getProductName() {
        return $this->productName;
    }

    function setProductName($value) {
        $this->productName = $value;
    }

    function getProductPrice() {
        return $this->productPrice;
    }

    function setProductPrice($value) {
        $this->productPrice = $value;
    }

    //get and set the category property
    function getCategory() {
        return $this->category;
    }

    function setCategory($value) {
        $this->category = $value;
    }
}
?>