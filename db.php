<?php
$conn = new mysqli("localhost", "root", "", "student_grading");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>