<?php
include __DIR__ . "/../../includes/auth.php";
include __DIR__ . "/../../configure/db.php";

requireRole(['admin', 'staff']);

$message = "";

function findOrCreateAuthor($conn, $authorName)
{
    $stmt = mysqli_prepare($conn, "SELECT id FROM authors WHERE author_name = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $authorName);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        return $row['id'];
    }

    $stmt = mysqli_prepare($conn, "INSERT INTO authors (author_name) VALUES (?)");
    mysqli_stmt_bind_param($stmt, "s", $authorName);
    mysqli_stmt_execute($stmt);

    return mysqli_insert_id($conn);
}

function findOrCreateCategory($conn, $categoryName)
{
    $stmt = mysqli_prepare($conn, "SELECT id FROM categories WHERE category_name = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $categoryName);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        return $row['id'];
    }

    $stmt = mysqli_prepare($conn, "INSERT INTO categories (category_name) VALUES (?)");
    mysqli_stmt_bind_param($stmt, "s", $categoryName);
    mysqli_stmt_execute($stmt);

    return mysqli_insert_id($conn);
}

if (isset($_POST['save'])) {
    $title = trim($_POST['title']);
    $isbn = trim($_POST['isbn']);
    $authorName = trim($_POST['author_name']);
    $categoryName = trim($_POST['category_name']);
    $quantity = (int) $_POST['quantity'];
    $publishedYear = trim($_POST['published_year']);
    $publishedYear = $publishedYear === "" ? null : (int) $publishedYear;

    if ($title === "" || $authorName === "" || $categoryName === "" || $quantity < 1) {
        $message = "Please fill all required fields correctly.";
    } else {
        $authorId = findOrCreateAuthor($conn, $authorName);
        $categoryId = findOrCreateCategory($conn, $categoryName);

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO books
                (title, isbn, author_id, category_id, quantity, available_quantity, published_year)
             VALUES
                (?, ?, ?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param(
            $stmt,
            "ssiiiii",
            $title,
            $isbn,
            $authorId,
            $categoryId,
            $quantity,
            $quantity,
            $publishedYear
        );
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
    <title>Add Book</title>
    <link rel="stylesheet" href="../../includes/app.css">
</head>
<body>
    <main class="page">
        <section class="panel form-panel">
            <div class="page-header">
                <div>
                    <p class="eyebrow">Books</p>
                    <h1>Add Book</h1>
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
                    Book Title
                    <input type="text" name="title" placeholder="Book Title" required>
                </label>

                <label>
                    ISBN
                    <input type="text" name="isbn" placeholder="ISBN">
                </label>

                <label>
                    Author
                    <input type="text" name="author_name" placeholder="Author Name" required>
                </label>

                <label>
                    Category
                    <input type="text" name="category_name" placeholder="Category Name" required>
                </label>

                <label>
                    Quantity
                    <input type="number" name="quantity" min="1" placeholder="Quantity" required>
                </label>

                <label>
                    Published Year
                    <input type="number" name="published_year" min="1000" max="9999" placeholder="Published Year">
                </label>

                <button type="submit" name="save" class="button primary">
                    Save Book
                </button>
            </form>
        </section>
    </main>
</body>
</html>
