<?php
include __DIR__ . "/../../includes/auth.php";
include __DIR__ . "/../../configure/db.php";

requireRole(['admin', 'staff']);

$message = "";

if (isset($_POST['approve'])) {
    $requestId = (int) $_POST['request_id'];

    $requestStmt = mysqli_prepare(
        $conn,
        "SELECT issue_books.book_id, books.available_quantity
         FROM issue_books
         INNER JOIN books ON books.id = issue_books.book_id
         WHERE issue_books.id = ? AND issue_books.status = 'Pending'
         LIMIT 1"
    );
    mysqli_stmt_bind_param($requestStmt, "i", $requestId);
    mysqli_stmt_execute($requestStmt);
    $requestResult = mysqli_stmt_get_result($requestStmt);
    $request = mysqli_fetch_assoc($requestResult);

    if (!$request) {
        $message = "Request not found.";
    } elseif ((int) $request['available_quantity'] < 1) {
        $message = "This book is not available.";
    } else {
        $issueDate = date('Y-m-d');
        $dueDate = date('Y-m-d', strtotime('+14 days'));

        $approveStmt = mysqli_prepare(
            $conn,
            "UPDATE issue_books
             SET status = 'Approved', issue_date = ?, due_date = ?
             WHERE id = ?"
        );
        mysqli_stmt_bind_param($approveStmt, "ssi", $issueDate, $dueDate, $requestId);
        mysqli_stmt_execute($approveStmt);

        $bookId = (int) $request['book_id'];
        $updateStmt = mysqli_prepare(
            $conn,
            "UPDATE books SET available_quantity = available_quantity - 1 WHERE id = ?"
        );
        mysqli_stmt_bind_param($updateStmt, "i", $bookId);
        mysqli_stmt_execute($updateStmt);

        $message = "Borrow request approved.";
    }
}

if (isset($_POST['issue'])) {
    $memberId = (int) $_POST['member_id'];
    $bookId = (int) $_POST['book_id'];
    $issueDate = date('Y-m-d');
    $dueDate = date('Y-m-d', strtotime('+14 days'));

    $checkStmt = mysqli_prepare(
        $conn,
        "SELECT available_quantity FROM books WHERE id = ? LIMIT 1"
    );
    mysqli_stmt_bind_param($checkStmt, "i", $bookId);
    mysqli_stmt_execute($checkStmt);
    $bookResult = mysqli_stmt_get_result($checkStmt);
    $book = mysqli_fetch_assoc($bookResult);

    if (!$book || (int) $book['available_quantity'] < 1) {
        $message = "This book is not available.";
    } else {
        $issueStmt = mysqli_prepare(
            $conn,
            "INSERT INTO issue_books (member_id, book_id, issue_date, due_date, status)
             VALUES (?, ?, ?, ?, 'Approved')"
        );
        mysqli_stmt_bind_param($issueStmt, "iiss", $memberId, $bookId, $issueDate, $dueDate);
        mysqli_stmt_execute($issueStmt);

        $updateStmt = mysqli_prepare(
            $conn,
            "UPDATE books SET available_quantity = available_quantity - 1 WHERE id = ?"
        );
        mysqli_stmt_bind_param($updateStmt, "i", $bookId);
        mysqli_stmt_execute($updateStmt);

        $message = "Book issued successfully.";
    }
}

$members = mysqli_query($conn, "SELECT id, fullname, member_no FROM members ORDER BY fullname ASC");
$books = mysqli_query(
    $conn,
    "SELECT books.id, books.title, books.available_quantity, authors.author_name
     FROM books
     INNER JOIN authors ON authors.id = books.author_id
     WHERE books.available_quantity > 0
     ORDER BY books.title ASC"
);

$pendingRequests = mysqli_query(
    $conn,
    "SELECT issue_books.id, issue_books.issue_date, members.fullname, members.member_no,
            books.title, authors.author_name
     FROM issue_books
     INNER JOIN members ON members.id = issue_books.member_id
     INNER JOIN books ON books.id = issue_books.book_id
     INNER JOIN authors ON authors.id = books.author_id
     WHERE issue_books.status = 'Pending'
     ORDER BY issue_books.id DESC"
);

