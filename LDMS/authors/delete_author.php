<div style="margin-bottom: 20px;">
    <a href="/LDMS/index.php">
        <button>Home</button>
    </a>
</div>


<?php
include("../config/db.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Delete author
    mysqli_query($conn, "DELETE FROM authors WHERE author_id = $id");
}

header("Location: view_authors.php");
exit();
