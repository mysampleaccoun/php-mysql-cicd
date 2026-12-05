
<?php
require_once 'db.php';

// Create employee table if it does not exist
$pdo->exec("
    CREATE TABLE IF NOT EXISTS employees (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        department VARCHAR(100) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
");

// Insert employee when form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $department = trim($_POST['department'] ?? '');

    if ($name !== '' && $department !== '') {
        $stmt = $pdo->prepare(
            "INSERT INTO employees (name, department) VALUES (?, ?)"
        );
        $stmt->execute([$name, $department]);

        header("Location: index.php");
        exit;
    }
}

// Retrieve employee records
$employees = $pdo->query(
    "SELECT * FROM employees ORDER BY id DESC"
)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            margin: 40px;
        }
        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            max-width: 800px;
            margin: auto;
        }
        input, button {
            padding: 10px;
            margin: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background: #2563eb;
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>PHP MySQL Employee Dashboard</h1>
    <p>Deployed using Jenkins, Docker, ECR, Kubernetes and Helm.</p>

    <h2>Add Employee</h2>

    <form method="POST">
        <input type="text" name="name" placeholder="Employee Name" required>
        <input type="text" name="department" placeholder="Department" required>
        <button type="submit">Add Employee</button>
    </form>

    <h2>Employee Records</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Department</th>
        </tr>

        <?php foreach ($employees as $employee): ?>
        <tr>
            <td><?= htmlspecialchars($employee['id']) ?></td>
            <td><?= htmlspecialchars($employee['name']) ?></td>
            <td><?= htmlspecialchars($employee['department']) ?></td>
        </tr>
        <?php endforeach; ?>

    </table>
</div>

</body>
</html>