$borrowedBooks = mysqli_query(
    $conn,
    "SELECT issue_books.id, issue_books.issue_date, issue_books.due_date,
            issue_books.return_date, issue_books.status, issue_books.fine,
            members.fullname, members.member_no, books.title, authors.author_name
     FROM issue_books
     INNER JOIN members ON members.id = issue_books.member_id
     INNER JOIN books ON books.id = issue_books.book_id
     INNER JOIN authors ON authors.id = books.author_id
     ORDER BY issue_books.id DESC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issue Book</title>
    <link rel="stylesheet" href="../../includes/app.css">
</head>
<body>
    <main class="page">
        <div class="stack">
        <section class="panel form-panel">
            <div class="page-header">
                <div>
                    <p class="eyebrow">Books</p>
                    <h1>Issue Book</h1>
                </div>
                <div class="actions">
                    <a class="button secondary" href="../dashboard.php">Back</a>
                    <a class="button secondary" href="../../auth/logout.php">Logout</a>
                </div>
            </div>

            <?php if ($message !== "") { ?>
                <p class="alert"><?php echo htmlspecialchars($message); ?></p>
            <?php } ?>

            <form method="POST" class="form-grid">
                <label>
                    Member
                    <select name="member_id" required>
                        <option value="">Select Member</option>
                        <?php while ($member = mysqli_fetch_assoc($members)) { ?>
                            <option value="<?php echo htmlspecialchars($member['id']); ?>">
                                <?php echo htmlspecialchars($member['fullname'] . " (" . $member['member_no'] . ")"); ?>
                            </option>
                        <?php } ?>
                    </select>
                </label>

                <label>
                    Book
                    <select name="book_id" required>
                        <option value="">Select Book</option>
                        <?php while ($book = mysqli_fetch_assoc($books)) { ?>
                            <option value="<?php echo htmlspecialchars($book['id']); ?>">
                                <?php echo htmlspecialchars($book['title'] . " - " . $book['author_name'] . " (" . $book['available_quantity'] . " available)"); ?>
                            </option>
                        <?php } ?>
                    </select>
                </label>

                <button type="submit" name="issue" class="button primary">
                    Issue Book
                </button>
            </form>
        </section>

        <section class="panel" id="requests">
            <div class="page-header">
                <div>
                    <p class="eyebrow">Members</p>
                    <h1>Pending Requests</h1>
                </div>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Book</th>
                            <th>Author</th>
                            <th>Requested On</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($request = mysqli_fetch_assoc($pendingRequests)) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($request['fullname'] . " (" . $request['member_no'] . ")"); ?></td>
                                <td><?php echo htmlspecialchars($request['title']); ?></td>
                                <td><?php echo htmlspecialchars($request['author_name']); ?></td>
                                <td><?php echo htmlspecialchars($request['issue_date']); ?></td>
                                <td><span class="badge pending">Pending</span></td>
                                <td>
                                    <form method="POST">
                                        <input type="hidden" name="request_id" value="<?php echo htmlspecialchars($request['id']); ?>">
                                        <button type="submit" name="approve" class="button primary">Approve</button>
                                    </form>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel" id="borrowed">
            <div class="page-header">
                <div>
                    <p class="eyebrow">Library Activity</p>
                    <h1>Borrowed Books</h1>
                </div>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Book</th>
                            <th>Author</th>
                            <th>Issue Date</th>
                            <th>Due Date</th>
                            <th>Return Date</th>
                            <th>Status</th>
                            <th>Fine</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($borrowed = mysqli_fetch_assoc($borrowedBooks)) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($borrowed['fullname'] . " (" . $borrowed['member_no'] . ")"); ?></td>
                                <td><?php echo htmlspecialchars($borrowed['title']); ?></td>
                                <td><?php echo htmlspecialchars($borrowed['author_name']); ?></td>
                                <td><?php echo htmlspecialchars($borrowed['issue_date']); ?></td>
                                <td><?php echo htmlspecialchars($borrowed['due_date']); ?></td>
                                <td><?php echo htmlspecialchars($borrowed['return_date']); ?></td>
                                <td>
                                    <span class="badge <?php echo strtolower(htmlspecialchars($borrowed['status'])); ?>">
                                        <?php echo htmlspecialchars($borrowed['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($borrowed['fine']); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>
        </div>
    </main>
</body>
</html>
