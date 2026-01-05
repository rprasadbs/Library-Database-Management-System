<div style="margin-bottom: 20px;">
    <a href="/LDMS/index.php">
        <button>Home</button>
    </a>
</div>


<?php
include("../config/db.php");

$result = mysqli_query($conn, "SELECT * FROM authors");
?>

<h2>Authors List</h2>

<a href="add_author.php">➕ Add Author</a>
<br><br>

<table border="1">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Action</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['author_id'] ?></td>
    <td><?= $row['name'] ?></td>
    <td>
        <a href="delete_author.php?id=<?= $row['author_id'] ?>"
           onclick="return confirm('Are you sure you want to delete this author?');">
           Delete
        </a>
    </td>
</tr>
<?php } ?>
</table>
