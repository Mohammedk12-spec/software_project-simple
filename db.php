<?php
$conn = mysqli_connect("localhost", "root", "", "software_project_teddy");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
?>
