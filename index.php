<?php
$files = array_diff(scandir("uploads"), array('.', '..'));
?>

<!DOCTYPE html>
<html>
<head>
    <title>File Upload System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>File Upload System</h2>

<form action="upload.php" method="POST" enctype="multipart/form-data">

<input type="file" name="file" required>

<button type="submit">Upload</button>

</form>

<h3>Uploaded Files</h3>

<ul>

<?php foreach($files as $file): ?>

<li>
    <?php echo $file; ?>

    <a href="uploads/<?php echo $file; ?>" download>Download</a>

    <a href="delete.php?file=<?php echo $file; ?>">Delete</a>
</li>

<?php endforeach; ?>

</ul>

</div>

</body>
</html>