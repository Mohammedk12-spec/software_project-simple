<?php
session_start();
include 'db.php';

// Check if user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check if ID is provided
if(!isset($_GET['id'])){
    header("Location: my_uploads.php");
    exit();
}

$upload_id = intval($_GET['id']);

// Verify the upload belongs to the user before deleting
$check_stmt = $conn->prepare("SELECT id FROM notes WHERE id=? AND user_id=?");
$check_stmt->bind_param("ii", $upload_id, $user_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if($check_result->num_rows === 0){
    header("Location: my_uploads.php");
    exit();
}

// Delete the upload
$delete_stmt = $conn->prepare("DELETE FROM notes WHERE id=? AND user_id=?");
$delete_stmt->bind_param("ii", $upload_id, $user_id);

if($delete_stmt->execute()){
    header("Location: my_uploads.php?deleted=1");
} else {
    header("Location: my_uploads.php?error=1");
}
exit();
?>
