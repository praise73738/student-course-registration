<?php
include "db.php";

$matric_number = $_POST['matric_number'];
$full_name = $_POST['full_name'];
$department = $_POST['department'];

$sql = "INSERT INTO students (matric_number, full_name, department)
        VALUES ('$matric_number', '$full_name', '$department')";

if (mysqli_query($conn, $sql)) {
    echo "Student Registered Successfully";
} else {
    echo "Error";
}
?>