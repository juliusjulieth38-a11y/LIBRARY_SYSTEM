<?php
include __DIR__ . "/../../includes/auth.php";
include __DIR__ . "/../../configure/db.php";

requireRole(['admin', 'staff']);

$message = "";

if (isset($_POST['save'])) {
    $memberNo = trim($_POST['member_no']);
    $fullname = trim($_POST['fullname']);
    $gender = trim($_POST['gender']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $usernameStmt = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ? LIMIT 1");
    mysqli_stmt_bind_param($usernameStmt, "s", $username);
    mysqli_stmt_execute($usernameStmt);
    $usernameResult = mysqli_stmt_get_result($usernameStmt);

    if (mysqli_num_rows($usernameResult) > 0) {
        $message = "Login username already exists.";
    } else {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO members (member_no, fullname, gender, phone, email, address)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "ssssss", $memberNo, $fullname, $gender, $phone, $email, $address);
        mysqli_stmt_execute($stmt);
        $memberId = mysqli_insert_id($conn);

        $userStmt = mysqli_prepare(
            $conn,
            "INSERT INTO users (member_id, fullname, username, email, password, role)
             VALUES (?, ?, ?, ?, ?, 'member')"
        );
        mysqli_stmt_bind_param($userStmt, "issss", $memberId, $fullname, $username, $email, $passwordHash);
        mysqli_stmt_execute($userStmt);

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
    <title>Add Member</title>
    <link rel="stylesheet" href="../../includes/app.css">
</head>
<body>
    <main class="page">
        <section class="panel form-panel">
            <div class="page-header">
                <div>
                    <p class="eyebrow">Members</p>
                    <h1>Add Member</h1>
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
                    Member Number
                    <input type="text" name="member_no" placeholder="Member Number" required>
                </label>

                <label>
                    Full Name
                    <input type="text" name="fullname" placeholder="Full Name" required>
                </label>

                <label>
                    Gender
                    <select name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </label>

                <label>
                    Phone
                    <input type="text" name="phone" placeholder="Phone">
                </label>

                <label>
                    Email
                    <input type="email" name="email" placeholder="Email Address">
                </label>

                <label>
                    Address
                    <input type="text" name="address" placeholder="Address">
                </label>

                <label>
                    Login Username
                    <input type="text" name="username" placeholder="Login Username" required>
                </label>

                <label>
                    Login Password
                    <input type="password" name="password" placeholder="Login Password" required>
                </label>

                <button type="submit" name="save" class="button primary">
                    Save Member
                </button>
            </form>
        </section>
    </main>
</body>
</html>
