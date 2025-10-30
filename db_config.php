<?php
//db_config.php


$host = 'sql213.infinityfree.com';  // MySQL Hostname provided by InfinityFree
$user = 'if0_40284687';             // Your MySQL Username
$password = 'mNlJNhcL2AFs9Ox';         // Your MySQL Password
$dbname = 'if0_40284687_khatka';

//creating a connection
$conn = new mysqli($host, $user, $password, $dbname);

//checking connection
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}
?>