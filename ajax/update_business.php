<?php
include "../db.php";

$id = $_POST['id'];
$name = $_POST['name'];
$address = $_POST['address'];
$phone = $_POST['phone'];
$email = $_POST['email'];

// VALIDATION (basic)
if (empty($name) || empty($phone) || empty($email)) {
    echo "All fields required";
    exit;
}

// UPDATE QUERY
mysqli_query($conn, "UPDATE businesses 
SET name='$name', address='$address', phone='$phone', email='$email'
WHERE id='$id'");

echo "success";
