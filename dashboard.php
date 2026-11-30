
<?php
include "config.php";

$result = $conn->query(
    "SELECT id, student_name, usn, email,
     department, semester, created_at
     FROM applications ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Application Submissions</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Application Submissions</h1>

    <p>Total Applications: <?= $result->num_rows ?></p>

    <div class="table-container">

    <table>

        <tr>
            <th>ID</th>
            <th>Student Name</th>
            <th>USN</th>
            <th>Email</th>
            <th>Department</th>
            <th>Semester</th>
            <th>Action</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>

        <tr>

            <td><?= (int)$row['id'] ?></td>

            <td><?= htmlspecialchars($row['student_name']) ?></td>

            <td><?= htmlspecialchars($row['usn']) ?></td>

            <td><?= htmlspecialchars($row['email']) ?></td>

            <td><?= htmlspecialchars($row['department']) ?></td>

            <td><?= (int)$row['semester'] ?></td>

            <td>
                <a href="view.php?id=<?= (int)$row['id'] ?>">
                    View
                </a>

                |

                <a href="download.php?id=<?= (int)$row['id'] ?>">
                    Download PDF
                </a>
            </td>

        </tr>

        <?php } ?>

    </table>

    </div>

    <br>

    <a href="index.php">Back to Registration</a>

</div>

</body>
</html>
