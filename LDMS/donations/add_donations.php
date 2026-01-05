<div style="margin-bottom: 20px;">
    <a href="/LDMS/index.php">
        <button>Home</button>
    </a>
</div>


<?php
include("../config/db.php");

if (isset($_POST['submit'])) {
    mysqli_query($conn,
        "INSERT INTO donations (donor_name, book_title, donation_date)
         VALUES ('$_POST[donor]', '$_POST[book]', CURDATE())");
}
?>

<form method="post">
Donor Name: <input name="donor"><br>
Book Title: <input name="book"><br>
<input type="submit" name="submit">
</form>
