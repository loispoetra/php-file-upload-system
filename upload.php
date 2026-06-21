<?php

if(isset($_FILES['file'])){

    $file = $_FILES['file'];

    $fileName = $file['name'];
    $tmpName = $file['tmp_name'];
    $size = $file['size'];

    $allowed = ['jpg','jpeg','png','pdf','zip'];

    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if(!in_array($ext, $allowed)){
        die("File type not allowed");
    }

    if($size > 2 * 1024 * 1024){
        die("File too large");
    }

    move_uploaded_file($tmpName, "uploads/" . $fileName);

    header("Location: /php-file-upload-system/");
    exit;
}
?>