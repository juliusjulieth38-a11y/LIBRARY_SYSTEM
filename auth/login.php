<?php
include_once __DIR__ . "/../includes/session_config.php";
include_once __DIR__ . "/../includes/roles.php";

session_start();
include __DIR__ . "/../configure/db.php";

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

$message = "";

if (isset($_SESSION['user_id'], $_SESSION['role'])) {
    redirectToRoleHome($_SESSION['role']);
}

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $query = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_assoc($query);

        if (password_verify($password, $row['password'])) {
            session_regenerate_id(true);

            $_SESSION['user_id'] = $row['id'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['member_id'] = $row['member_id'];

            redirectToRoleHome($row['role']);
        }

        $message = "Wrong password.";
    } else {
        $message = "User not found.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../includes/app.css">
</head>
<body>
    <main class="page">
        <section class="panel form-panel">
            <div class="page-header">
                <div>
                    <p class="eyebrow">Library System</p>
                    <h1>Login</h1>
                </div>
            </div>

            <?php if ($message !== "") { ?>
                <p class="alert"><?php echo htmlspecialchars($message); ?></p>
            <?php } ?>

            <form method="POST" class="form-grid">
                <label>
                    Username
                    <input type="text" name="username" placeholder="Username" required>
                </label>

                <label>
                    Password
                    <input type="password" name="password" placeholder="Password" required>
                </label>

                <button type="submit" name="login" class="button primary">
                    Login
                </button>
            </form>
        </section>
    </main>
</body>
</html>
