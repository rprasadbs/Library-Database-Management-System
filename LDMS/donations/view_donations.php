<div style="margin-bottom: 20px;">
    <a href="/LDMS/index.php">
        <button>Home</button>
    </a>
</div>


<?php
include("../config/db.php");

$result = mysqli_query($conn, "SELECT * FROM donations");
?>

<h2>Donation Records</h2>

<!-- Add Donation Button -->
<a href="add_donations.php">
    <button>Add Donation</button>
</a>

<br><br>

<table border="1">
<tr>
    <th>ID</th>
    <th>Donor Name</th>
    <th>Book Title</th>
    <th>Donation Date</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['donation_id'] ?></td>
    <td><?= $row['donor_name'] ?></td>
    <td><?= $row['book_title'] ?></td>
    <td><?= $row['donation_date'] ?></td>
</tr>
<?php } ?>

</table>
