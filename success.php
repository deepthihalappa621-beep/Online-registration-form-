
<?php
include "config.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("Invalid application number.");
}

$stmt = $conn->prepare("SELECT * FROM applications WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    die("Application not found.");
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Application Confirmation</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Application Submitted Successfully!</h1>

    <p>Thank you for registering.</p>

    <h3>Application Number: #<?= (int)$row['id'] ?></h3>

    <div class="details">

        <?php
        $labels = [
            "student_name" => "Student Name",
            "usn" => "USN",
            "email" => "Email",
            "phone" => "Phone Number",
            "gender" => "Gender",
            "dob" => "Date of Birth",
            "department" => "Department",
            "semester" => "Semester",
            "academic_year" => "Academic Year",
            "address" => "Address",
            "city" => "City",
            "state" => "State",
            "pincode" => "PIN Code",
            "guardian_name" => "Parent Name",
            "guardian_phone" => "Parent Phone"
        ];

        foreach ($labels as $key => $label) {
            echo "<p><strong>" . e($label) . ":</strong> "
                 . e($row[$key]) . "</p>";
        }
        ?>

    </div>

    <a href="download.php?id=<?= (int)$row['id'] ?>">
        <button type="button">Download Application PDF</button>
    </a>

    <br><br>

    <a href="index.php">Back to Registration</a>

</div>

</body>
</html>
