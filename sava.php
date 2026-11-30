
<?php

require_once __DIR__ . '/db.php';

// Allow only POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

// List of all 15 required fields
$fields = [
    'name',
    'usn',
    'email',
    'phone',
    'dob',
    'gender',
    'department',
    'semester',
    'year',
    'father',
    'mother',
    'guardian_phone',
    'category',
    'address',
    'pincode'
];

// Collect form data
$data = [];

foreach ($fields as $field) {
    $data[$field] = trim($_POST[$field] ?? '');

    if ($data[$field] === '') {
        exit('All 15 fields are required. <a href="register.php">Go Back</a>');
    }
}

// Validate input fields
if (
    !preg_match("/^[A-Za-z ]{2,100}$/", $data['name']) ||

    !preg_match("/^[A-Za-z0-9\/-]{1,20}$/", $data['usn']) ||

    !filter_var($data['email'], FILTER_VALIDATE_EMAIL) ||

    !preg_match("/^[0-9]{10}$/", $data['phone']) ||

    !preg_match("/^[0-9]{10}$/", $data['guardian_phone']) ||

    !preg_match("/^[0-9]{6}$/", $data['pincode']) ||

    strlen($data['address']) > 500 ||

    !preg_match("/^[A-Za-z ]{2,100}$/", $data['father']) ||

    !preg_match("/^[A-Za-z ]{2,100}$/", $data['mother']) ||

    !in_array($data['gender'], ['Male', 'Female', 'Other'], true) ||

    !in_array($data['department'], [
        'CSE', 'ISE', 'ECE', 'EEE',
        'Mechanical', 'Civil'
    ], true) ||

    !in_array($data['semester'], [
        '1st Semester',
        '2nd Semester',
        '3rd Semester',
        '4th Semester',
        '5th Semester',
        '6th Semester',
        '7th Semester',
        '8th Semester'
    ], true) ||

    !in_array($data['year'], [
        '2026-2027',
        '2027-2028',
        '2028-2029'
    ], true) ||

    !in_array($data['category'], [
        'General', 'OBC', 'SC', 'ST', 'Other'
    ], true)
) {
    exit('Invalid information entered. <a href="register.php">Go Back</a>');
}

// Validate date of birth
$dob = DateTime::createFromFormat('!Y-m-d', $data['dob']);

if (
    !$dob ||
    $dob->format('Y-m-d') !== $data['dob'] ||
    $dob > new DateTime('today')
) {
    exit('Invalid date of birth. <a href="register.php">Go Back</a>');
}

// Check duplicate USN
try {

    $check = $db->prepare(
        "SELECT id FROM students WHERE usn = ? LIMIT 1"
    );

    $check->execute([$data['usn']]);

    if ($check->fetch()) {
        exit('This USN is already registered. <a href="register.php">Go Back</a>');
    }

    // Insert student registration
    $sql = "INSERT INTO students
    (
        name,
        usn,
        email,
        phone,
        dob,
        gender,
        department,
        semester,
        year,
        father,
        mother,
        guardian_phone,
        category,
        address,
        pincode
    )
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $db->prepare($sql);

    $stmt->execute(array_values($data));

    // Get generated application ID
    $id = $db->lastInsertId();

    if (!$id) {
        throw new Exception('Application ID was not generated.');
    }

    // Redirect to application download page
    header('Location: download.php?id=' . urlencode($id) . '&new=1');
    exit;

} catch (PDOException $e) {

    error_log('Registration Error: ' . $e->getMessage());

    http_response_code(500);

    exit('Unable to save registration. Please check the database configuration and try again.');

} catch (Exception $e) {

    error_log('Registration Error: ' . $e->getMessage());

    http_response_code(500);

    exit('Something went wrong. Please try again.');
}

?>
