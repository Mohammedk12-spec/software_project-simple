<?php
include 'db.php';

$id = $_GET['id'];

mysqli_query($conn,"UPDATE notes SET downloads = downloads + 1 WHERE id=$id");

$result = mysqli_query($conn,"SELECT file_path FROM notes WHERE id=$id");
$file = mysqli_fetch_assoc($result);

header("Location: ".$file['file_path']);
?>
