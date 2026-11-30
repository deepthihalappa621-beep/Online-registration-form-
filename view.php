
<?php
require_once __DIR__ . '/db.php';

try {
    $stmt = $db->query("
        SELECT id, name, usn, email, department, semester, created_at
        FROM students
        ORDER BY id DESC
    ");

    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database Error: " . htmlspecialchars($e->getMessage()));
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>View Student Applications</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <a href="index.php" class="logo">
        🎓 Student<span>Portal</span>
    </a>

    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="register.php">Registration</a>
        <a class="active" href="view.php">View Forms</a>
    </nav>
</header>

<section class="page-banner">
    <span class="tag">APPLICATION MANAGEMENT</span>
    <h1>Student Applications</h1>
    <p>View and download submitted student registration forms.</p>
</section>

<div class="container wide">

    <div class="list-heading">
        <div>
            <h2>Registration Records</h2>
            <p>Total Applications:
                <strong><?= count($students) ?></strong>
            </p>
        </div>

        <a href="register.php" class="btn">
            + New Registration
        </a>
    </div>

    <div class="table-wrap">

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Student Name</th>
                    <th>USN</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th>Semester</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($students)): ?>

                    <?php foreach ($students as $s): ?>

                    <tr>
                        <td><?= e($s['id']) ?></td>

                        <td><?= e($s['name']) ?></td>

                        <td><?= e($s['usn']) ?></td>

                        <td><?= e($s['email']) ?></td>

                        <td><?= e($s['department']) ?></td>

                        <td><?= e($s['semester']) ?></td>

                        <td>
                            <a class="small-btn"
                               href="download.php?id=<?= (int)$s['id'] ?>">
                               View / Download
                            </a>
                        </td>
                    </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7" style="text-align:center">
                            No student registrations found.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

    <a href="index.php" class="back">← Back to Home</a>

</div>

<footer>
    <h3>🎓 Student Portal</h3>
    <p>© 2026 All Rights Reserved.</p>
</footer>

</body>
</html>
