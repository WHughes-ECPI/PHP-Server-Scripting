<?php
require_once(__DIR__ . "/../controller/product.php");
require_once(__DIR__ . "/../controller/product_controller.php");
require_once(__DIR__ . "/../controller/category.php");
require_once(__DIR__ . "/../controller/category_controller.php");

if (isset($_POST['update'])) {
    //update button pressed for a product
    if (isset($_POST['productNoUpd'])) {
        header('Location: ./add_update_product.php?pNo=' . $_POST['productNoUpd']);
    }

    unset($_POST['update']);
    unset($_POST['productNoUpd']);
}

if (isset($_POST['delete'])) {
    //delete button pressed for a product
    if (isset($_POST['productNoDel'])) {
        ProductController::deleteProduct($_POST['productNoDel']);
    }

    unset($_POST['delete']);
    unset($_POST['productNoDel']);
}
?>

<html>
    <head>
        <title>Will Hughes Wk 3 Performance Assessment</title>
        <link rel="stylesheet" type="text/css" href="style.css"/>
    </head>
    <body>
        <h1>Will Hughes Wk 3 Performance Assessment</h1>
        <h1>Product Information</h1>
        <h2><a href="./add_update_product.php">Add a Product</a></h2>
        <table>
            <tr>
                <th>Code</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>&nbsp;</th>
                <th>&nbsp;</th>
            </tr>
            <?php $products = ProductController::getAllProducts(); ?>
            <?php if ($products) : ?>
                <?php foreach ($products as $product) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($product->getProductCode()); ?></td>
                        <td><?php echo htmlspecialchars($product->getProductName()); ?></td>
                        <td><?php echo htmlspecialchars($product->getCategory()->getCategoryName()); ?></td>
                        <td><?php echo htmlspecialchars($product->getProductPrice()); ?></td>
                        <td>
                            <form method="post" action="">
                                <input type="hidden" name="productNoUpd" value="<?php echo htmlspecialchars($product->getProductNo()); ?>"/>
                                <input type="submit" name="update" value="Update"/>
                            </form>
                        </td>
                        <td>
                            <form method="post" action="">
                                <input type="hidden" name="productNoDel" value="<?php echo $product->getProductNo(); ?>"/>
                                <input type="submit" name="delete" value="Delete"/>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
        <h3><a href="../index.php">Home</a></h3>
    </body>
</html>