<?php
require_once(__DIR__ . "/image_utilities.php");

$imageDir = "images/";
$size100Dir = "images/100/";
$size250Dir = "images/250/";
$size500Dir = "images/500/";

if(!is_dir($imageDir)) {
    mkdir($imageDir, 0777, true);
}

if(!is_dir($size100Dir)) {
    mkdir($size100Dir, 0777, true);
}

if(!is_dir($size250Dir)) {
    mkdir($size250Dir, 0777, true);
}

if(!is_dir($size500Dir)) {
    mkdir($size500Dir, 0777, true);
}

$selectedImage = "";

if($_SERVER["REQUEST_METHOD"] == "POST") {
    if(isset($_POST["selected_image"])) {
        $selectedImage = $_POST["selected_image"];
    }

    if(isset($_POST["upload_image"])) {
        $uploadedImage = ImageUtilities::UploadImage("image_file", $imageDir);

        if($uploadedImage != "") {
            ImageUtilities::ResizeImage($imageDir . $uploadedImage, $size100Dir . $uploadedImage, 100);
            ImageUtilities::ResizeImage($imageDir . $uploadedImage, $size250Dir . $uploadedImage, 250);
            ImageUtilities::ResizeImage($imageDir . $uploadedImage, $size500Dir . $uploadedImage, 500);

            $selectedImage = $uploadedImage;
        }
    }

    if(isset($_POST["delete_image"])) {
        if($selectedImage != "") {
            ImageUtilities::DeleteImage($selectedImage, $imageDir);
            $selectedImage = "";
        }
    }

    if(isset($_POST["view_image"])) {
        if(isset($_POST["selected_image"])) {
            $selectedImage = $_POST["selected_image"];
        }
    }
}

$imageList = ImageUtilities::GetBaseImagesList($imageDir);
?>

<html>
    <head>
        <title>Will Hughes Wk 5 Performance Assessment</title>
    </head>
    <body>
        <h1>Will Hughes Wk 5 Performance Assessment</h1>
        <form method="post" action="image_display.php" enctype="multipart/form-data">

            <label><strong>Image Files:</strong></label>

            <select name="selected_image">
                <option value=""></option>

                <?php foreach($imageList as $image) : ?>
                    <option value="<?php echo $image; ?>"
                        <?php if ($image == $selectedImage) {echo "selected"; } ?>>
                        <?php echo $image; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <input type="submit" name="view_image" value="View Image">
            <input type="submit" name="delete_image" value="Delete Image">

            <br><br>

            <label><strong>Upload Image File:</strong></label>
            <br>

            <input type="file" name="image_file">
            <input type="submit" name="upload_image" value="Upload">

        </form>

        <br>

        <p><strong>Original Image:</strong></p>
        <?php if($selectedImage != "") : ?>
            <img src="<?php echo $imageDir . $selectedImage; ?>" alt="Original Image">
        <?php endif; ?>

        <p><strong>100px Max Image:</strong></p>
        <?php if($selectedImage != "") : ?>
            <img src="<?php echo $size100Dir . $selectedImage; ?>" alt="100px Image">
        <?php endif; ?>

        <p><strong>250px Max Image:</strong></p>
        <?php if($selectedImage != "") : ?>
            <img src="<?php echo $size250Dir . $selectedImage; ?>" alt="250px Image">
        <?php endif; ?>

        <p><strong>500px Max Image:</strong></p>
        <?php if($selectedImage != "") : ?>
            <img src="<?php echo $size500Dir . $selectedImage; ?>" alt="500px Image">
        <?php endif; ?>

        <h2><a href="index.php">Home</a></h2>

    </body>
</html>