<?php
class ImageUtilities {
    //Function to get a list of .png, .jpg, and .jpg files
    public static function GetBaseImagesList($dir) {
        $images = array();

        if(!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        foreach(scandir($dir) as $file) {
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

            if(is_file($dir . $file) && ($ext == "png" || $ext == "jpg" || $ext == "jpeg")) {
                $images[] = $file;
            }
        }

        return $images;
    }

    //Function to upload an image file
    public static function UploadImage($fileInputName, $targetDir) {
        if(!isset($_FILES[$fileInputName])) {
            return "";
        }

        if($_FILES[$fileInputName]["error"] != 0) {
            return "";
        }

        $fileName = basename($_FILES[$fileInputName]["name"]);
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if($ext != "png" && $ext != "jpg" && $ext != "jpeg") {
            return "";
        }

        if(!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $targetFile = $targetDir . $fileName;

        move_uploaded_file($_FILES[$fileInputName]["tmp_name"], $targetFile);

        return $fileName;
    }

    //Function to resize image with largest dimension matching max size
    public static function ResizeImage($sourceFile, $destinationFile, $maxSize) {
        if (!file_exists($sourceFile)) {
            return;
        }

        $imageInfo = getimagesize($sourceFile);

        if ($imageInfo == false) {
            return;
        }

        $width = $imageInfo[0];
        $height = $imageInfo[1];
        $mime = $imageInfo["mime"];

        if ($width >= $height) {
            $newWidth = $maxSize;
            $newHeight = intval(($height / $width) * $maxSize);
        }
        else {
            $newHeight = $maxSize;
            $newWidth = intval(($width / $height) * $maxSize);
        }

        if($mime == "image/jpeg") {
            $srcImage = imagecreatefromjpeg($sourceFile);
        }
        else if ($mime == "image/png") {
            $srcImage = imagecreatefrompng($sourceFile);
        }
        else {
            return;
        }

        $newImage = imagecreatetruecolor($newWidth, $newHeight);

        imagecopyresampled($newImage, $srcImage, 0, 0, 0, 0,
                            $newWidth, $newHeight, $width, $height);
        
        $destDir = dirname($destinationFile);

        if (!is_dir($destDir)) {
            mkdir($destDir, 0777, true);
        }

        if($mime == "image/jpg") {
            imagejpeg($newImage, $destinationFile);
        }
        else if($mime == "image/png") {
            imagepng($newImage, $destinationFile);
        }

        imagedestroy($srcImage);
        imagedestroy($newImage);
    }

    //Function to delete original and resized images
    public static function DeleteImage($fileName, $baseDir) {
        $sizes = array("100", "250", "500");

        if(file_exists($baseDir . $fileName)) {
            unlink($baseDir . $fileName);
        }

        foreach($sizes as $size) {
            if(file_exists($baseDir . $size . "/" . $fileName)) {
                unlink($baseDir . $size . "/" . $fileName);
            }
        }
    }
}
?>