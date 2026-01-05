<div style="margin-bottom: 20px;">
    <a href="/LDMS/index.php">
        <button>Home</button>
    </a>
</div>

<?php
include("../config/db.php");

$result = mysqli_query($conn,
    "SELECT books.*, authors.name 
     FROM books 
     JOIN authors ON books.author_id = authors.author_id");
?>

<h2>Books</h2>

<!-- Add Book Button -->
<a href="add_books.php">
    <button>Add Book</button>
</a>

<br><br>

<table border="1">
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Author</th>
    <th>Category</th>
    <th>Copies</th>
    <th>Action</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['book_id'] ?></td>
    <td><?= $row['title'] ?></td>
    <td><?= $row['name'] ?></td>
    <td><?= $row['category'] ?></td>
    <td><?= $row['available_copies'] ?></td>
    <td>
        <a href="delete_books.php?id=<?= $row['book_id'] ?>"
           onclick="return confirm('Are you sure you want to delete this book?');">
           Delete
        </a>
    </td>
</tr>
<?php } ?>
</table>
