<?php
include __DIR__ . "/../../includes/auth.php";
include __DIR__ . "/../../configure/db.php";

requireRole(['admin', 'staff']);

$result = mysqli_query(
    $conn,
    "SELECT
        books.id,
        books.title,
        books.isbn,
        books.quantity,
        books.available_quantity,
        books.published_year,
        authors.author_name,
        categories.category_name
     FROM books
     INNER JOIN authors ON authors.id = books.author_id
     INNER JOIN categories ON categories.id = books.category_id
     ORDER BY books.id DESC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Books</title>
    <link rel="stylesheet" href="../../includes/app.css">
</head>
<body>
    <main class="page">
        <section class="panel">
            <div class="page-header">
                <div>
                    <p class="eyebrow">Library</p>
                    <h1>Books List</h1>
                </div>
                <div class="actions">
                    <a class="button primary" href="add.php">Add Book</a>
                    <a class="button secondary" href="../../auth/logout.php">Logout</a>
                </div>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>ISBN</th>
                            <th>Year</th>
                            <th>Quantity</th>
                            <th>Available</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['id']); ?></td>
                                <td><?php echo htmlspecialchars($row['title']); ?></td>
                                <td><?php echo htmlspecialchars($row['author_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['category_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['isbn']); ?></td>
                                <td><?php echo htmlspecialchars($row['published_year']); ?></td>
                                <td><?php echo htmlspecialchars($row['quantity']); ?></td>
                                <td><?php echo htmlspecialchars($row['available_quantity']); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
