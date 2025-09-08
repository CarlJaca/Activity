<?php
require_once 'database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $position = trim($_POST['position']);
    $salary = floatval($_POST['salary']);

    if ($name && $position && $salary > 0) {
        $stmt = $conn->prepare("INSERT INTO employees (name, position, salary) VALUES (?, ?, ?)");
        $stmt->bind_param("ssd", $name, $position, $salary);
        $stmt->execute();

        header("Location: index.php?message=Employee added successfully");
        exit;
    } else {
        echo "Please fill all fields correctly.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Employee</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container py-4">

<h2>Add New Employee</h2>

<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST">
    <div class="mb-3">
        <label>Name:</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Position:</label>
        <input type="text" name="position" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Salary (₱):</label>
        <input type="number" name="salary" class="form-control" step="0.01" required>
    </div>
    <button type="submit" class="btn btn-success">Add Employee</button>
    <a href="index.php" class="btn btn-secondary">Go Back</a>
</form>

</body>
</html>
