<div style="margin-bottom: 20px;">
    <a href="/LDMS/index.php">
        <button>Home</button>
    </a>
</div>

<?php
include("../config/db.php");

/* Fetch students & books */
$students = mysqli_query($conn, "SELECT student_id, name FROM students");
$books = mysqli_query($conn, 
    "SELECT book_id, title FROM books WHERE available_copies > 0");

if (isset($_POST['borrow'])) {
    $student_id = $_POST['student_id'];
    $book_id = $_POST['book_id'];

    // Insert borrow record
    mysqli_query($conn,
        "INSERT INTO borrow_records (student_id, book_id, borrow_date)
         VALUES ($student_id, $book_id, CURDATE())"
    );

    // Reduce available copies
    mysqli_query($conn,
        "UPDATE books
         SET available_copies = available_copies - 1
         WHERE book_id = $book_id"
    );

    header("Location: borrow_book.php");
    exit();
}
?>

<h2>Borrow Book</h2>

<form method="post">
    Student:
    <select name="student_id" required>
        <?php while ($s = mysqli_fetch_assoc($students)) { ?>
            <option value="<?= $s['student_id'] ?>">
                <?= htmlspecialchars($s['name']) ?>
            </option>
        <?php } ?>
    </select><br><br>

    Book:
    <select name="book_id" required>
        <?php while ($b = mysqli_fetch_assoc($books)) { ?>
            <option value="<?= $b['book_id'] ?>">
                <?= htmlspecialchars($b['title']) ?>
            </option>
        <?php } ?>
    </select><br><br>

    <button type="submit" name="borrow">Borrow</button>
</form>
