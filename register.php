
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Student Registration</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header>
<a href="index.php" class="logo">🎓 Student<span>Portal</span></a>
<nav>
<a href="index.php">Home</a>
<a href="about.php">About</a>
<a class="active" href="register.php">Registration</a>
<a href="view.php">View Forms</a>
</nav>
</header>

<section class="page-banner">
<span class="tag">STUDENT APPLICATION</span>
<h1>Registration Form</h1>
<p>Fill in all 15 fields to complete your application.</p>
</section>

<div class="container">
<form action="save.php" method="POST" id="registrationForm">

<h3>01. Personal Information</h3>

<div class="form-grid">

<div>
<label>Full Name *</label>
<input name="name" required pattern="[A-Za-z ]{2,100}" maxlength="100" placeholder="Enter full name">
</div>

<div>
<label>USN *</label>
<input name="usn" required maxlength="20" placeholder="Enter USN">
</div>

<div>
<label>Email Address *</label>
<input type="email" name="email" required placeholder="example@gmail.com">
</div>

<div>
<label>Phone Number *</label>
<input type="tel" name="phone" required pattern="[0-9]{10}" maxlength="10" placeholder="10 digit number">
</div>

<div>
<label>Date of Birth *</label>
<input type="date" name="dob" required>
</div>

<div>
<label>Gender *</label>
<select name="gender" required>
<option value="">Select Gender</option>
<option>Male</option>
<option>Female</option>
<option>Other</option>
</select>
</div>

<div>
<label>Department *</label>
<select name="department" required>
<option value="">Select Department</option>
<option>CSE</option>
<option>ISE</option>
<option>ECE</option>
<option>EEE</option>
<option>Mechanical</option>
<option>Civil</option>
</select>
</div>

<div>
<label>Semester *</label>
<select name="semester" required>
<option value="">Select Semester</option>
<option>1st Semester</option>
<option>2nd Semester</option>
<option>3rd Semester</option>
<option>4th Semester</option>
<option>5th Semester</option>
<option>6th Semester</option>
<option>7th Semester</option>
<option>8th Semester</option>
</select>
</div>

<div>
<label>Academic Year *</label>
<select name="year" required>
<option value="">Select Academic Year</option>
<option>2026-2027</option>
<option>2027-2028</option>
<option>2028-2029</option>
</select>
</div>

</div>

<h3>02. Family Information</h3>

<div class="form-grid">

<div>
<label>Father's Name *</label>
<input name="father" required placeholder="Father's name">
</div>

<div>
<label>Mother's Name *</label>
<input name="mother" required placeholder="Mother's name">
</div>

<div>
<label>Guardian Phone Number *</label>
<input name="guardian_phone" required pattern="[0-9]{10}" maxlength="10" placeholder="10 digit number">
</div>

<div>
<label>Category *</label>
<select name="category" required>
<option value="">Select Category</option>
<option>General</option>
<option>OBC</option>
<option>SC</option>
<option>ST</option>
<option>Other</option>
</select>
</div>

</div>

<h3>03. Address Information</h3>

<div class="form-grid">

<div class="full">
<label>Complete Address *</label>
<textarea name="address" required maxlength="500" placeholder="Enter your complete address"></textarea>
</div>

<div>
<label>PIN Code *</label>
<input name="pincode" required pattern="[0-9]{6}" maxlength="6" placeholder="6 digit PIN code">
</div>

</div>

<div class="form-actions">
<button type="reset" class="btn reset">Clear Form</button>
<button type="submit" class="btn">Submit Application →</button>
</div>

</form>
</div>

<footer>
<p>© 2026 Student Portal</p>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="script.js"></script>
</body>
</html>
