
<?php
require_once __DIR__ . '/db.php';

// Get application ID
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    http_response_code(400);
    exit('Invalid application ID. Please select a valid application.');
}

// Fetch student details
try {
    $stmt = $db->prepare("SELECT * FROM students WHERE id = :id");
    $stmt->execute([':id' => $id]);

    $s = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$s) {
        http_response_code(404);
        exit('Application not found.');
    }

} catch (PDOException $e) {
    http_response_code(500);
    exit('Database error. Please check your database configuration.');
}

// Secure output
function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// Application sections
$sections = [
    'Personal Information' => [
        'Full Name' => 'name',
        'USN' => 'usn',
        'Email Address' => 'email',
        'Phone Number' => 'phone',
        'Date of Birth' => 'dob',
        'Gender' => 'gender'
    ],

    'Academic Information' => [
        'Department' => 'department',
        'Semester' => 'semester',
        'Academic Year' => 'year'
    ],

    'Family Information' => [
        "Father's Name" => 'father',
        "Mother's Name" => 'mother',
        'Guardian Phone' => 'guardian_phone',
        'Category' => 'category'
    ],

    'Address Information' => [
        'Complete Address' => 'address',
        'PIN Code' => 'pincode'
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Application Form - <?= e($s['name'] ?? '') ?></title>

    <link rel="stylesheet" href="style.css">

    <style>
        body {
            background: #f1f5f9;
            padding: 20px;
        }

        .print-controls {
            max-width: 850px;
            margin: 0 auto 20px;
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }

        .application-paper {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
        }

        .paper-header {
            text-align: center;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }

        .paper-header h1 {
            color: #1e3a8a;
            margin-bottom: 8px;
        }

        .paper-header h2 {
            color: #2563eb;
            margin: 8px 0;
        }

        .application-number {
            text-align: right;
            margin-bottom: 25px;
            font-size: 15px;
        }

        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        .details-table th,
        .details-table td {
            border: 1px solid #cbd5e1;
            padding: 12px;
            text-align: left;
        }

        .details-table th {
            background: #eaf1ff;
            color: #1e3a8a;
        }

        .details-table td:first-child {
            width: 35%;
            font-weight: bold;
        }

        .signature {
            display: flex;
            justify-content: space-between;
            margin-top: 80px;
            gap: 30px;
        }

        .signature div {
            width: 40%;
            text-align: center;
            border-top: 1px solid #333;
            padding-top: 10px;
        }

        .paper-footer {
            text-align: center;
            margin-top: 45px;
            color: #64748b;
            font-size: 12px;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .print-controls {
                display: none !important;
            }

            .application-paper {
                max-width: 100%;
                box-shadow: none;
                border-radius: 0;
                padding: 15px;
            }

            .details-table tr {
                page-break-inside: avoid;
            }
        }

        @media (max-width: 600px) {
            .application-paper {
                padding: 15px;
            }

            .print-controls {
                flex-direction: column;
            }

            .signature {
                gap: 20px;
            }
        }
    </style>
</head>

<body>

<div class="print-controls">
    <a href="view.php" class="btn reset">← Back to Applications</a>

    <button onclick="window.print()" class="btn">
        ⬇ Download / Save PDF
    </button>
</div>

<div class="application-paper">

    <div class="paper-header">
        <h1>🎓 STUDENT REGISTRATION</h1>
        <h2>APPLICATION FORM</h2>
        <p>Online Student Registration Portal</p>
    </div>

    <div class="application-number">
        <strong>Application ID:</strong>
        <?= e($s['id']) ?>
    </div>

    <table class="details-table">

        <?php foreach ($sections as $heading => $items): ?>

            <tr>
                <th colspan="2">
                    <?= e($heading) ?>
                </th>
            </tr>

            <?php foreach ($items as $label => $key): ?>

                <tr>
                    <td><?= e($label) ?></td>
                    <td><?= e($s[$key] ?? '') ?></td>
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
