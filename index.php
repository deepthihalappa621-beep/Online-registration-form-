
<!DOCTYPE html>
<html>
<head>
    <title>Online Student Registration</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h2>RIT Institute of Technology</h2>
    <a href="dashboard.php">View Application Submissions</a>
</header>

<div class="container">

    <h1>Online Registration Form</h1>
    <p>Fill in your details carefully.</p>

    <form id="registrationForm" action="submit.php" method="POST">

        <div class="form-grid">

            <div>
                <label>Student Name</label>
                <input type="text" name="student_name" required>
            </div>

            <div>
                <label>USN</label>
                <input type="text" name="usn" required>
            </div>

            <div>
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div>
                <label>Phone Number</label>
                <input type="tel" name="phone" maxlength="10" required>
            </div>

            <div>
                <label>Gender</label>
                <select name="gender" required>
                    <option value="">Select Gender</option>
                    <option>Male</option>
                    <option>Female</option>
                    <option>Other</option>
                </select>
            </div>

            <div>
                <label>Date of Birth</label>
                <input type="date" name="dob" required>
            </div>

            <div>
                <label>Department</label>
                <select name="department" required>
                    <option value="">Select Department</option>
                    <option>CSE</option>
                    <option>ISE</option>
                    <option>ECE</option>
                    <option>EEE</option>
                    <option>Mechanical</option>
                    <option>Civil</option>
                    <option>AI & ML</option>
                </select>
            </div>

            <div>
                <label>Semester</label>
                <select name="semester" required>
                    <option value="">Select Semester</option>
                    <option>1</option>
                    <option>2</option>
                    <option>3</option>
                    <option>4</option>
                    <option>5</option>
                    <option>6</option>
                    <option>7</option>
                    <option>8</option>
                </select>
            </div>

            <div>
                <label>Academic Year</label>
                <input type="text" name="academic_year"
                       placeholder="2026-27" required>
            </div>

            <div>
                <label>City</label>
                <input type="text" name="city" required>
            </div>

            <div>
                <label>State</label>
                <input type="text" name="state" required>
            </div>

            <div>
                <label>PIN Code</label>
                <input type="text" name="pincode"
                       maxlength="6" required>
            </div>

            <div>
                <label>Parent/Guardian Name</label>
                <input type="text" name="guardian_name" required>
            </div>

            <div>
                <label>Parent Contact Number</label>
                <input type="tel" name="guardian_phone"
                       maxlength="10" required>
            </div>

            <div class="full">
                <label>Address</label>
                <textarea name="address" rows="3" required></textarea>
            </div>

        </div>

        <p id="errorMessage"></p>

        <button type="submit">Submit Application</button>

    </form>

</div>

<footer>
    © 2026 RIT Institute of Technology
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="validation.js"></script>

</body>
</html>
