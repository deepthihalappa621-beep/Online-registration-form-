
<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

$fields = [
    'name', 'usn', 'email', 'phone', 'dob',
    'gender', 'department', 'semester', 'year',
    'father', 'mother', 'guardian_phone',
    'category', 'address', 'pincode'
];

$data = [];

foreach ($fields as $field) {
    $data[$field] = trim($_POST[$field] ?? '');
    if ($data[$field] === '') {
        exit('All 15 fields are required. <a href="register.php">Go back</a>');
    }
}

if (
    !preg_match('/^[A-Za-z ]{2,100}$/', $data['name']) ||
    !filter_var($data['email'], FILTER_VALIDATE_EMAIL) ||
    !preg_match('/^[0-9]{10}$/', $data['phone']) ||
    !preg_match('/^[0-9]{10}$/', $data['guardian_phone']) ||
    !preg_match('/^[0-9]{6}$/', $data['pincode']) ||
    strlen($data['usn']) > 20 ||
    strlen($data['address']) > 500 ||
    !in_array($data['gender'], ['Male','Female','Other'], true) ||
    !in_array($data['department'], ['CSE','ISE','ECE','EEE','Mechanical','Civil'], true) ||
    !in_array($data['semester'], [
        '1st Semester','2nd Semester','3rd Semester','4th Semester',
        '5th Semester','6th Semester','7th Semester','8th Semester'
    ], true) ||
    !in_array($data['year'], ['2026-2027','2027-2028','2028-2029'], true) ||
    !in_array($data['category'], ['General','OBC','SC','ST','Other'], true)
) {
    exit('Invalid information. <a href="register.php">Go back</a>');
}

$dob = DateTime::createFromFormat('Y-m-d', $data['dob']);
if (!$dob || $dob->format('Y-m-d') !== $data['dob'] ||
    $dob > new DateTime('today')) {
    exit('Invalid date of birth. <a href="register.php">Go back</a>');
}

$sql = "INSERT INTO students
(name,usn,email,phone,dob,gender,department,semester,year,
father,mother,guardian_phone,category,address,pincode)
VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

$stmt = $db->prepare($sql);
$stmt->execute(array_values($data));

$id = $db->lastInsertId();

header("Location: download.php?id=" . $id . "&new=1");
exit;
?>
