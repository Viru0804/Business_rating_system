<?php
$conn = mysqli_connect("localhost", "root", "", "nadsoft_test");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
?>