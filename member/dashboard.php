<?php
include __DIR__ . "/../includes/auth.php";

requireRole('member');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Dashboard</title>
    <link rel="stylesheet" href="../includes/app.css">
</head>
<body>
    <main class="page">
        <section class="panel">
            <div class="page-header">
                <div>
                    <p class="eyebrow">Member Area</p>
                    <h1>Dashboard</h1>
                </div>
                <a class="button secondary" href="../auth/logout.php">Logout</a>
            </div>

            <div class="actions">
                <a class="button primary" href="books.php">View Books</a>
                <a class="button secondary" href="requests.php">My Requests</a>
            </div>
        </section>
    </main>
</body>
</html>
