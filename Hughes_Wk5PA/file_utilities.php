<?php
class FileUtilities {
    //Function to get a list of text files from a directory
    public static function GetFileList($dir) {
        $files = array();

        if(!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        foreach(scandir($dir) as $file) {
            $ext = pathinfo($file, PATHINFO_EXTENSION);

            if(is_file($dir . $file) && strtolower($ext) == "txt") {
                $files[] = $file;
            }
        }

        return $files;
    }

    //Function to return the contents of a file
    public static function GetFileContents($file) {
        if(file_exists($file)) {
            return file_get_contents($file);
        }

        return "";
    }

    //Function to create or upload a file
    public static function WriteFile($file, $content) {
        $wFile = fopen($file, "w");
        fwrite($wFile, $content);
        fclose($wFile);
    }
}
?>