<?php include "database.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Blog Home</title>

    <!-- 👇 Add this block inside <head> -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>

    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>My BlogApp</h1>
    </header>

    <div class="container">
        <a href="create.php">+ Create New Post</a><br><br>

        <?php
        $result = $conn->query("SELECT * FROM posts ORDER BY created_at DESC");
        while ($row = $result->fetch_assoc()):
        ?>
            <div class="post">
                <h2><?= htmlspecialchars($row['title']) ?></h2>
                <small>
                    <strong>Category:</strong> <?= htmlspecialchars($row['category']) ?> |
                    <strong>Date:</strong> <?= $row['created_at'] ?>
                </small>
                <?php if (!empty($row['image'])): ?>
                    <img src="uploads/<?= htmlspecialchars($row['image']) ?>" alt="Post Image">
                <?php endif; ?>
                <p><?= nl2br(htmlspecialchars($row['content'])) ?></p>
            </div>
        <?php endwhile; ?>
    </div>
</body>
</html>
