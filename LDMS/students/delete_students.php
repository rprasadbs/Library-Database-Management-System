<?php
include("../config/db.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM students WHERE student_id = $id");
}

header("Location: view_students.php");
exit();
