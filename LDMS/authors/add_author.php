<div style="margin-bottom: 20px;">
    <a href="/LDMS/index.php">
        <button>Home</button>
    </a>
</div>


<?php
include("../config/db.php");

if (isset($_POST['submit'])) {
    $name = $_POST['name'];

    $query = "INSERT INTO authors (name) VALUES ('$name')";
    mysqli_query($conn, $query);

    header("Location: view_authors.php");
    exit();
}
?>

<h2>Add Author</h2>

<form method="post">
    Author Name:
    <input type="text" name="name" required>
    <br><br>
    <input type="submit" name="submit" value="Add Author">
</form>
