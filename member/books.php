<?php
include __DIR__ . "/../includes/auth.php";
include __DIR__ . "/../configure/db.php";

requireRole('member');

$memberId = (int) $_SESSION['member_id'];
$message = "";

if (isset($_POST['borrow'])) {
    $bookId = (int) $_POST['book_id'];

    $checkStmt = mysqli_prepare(
        $conn,
        "SELECT id FROM issue_books
         WHERE member_id = ? AND book_id = ? AND status IN ('Pending', 'Approved', 'Issued')
         LIMIT 1"
    );
    mysqli_stmt_bind_param($checkStmt, "ii", $memberId, $bookId);
    mysqli_stmt_execute($checkStmt);
    $existing = mysqli_stmt_get_result($checkStmt);

    if (mysqli_num_rows($existing) > 0) {
        $message = "You already have a request for this book.";
    } else {
        $issueDate = date('Y-m-d');
        $dueDate = date('Y-m-d', strtotime('+14 days'));
        $requestStmt = mysqli_prepare(
            $conn,
            "INSERT INTO issue_books (member_id, book_id, issue_date, due_date, status)
             VALUES (?, ?, ?, ?, 'Pending')"
        );
        mysqli_stmt_bind_param($requestStmt, "iiss", $memberId, $bookId, $issueDate, $dueDate);
        mysqli_stmt_execute($requestStmt);

        $message = "Borrow request sent. Status is Pending.";
    }
}

$books = mysqli_query(
    $conn,
    "SELECT books.id, books.title, books.isbn, books.available_quantity,
            authors.author_name, categories.category_name
     FROM books
     INNER JOIN authors ON authors.id = books.author_id
     INNER JOIN categories ON categories.id = books.category_id
     ORDER BY books.title ASC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Books</title>
    <link rel="stylesheet" href="../includes/app.css">
</head>
<body>
    <main class="page">
        <section class="panel">
            <div class="page-header">
                <div>
                    <p class="eyebrow">Member Area</p>
                    <h1>Books List</h1>
                </div>
                <div class="actions">
                    <a class="button secondary" href="dashboard.php">Back</a>
                    <a class="button secondary" href="../auth/logout.php">Logout</a>
                </div>
            </div>

            <?php if ($message !== "") { ?>
                <p class="alert"><?php echo htmlspecialchars($message); ?></p>
            <?php } ?>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>ISBN</th>
                            <th>Available</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($book = mysqli_fetch_assoc($books)) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($book['title']); ?></td>
                                <td><?php echo htmlspecialchars($book['author_name']); ?></td>
                                <td><?php echo htmlspecialchars($book['category_name']); ?></td>
                                <td><?php echo htmlspecialchars($book['isbn']); ?></td>
                                <td><?php echo htmlspecialchars($book['available_quantity']); ?></td>
                                <td>
                                    <form method="POST">
                                        <input type="hidden" name="book_id" value="<?php echo htmlspecialchars($book['id']); ?>">
                                        <button class="button primary" type="submit" name="borrow" <?php echo (int) $book['available_quantity'] < 1 ? 'disabled' : ''; ?>>
                                            Borrow
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
