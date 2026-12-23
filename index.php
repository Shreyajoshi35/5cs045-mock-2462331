<?php
require __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $pages = (int)($_POST['pages'] ?? 0);

    if ($title !== '' && $pages > 0) {
        $sql  = "INSERT INTO books (title, pages) VALUES (?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$title, $pages]);

        // Redirect after POST to prevent duplicate entries on page refresh
        header('Location: index.php');
        exit;
    }
}

$stmt  = $pdo->query("SELECT title, pages FROM books");
$books = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Books</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Books</h1>

    <form action="index.php" method="post">
        <label>
            Title: <input type="text" name="title" required>
        </label><br><br>
        <label>
            Pages: <input type="number" name="pages" min="1" required>
        </label><br><br>
        <input type="submit" value="Submit">
    </form>

    <div class="card-container">
        <?php foreach ($books as $book): ?>
            <div class="card">
                <p><strong>Title:</strong> <?= htmlspecialchars($book['title'], ENT_QUOTES, 'UTF-8') ?></p>
                <p><strong>Pages:</strong> <?= htmlspecialchars((string)$book['pages'], ENT_QUOTES, 'UTF-8') ?></p>
            </div>
        <?php endforeach; ?>
    </div>

</body>
</html>
