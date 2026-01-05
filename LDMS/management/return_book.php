<div style="margin-bottom: 20px;">
    <a href="/LDMS/index.php">
        <button>Home</button>
    </a>
</div>

<?php
include("../config/db.php");

/* Fetch borrowed books not yet returned */
$result = mysqli_query($conn,
    "SELECT br.borrow_id, s.name AS student, b.title, br.book_id
     FROM borrow_records br
     JOIN students s ON br.student_id = s.student_id
     JOIN books b ON br.book_id = b.book_id
     WHERE br.return_date IS NULL");

if (isset($_GET['id'])) {
    $borrow_id = $_GET['id'];
    $book_id = $_GET['book_id'];

    // Mark return date
    mysqli_query($conn,
        "UPDATE borrow_records
         SET return_date = CURDATE()
         WHERE borrow_id = $borrow_id");

    // Increase available copies
    mysqli_query($conn,
        "UPDATE books
         SET available_copies = available_copies + 1
         WHERE book_id = $book_id");

    header("Location: return_book.php");
    exit();
}
?>

<h2>Return Book</h2>

<table border="1">
<tr>
    <th>Student</th>
    <th>Book</th>
    <th>Action</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['student'] ?></td>
    <td><?= $row['title'] ?></td>
    <td>
        <a href="return_book.php?id=<?= $row['borrow_id'] ?>&book_id=<?= $row['book_id'] ?>">
            Return
        </a>
    </td>
</tr>
<?php } ?>
</table>
