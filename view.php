
<?php
require 'db.php';

$students = $db->query(
    "SELECT id,name,usn,email,department,semester,created_at
     FROM students ORDER BY id DESC"
)->fetchAll(PDO::FETCH_ASSOC);

function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Student Applications</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header>
<a href="index.php" class="logo">🎓 Student<span>Portal</span></a>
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
<p>View submitted registration forms.</p>
</section>

<div class="container wide">
<div class="list-heading">
<div>
<h2>Registration Records</h2>
<p>Total Applications: <strong><?= count($students) ?></strong></p>
</div>
<a href="register.php" class="btn">+ New Registration</a>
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
<?php foreach ($students as $s): ?>
<tr>
<td><?= e($s['id']) ?></td>
<td><?= e($s['name']) ?></td>
<td><?= e($s['usn']) ?></td>
<td><?= e($s['email']) ?></td>
<td><?= e($s['department']) ?></td>
<td><?= e($s['semester']) ?></td>
<td>
<a class="small-btn" href="download.php?id=<?= e($s['id']) ?>">View / Download</a>
</td>
</tr>
<?php endforeach; ?>

<?php if (!$students): ?>
<tr><td colspan="7">No student registrations available.</td></tr>
<?php endif; ?>
</tbody>
</table>
</div>
</div>

<footer><p>© 2026 Student Portal</p></footer>
</body>
</html>
  
