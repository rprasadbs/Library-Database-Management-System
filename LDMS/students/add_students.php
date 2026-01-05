<div style="margin-bottom: 20px;">
    <a href="/LDMS/index.php">
        <button>Home</button>
    </a>
</div>


<?php
include("../config/db.php");

if (isset($_POST['submit'])) {
    mysqli_query($conn,
        "INSERT INTO students (name, department, year)
         VALUES ('$_POST[name]', '$_POST[dept]', $_POST[year])");
}
?>

<form method="post">
Name: <input name="name"><br>
Department: <input name="dept"><br>
Year: <input name="year"><br>
<input type="submit" name="submit">
</form>
