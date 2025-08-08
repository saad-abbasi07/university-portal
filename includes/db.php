<?php
$conn = new mysqli('localhost','root','','university_portal');

if($conn->connect_error){
    die('connection failed');
}
echo '';
?>