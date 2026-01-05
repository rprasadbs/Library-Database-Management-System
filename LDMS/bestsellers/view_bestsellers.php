<div style="margin-bottom: 20px;">
    <a href="/LDMS/index.php">
        <button>Home</button>
    </a>
</div>


<?php
include("../config/db.php");

$result = mysqli_query($conn,
    "SELECT book_title, sales_count, year
     FROM bestsellers");
?>

<h2>Bestsellers</h2>
<table border="1">
<tr>
    <th>Book</th>
    <th>Sales</th>
    <th>Year</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= htmlspecialchars($row['book_title']) ?></td>
    <td><?= $row['sales_count'] ?></td>
    <td><?= $row['year'] ?></td>
</tr>
<?php } ?>
</table>
