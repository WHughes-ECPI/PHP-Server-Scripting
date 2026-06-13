<?php
require_once(__DIR__ . "/file_utilities.php");

$textDir = "text_files/";

if(!is_dir($textDir)) {
    mkdir($textDir, 0777, true);
}

$selectedFile = "";
$fileContents = "";
$readonly = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if(isset($_POST["selected_file"])) {
        $selectedFile = $_POST["selected_file"];
    }

    if(isset($_POST["view_file"])) {
        if($selectedFile != "") {
            $fileContents = FileUtilities::GetFileContents($textDir . $selectedFile);
            $readonly = "readonly";
        }
    }

    if(isset($_POST["edit_file"])) {
        if ($selectedFile != "") {
            $fileContents = FileUtilities::GetFileContents($textDir . $selectedFile);
            $readonly = "";
        }
    }

    if(isset($_POST["save_edits"])) {
        if($selectedFile != "" && isset($_POST["file_contents"])) {
            FileUtilities::WriteFile($textDir . $selectedFile, $_POST["file_contents"]);
            $fileContents = FileUtilities::GetFileContents($textDir . $selectedFile);
            $readonly = "readonly";
        }
    }

    if(isset($_POST["create_file"])) {
        if(isset($_POST["new_file_name"]) && trim($_POST["new_file_name"]) != "") {
            $newFileName = trim($_POST["new_file_name"]);

            if(pathinfo($newFileName, PATHINFO_EXTENSION) == "") {
                $newFileName .= ".txt";
            }

            $newFileName = basename($newFileName);

            $newContent = "";
            if(isset($_POST["file_contents"])) {
                $newContent = $_POST["file_contents"];
            }

            FileUtilities::WriteFile($textDir . $newFileName, $newContent);

            $selectedFile = $newFileName;
            $fileContents = FileUtilities::GetFileContents($textDir . $selectedFile);
            $readonly = "readonly";
        }
    }
}

$fileList = FileUtilities::GetFileList($textDir);
?>

<html>
    <head>
        <title>Will Hughes Wk 5 Performance Assessment</title>
    </head>
    <body>
        <h1>Will Hughes Wk 5 Performance Assessment</h1>
        <h2>Text File Operations</h2>
        <form method="post" action="file_display.php">

            <label><strong>View Text File</strong></label>

            <select name="selected_file">
                <option value=""></option>

                <?php foreach($fileList as $file) : ?>
                    <option value="<?php echo $file; ?>"
                        <?php if ($file == $selectedFile) {echo "selected";} ?>>
                        <?php echo $file; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <input type="submit" name="view_file" value="View File">
            <input type="submit" name="edit_file" value="Edit File">
            <input type="submit" name="save_edits" value="Save Edits">

            <br>

            <input type="text" name="new_file_name">
            <input type="submit" name="create_file" value="Create File">

            <br><br>

            <textarea name="file_contents" rows="15" cols="55" <?php echo $readonly; ?>><?php echo htmlspecialchars($fileContents); ?></textarea>

        </form>

        <h2><a href="index.php">Home</a></h2>

    </body>
</html>