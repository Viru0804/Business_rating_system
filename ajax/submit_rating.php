<?php
include "../db.php";

$bid = $_POST['business_id'];
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$rating = $_POST['rating'];

// CHECK EXISTING
$q = mysqli_query($conn, "SELECT * FROM ratings 
WHERE business_id='$bid' AND (email='$email' OR phone='$phone')");

if(mysqli_num_rows($q) > 0){
    // UPDATE
    mysqli_query($conn, "UPDATE ratings 
    SET rating='$rating' 
    WHERE business_id='$bid' AND (email='$email' OR phone='$phone')");
} else {
    // INSERT
    mysqli_query($conn, "INSERT INTO ratings(business_id,name,email,phone,rating)
    VALUES('$bid','$name','$email','$phone','$rating')");
}
?>