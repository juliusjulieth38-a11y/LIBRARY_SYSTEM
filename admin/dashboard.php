<?php
include __DIR__ . "/../includes/auth.php";
include __DIR__ . "/../configure/db.php";

requireRole(['admin', 'staff']);

$books = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM books"));
$members = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM members"));
$staff = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users WHERE role = 'staff'"));
$borrowed = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM issue_books WHERE status IN ('Pending', 'Approved', 'Issued')"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="../includes/app.css">
</head>
<body>
    <main class="page">
        <section class="panel">
            <div class="page-header">
                <div>
                    <p class="eyebrow">Library System</p>
                    <h1><?php echo isAdmin() ? "Admin Dashboard" : "Staff Dashboard"; ?></h1>
                </div>
                <a class="button secondary" href="../auth/logout.php">Logout</a>
            </div>

            <div class="stats">
                <div class="stat">
                    <span>Total Books</span>
                    <strong><?php echo htmlspecialchars($books); ?></strong>
                </div>

                <div class="stat">
                    <span>Total Members</span>
                    <strong><?php echo htmlspecialchars($members); ?></strong>
                </div>

                <div class="stat">
                    <span>Borrow Activity</span>
                    <strong><?php echo htmlspecialchars($borrowed); ?></strong>
                </div>

                <?php if (isAdmin()) { ?>
                    <div class="stat">
                        <span>Total Staff</span>
                        <strong><?php echo htmlspecialchars($staff); ?></strong>
                    </div>
                <?php } ?>
            </div>

            <div class="actions">
                <a class="button primary" href="books/index.php">View Books</a>
                <a class="button primary" href="books/add.php">Add Book</a>
                <a class="button primary" href="members/index.php">View Members</a>
                <a class="button primary" href="members/add.php">Register Member</a>
                <a class="button secondary" href="issue_books/issue.php">Issue Book</a>
                <a class="button secondary" href="issue_books/issue.php#requests">Borrow Requests</a>
                <a class="button secondary" href="issue_books/issue.php#borrowed">Borrowed Books</a>
                <?php if (isAdmin()) { ?>
                    <a class="button primary" href="staff/index.php">Manage Staff</a>
                <?php } ?>
            </div>
        </section>
    </main>
</body>
</html>
