<?php
include __DIR__ . "/../../includes/auth.php";
include __DIR__ . "/../../configure/db.php";

requireRole('admin');

$message = "";

if (isset($_POST['save'])) {
    $fullname = trim($_POST['fullname']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $checkStmt = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ? LIMIT 1");
    mysqli_stmt_bind_param($checkStmt, "s", $username);
    mysqli_stmt_execute($checkStmt);
    $existing = mysqli_stmt_get_result($checkStmt);

    if (mysqli_num_rows($existing) > 0) {
        $message = "Username already exists.";
    } else {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO users (fullname, username, email, password, role)
             VALUES (?, ?, ?, ?, 'staff')"
        );
        mysqli_stmt_bind_param($stmt, "ssss", $fullname, $username, $email, $passwordHash);
        mysqli_stmt_execute($stmt);

        header("Location: index.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Staff</title>
    <link rel="stylesheet" href="../../includes/app.css">
</head>
<body>
    <main class="page">
        <section class="panel form-panel">
            <div class="page-header">
                <div>
                    <p class="eyebrow">Admin</p>
                    <h1>Register Staff</h1>
                </div>
                <div class="actions">
                    <a class="button secondary" href="index.php">Back</a>
                    <a class="button secondary" href="../../auth/logout.php">Logout</a>
                </div>
            </div>

            <?php if ($message !== "") { ?>
                <p class="alert"><?php echo htmlspecialchars($message); ?></p>
            <?php } ?>

            <form method="POST" class="form-grid">
                <label>
                    Full Name
                    <input type="text" name="fullname" placeholder="Full Name" required>
                </label>

                <label>
                    Username
                    <input type="text" name="username" placeholder="Username" required>
                </label>

                <label>
                    Email
                    <input type="email" name="email" placeholder="Email Address">
                </label>

                <label>
                    Password
                    <input type="password" name="password" placeholder="Password" required>
                </label>

                <button type="submit" name="save" class="button primary">
                    Save Staff
                </button>
            </form>
        </section>
    </main>
</body>
</html>
