<?php
$conn = mysqli_connect("localhost", "root", "", "product_db");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

date_default_timezone_set("Asia/Dhaka");
