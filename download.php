
<?php
require 'db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(400);
    exit('Invalid application ID.');
}

$stmt = $db->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$s = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$s) {
    http_response_code(404);
    exit('Application not found.');
}

function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Application Form - <?= e($s['name']) ?></title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="print-controls">
<a href="view.php" class="btn reset">← Back</a>
<button onclick="window.print()" class="btn">⬇ Download / Save PDF</button>
</div>

<div class="application-paper">
<div class="paper-header">
<h1>🎓 STUDENT REGISTRATION</h1>
<h2>APPLICATION FORM</h2>
<p>Online Student Registration Portal</p>
</div>

<div class="application-number">
<strong>Application ID:</strong> <?= e($s['id']) ?>
</div>

<h3>Personal Information</h3>
<table class="details-table">
<?php
$sections = [
'Personal Information' => [
'Full Name'=>'name',
'USN'=>'usn',
'Email Address'=>'email',
'Phone Number'=>'phone',
'Date of Birth'=>'dob',
'Gender'=>'gender'
],
'Academic Information' => [
'Department'=>'department',
'Semester'=>'semester',
'Academic Year'=>'year'
],
'Family Information' => [
"Father's Name"=>'father',
"Mother's Name"=>'mother',
'Guardian Phone'=>'guardian_phone',
'Category'=>'category'
],
'Address Information' => [
'Complete Address'=>'address',
'PIN Code'=>'pincode'
]
];

foreach ($sections as $heading => $items):
?>
<tr><th colspan="2"><?= e($heading) ?></th></tr>
<?php foreach ($items as $label => $key): ?>
<tr>
<td><?= e($label) ?></td>
<td><?= e($s[$key]) ?></td>
</tr>
<?php endforeach; ?>
<?php endforeach; ?>
</table>

<div class="signature">
<div>Student Signature</div>
<div>Authorized Signature</div>
</div>

<p class="paper-footer">
Generated from Online Student Registration Portal
</p>
</div>

</body>
</html>
