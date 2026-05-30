<?php
require_once(__DIR__ . "/../controller/product.php");
require_once(__DIR__ . "/../controller/category.php");
require_once(__DIR__ . "/../controller/product_controller.php");
require_once(__DIR__ . "/../controller/category_controller.php");

$categories = CategoryController::getAllCategories();

//default product for add - empty strings and first category in the list
$product = new Product('', '', '', $categories[0]);
$product->setProductNo(-1);
$pageTitle = "Add a New Product";

//Retrieve the productNo from the query string and
//use it to create a product object for that ProductNo
if (isset($_GET['pNo'])) {
    $productNo = $_GET['pNo'];
    $product = ProductController::getProductByNo($productNo);
    $pageTitle = "Update an Existing Product: " . $product->getProductName();
}

if (isset($_POST['save'])) {
    //save button - perform add or update
    $selectedCategory = CategoryController::getCategoryByNo($_POST['categoryOption']);

    $product = new Product(
        $_POST['productCode'],
        $_POST['productName'],
        $_POST['productPrice'],
        $selectedCategory
    );
    $product->setProductNo($_POST['productNo']);

    if($product->getProductNo() === '-1') {
        //productNo of -1 indicates this is a new product to be added
        ProductController::addProduct($product);
    }
    else {
        //existing product to be updated
        ProductController::updateProduct($product);
    }

    //return the products list
    header('Location: ./display_products.php');
}

if(isset($_POST['cancel'])) {
    //cancel button - return to products list
    header('Location: ./display_products.php');
}
?>

<html>
    <head>
        <title>Will Hughes Wk 3 Performance Assessment</title>
        <link rel="stylesheet" type="text/css" href="../style.css"/>
    </head>
    <body>
        <h1>Will Hughes Wk 3 Performance Assessment</h1>
        <h1><?php echo $pageTitle; ?></h1>
        <form method="POST">
            <h3>Product Code: <input type="text" name="productCode"
                value='<?php echo htmlspecialchars($product->getProductCode()); ?>' required/>
            </h3>
            <h3>Product Name: <input type="text" name="productName"
                value='<?php echo htmlspecialchars($product->getProductName()); ?>' required/>
            </h3>
            <h3>Product Category: <select name='categoryOption'>
                <?php foreach ($categories as $category) : ?>
                    <option value="<?php echo htmlspecialchars($category->getCategoryNo()); ?>"
                        <?php if ($category->getCategoryNo() === $product->getCategory()->getCategoryNo()) echo "selected"; ?>>
                        <?php echo htmlspecialchars($category->getCategoryName()); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            </h3>
            <h3>Product Price: <input type="number" name="productPrice" step="0.01" min="0"
                value='<?php echo htmlspecialchars($product->getProductPrice()); ?>' required/>
            </h3>
            <input type="hidden" name="productNo" value='<?php echo htmlspecialchars($product->getProductNo()); ?>'/>
            <input type="submit" name="save" value="Save"/>
            <input type="submit" name="cancel" value="Cancel"/>
        </form>
    </body>
</html>