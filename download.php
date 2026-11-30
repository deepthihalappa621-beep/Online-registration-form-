
<?php
require_once "config.php";
require_once "vendor/autoload.php";

use Dompdf\Dompdf;
use Dompdf\Options;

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

$html = '
<style>
body {
    font-family: DejaVu Sans, sans-serif;
}
h1 {
    text-align: center;
    color: #17365d;
}
table {
    width: 100%;
    border-collapse: collapse;
}
td {
    border: 1px solid #999;
    padding: 10px;
}
.label {
    font-weight: bold;
    background: #eaf0f8;
    width: 35%;
}
</style>

<h1>RIT Institute of Technology</h1>
<h2 style="text-align:center">Student Application Form</h2>
<p>Application Number: #'.(int)$row["id"].'</p>
<table>';

foreach ($labels as $key => $label) {

    $html .= '<tr>
        <td class="label">'.e($label).'</td>
        <td>'.nl2br(e($row[$key])).'</td>
    </tr>';
}

$html .= '</table>';

$options = new Options();
$options->set('isRemoteEnabled', false);

$pdf = new Dompdf($options);
$pdf->loadHtml($html);
$pdf->setPaper('A4', 'portrait');
$pdf->render();

$pdf->stream(
    "Application_".e($row["usn"]).".pdf",
    ["Attachment" => true]
);
?>
