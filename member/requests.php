<?php
include __DIR__ . "/../includes/auth.php";
include __DIR__ . "/../configure/db.php";

requireRole('member');

$memberId = (int) $_SESSION['member_id'];
$requestsStmt = mysqli_prepare(
    $conn,
    "SELECT issue_books.id, issue_books.issue_date, issue_books.due_date, issue_books.status,
            books.title, authors.author_name
     FROM issue_books
     INNER JOIN books ON books.id = issue_books.book_id
     INNER JOIN authors ON authors.id = books.author_id
     WHERE issue_books.member_id = ?
     ORDER BY issue_books.id DESC"
);
mysqli_stmt_bind_param($requestsStmt, "i", $memberId);
mysqli_stmt_execute($requestsStmt);
$requests = mysqli_stmt_get_result($requestsStmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Requests</title>
    <link rel="stylesheet" href="../includes/app.css">
</head>
<body>
    <main class="page">
        <section class="panel">
            <div class="page-header">
                <div>
                    <p class="eyebrow">Member Area</p>
                    <h1>My Requests</h1>
                </div>
                <div class="actions">
                    <a class="button secondary" href="dashboard.php">Back</a>
                    <a class="button secondary" href="../auth/logout.php">Logout</a>
                </div>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>Author</th>
                            <th>Issue Date</th>
                            <th>Due Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($request = mysqli_fetch_assoc($requests)) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($request['title']); ?></td>
                                <td><?php echo htmlspecialchars($request['author_name']); ?></td>
                                <td><?php echo htmlspecialchars($request['issue_date']); ?></td>
                                <td><?php echo htmlspecialchars($request['due_date']); ?></td>
                                <td>
                                    <span class="badge <?php echo strtolower(htmlspecialchars($request['status'])); ?>">
                                        <?php echo htmlspecialchars($request['status']); ?>
                                    </span>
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
