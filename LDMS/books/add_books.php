<div style="margin-bottom: 20px;">
    <a href="/LDMS/index.php">
        <button>Home</button>
    </a>
</div>


<?php
include("../config/db.php");

/* Fetch authors for dropdown */
$authors = mysqli_query($conn, "SELECT author_id, name FROM authors");

if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $author_id = $_POST['author_id'];
    $category = $_POST['category'];
    $copies = $_POST['available_copies'];

    mysqli_query($conn,
        "INSERT INTO books (title, author_id, category, available_copies)
         VALUES ('$title', $author_id, '$category', $copies)"
    );

    header("Location: view_books.php");
    exit();
}
?>

<h2>Add Book</h2>

<form method="post">
    Title:
    <input type="text" name="title" required><br><br>

    Author:
    <select name="author_id" required>
        <option value="">-- Select Author --</option>
        <?php while ($row = mysqli_fetch_assoc($authors)) { ?>
            <option value="<?= $row['author_id'] ?>">
                <?= htmlspecialchars($row['name']) ?>
            </option>
        <?php } ?>
    </select><br><br>

    Category:
    <input type="text" name="category"><br><br>

    Available Copies:
    <input type="number" name="available_copies" min="0" required><br><br>

    <button type="submit" name="submit">Add Book</button>
</form>
