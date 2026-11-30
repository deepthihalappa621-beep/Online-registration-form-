
<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    die("Invalid request.");
}

$fields = [
    "student_name", "usn", "email", "phone", "gender",
    "dob", "department", "semester", "academic_year",
    "address", "city", "state", "pincode",
    "guardian_name", "guardian_phone"
];

$data = [];

foreach ($fields as $field) {
    $data[$field] = trim($_POST[$field] ?? "");

    if ($data[$field] === "") {
        die("All fields are required. <a href='index.php'>Go back</a>");
    }
}

if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
    die("Invalid email address.");
}

if (!preg_match('/^[6-9][0-9]{9}$/', $data["phone"]) ||
    !preg_match('/^[6-9][0-9]{9}$/', $data["guardian_phone"])) {
    die("Invalid mobile number.");
}

if (!preg_match('/^[0-9]{6}$/', $data["pincode"])) {
    die("Invalid PIN code.");
}

if (!preg_match('/^[A-Za-z0-9-]{5,30}$/', $data["usn"])) {
    die("Invalid USN.");
}

if (!filter_var($data["semester"], FILTER_VALIDATE_INT) ||
    $data["semester"] < 1 || $data["semester"] > 8) {
    die("Invalid semester.");
}

$dob = DateTime::createFromFormat('Y-m-d', $data["dob"]);

if (!$dob || $dob->format('Y-m-d') !== $data["dob"] ||
    $dob >= new DateTime('today')) {
    die("Invalid date of birth.");
}

$sql = "INSERT INTO applications
(student_name, usn, email, phone, gender, dob,
department, semester, academic_year, address,
city, state, pincode, guardian_name, guardian_phone)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "sssssssiissssss",
    $data["student_name"],
    $data["usn"],
    $data["email"],
    $data["phone"],
    $data["gender"],
    $data["dob"],
    $data["department"],
    $data["semester"],
    $data["academic_year"],
    $data["address"],
    $data["city"],
    $data["state"],
    $data["pincode"],
    $data["guardian_name"],
    $data["guardian_phone"]
);

if ($stmt->execute()) {

    $application_id = $conn->insert_id;

    header("Location: success.php?id=" . $application_id);
    exit();

} else {

    if ($conn->errno == 1062) {
        die("This USN is already registered.");
    }

    die("Application submission failed.");
}

$stmt->close();
$conn->close();
?>
