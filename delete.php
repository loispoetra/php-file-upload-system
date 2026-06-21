<?php

if(isset($_GET['file'])){

    $file = $_GET['file'];

    $path = "uploads/" . $file;

    if(file_exists($path)){
        unlink($path);
    }

}

header("Location: /php-file-upload-system/");
exit;

?>