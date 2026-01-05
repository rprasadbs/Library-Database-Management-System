<?php
include("../config/db.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "DELETE FROM books WHERE book_id = $id";
    mysqli_query($conn, $query);
}

header("Location: view_books.php");
exit();
