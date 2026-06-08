<?php
include __DIR__ . "/../../includes/auth.php";
include __DIR__ . "/../../configure/db.php";

requireRole('admin');

$staff = mysqli_query(
    $conn,
    "SELECT id, fullname, username, email, created_at
     FROM users
     WHERE role = 'staff'
     ORDER BY id DESC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff</title>
    <link rel="stylesheet" href="../../includes/app.css">
</head>
<body>
    <main class="page">
        <section class="panel">
            <div class="page-header">
                <div>
                    <p class="eyebrow">Admin</p>
                    <h1>Staff List</h1>
                </div>
                <div class="actions">
                    <a class="button secondary" href="../dashboard.php">Back</a>
                    <a class="button primary" href="add.php">Register Staff</a>
                    <a class="button secondary" href="../../auth/logout.php">Logout</a>
                </div>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($staff)) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['id']); ?></td>
                                <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                                <td><?php echo htmlspecialchars($row['username']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
