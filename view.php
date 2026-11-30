
<?php
include "config.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("Invalid application ID.");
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
    <title>Student Application Details</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Student Application Details</h1>

    <div class="details">

        <?php
        foreach ($row as $key => $value) {

            if ($key == "created_at") {
                $label = "Submitted Date";
            } else {
                $label = ucwords(str_replace("_", " ", $key));
            }

            echo "<p><strong>" . e($label) . ":</strong> "
                 . e($value) . "</p>";
        }
        ?>

    </div>

    <a href="download.php?id=<?= (int)$row['id'] ?>">
        <button type="button">Download PDF</button>
    </a>

    <br><br>

    <a href="dashboard.php">Back to Applications</a>

</div>

</body>
</html>
