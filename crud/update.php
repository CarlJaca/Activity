<?php
require_once 'database.php';

$id = $_GET['id'] ?? 0;
$result = $conn->query("SELECT * FROM employees WHERE id=$id");
$employee = $result->fetch_assoc();

if (!$employee) {
    die("Employee not found.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $position = trim($_POST['position']);
    $salary = floatval($_POST['salary']);

    if ($name && $position && $salary > 0) {
        $stmt = $conn->prepare("UPDATE employees SET name=?, position=?, salary=? WHERE id=?");
        $stmt->bind_param("ssdi", $name, $position, $salary, $id);
        $stmt->execute();
        header("Location: index.php?message=Employee updated successfully");
        exit;
    } else {
        $error = "Please fill all fields correctly.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Employee</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container py-4">

<h2>Edit Employee</h2>

<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST">
    <div class="mb-3">
        <label>Name:</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($employee['name']) ?>" required>
    </div>
    <div class="mb-3">
        <label>Position:</label>
        <input type="text" name="position" class="form-control" value="<?= htmlspecialchars($employee['position']) ?>" required>
    </div>
    <div class="mb-3">
        <label>Salary (₱):</label>
        <input type="number" name="salary" class="form-control" step="0.01" value="<?= $employee['salary'] ?>" required>
    </div>
    <button type="submit" class="btn btn-warning">Update Employee</button>
    <a href="index.php" class="btn btn-secondary">Cancel</a>
</form>

</body>
</html>
