<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>

    <!-- 👇 Add Google Font + Style here too -->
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
        <h1>Create a New Post</h1>
    </header>

    <div class="container">
        <form action="insert.php" method="post" enctype="multipart/form-data">
            <label>Title:</label>
            <input type="text" name="title" required>

            <label>Content:</label>
            <textarea name="content" rows="5" required></textarea>

            <label>Category:</label>
            <input type="text" name="category" required>

            <label>Upload Image:</label>
            <input type="file" name="image" required>

            <input type="submit" value="Post">
        </form>
        <br><a href="index.php">← Back to Blog</a>
    </div>
</body>
</html>
