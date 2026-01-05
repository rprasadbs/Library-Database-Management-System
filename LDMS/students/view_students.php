<div style="margin-bottom: 20px;">
    <a href="/LDMS/index.php">
        <button>Home</button>
    </a>
</div>


<?php
include("../config/db.php");

$query = "SELECT * FROM students";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Students</title>
    <link rel="stylesheet" href="/LDMS/assets/style.css">
</head>
<body>

<h2>Students List</h2>

<a href="add_students.php">➕ Add New Student</a>
<br><br>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Department</th>
        <th>Year</th>
        <th>Action</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['student_id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['department'] ?></td>
            <td><?= $row['year'] ?></td>
            <td>
                <a href="delete_students.php?id=<?= $row['student_id'] ?>"
                   onclick="return confirm('Are you sure you want to delete this student?');">
                   Delete
                </a>
            </td>
        </tr>
    <?php } ?>
</table>

</body>
</html>
