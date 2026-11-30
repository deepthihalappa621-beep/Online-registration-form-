
<?php
require_once "config.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Online Student Registration</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f4f7fc;
    color: #202b45;
}

/* Navigation */
nav {
    background: #102c57;
    color: white;
    padding: 20px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}

.logo {
    font-size: 23px;
    font-weight: bold;
}

nav a {
    color: white;
    text-decoration: none;
    margin-left: 22px;
    font-size: 15px;
}

nav a:hover {
    color: #65d6ff;
}

/* Hero section */
.hero {
    min-height: 520px;
    padding: 90px 8%;
    display: flex;
    align-items: center;
    background:
      linear-gradient(90deg, rgba(8,31,68,.95), rgba(8,31,68,.65)),
      url("https://images.unsplash.com/photo-1562774053-701939374585?w=1600")
      center/cover;
    color: white;
}

.hero-content {
    max-width: 650px;
}

.hero h1 {
    font-size: 48px;
    line-height: 1.2;
    margin-bottom: 20px;
}

.hero p {
    font-size: 18px;
    line-height: 1.7;
    margin-bottom: 30px;
}

.btn {
    display: inline-block;
    background: #12b8e8;
    color: #092b50;
    padding: 15px 28px;
    border-radius: 7px;
    text-decoration: none;
    font-weight: bold;
    transition: .3s;
}

.btn:hover {
    background: white;
    transform: translateY(-3px);
}

/* Information */
.section {
    padding: 65px 8%;
    text-align: center;
}

.section h2 {
    font-size: 32px;
    color: #102c57;
    margin-bottom: 15px;
}

.section > p {
    color: #64748b;
    line-height: 1.7;
}

.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 25px;
    margin-top: 40px;
}

.card {
    background: white;
    padding: 30px 22px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,.07);
    transition: .3s;
}

.card:hover {
    transform: translateY(-7px);
}

.card .icon {
    font-size: 38px;
    margin-bottom: 15px;
}

.card h3 {
    color: #102c57;
    margin-bottom: 12px;
}

.card p {
    color: #64748b;
    line-height: 1.6;
}

/* About */
.about {
    background: #e8f3ff;
    padding: 55px 8%;
    text-align: center;
}

.about h2 {
    color: #102c57;
    margin-bottom: 15px;
    font-size: 30px;
}

.about p {
    max-width: 800px;
    margin: auto;
    line-height: 1.8;
    color: #52647d;
}

/* Footer */
footer {
    background: #102c57;
    color: white;
    text-align: center;
    padding: 25px;
    line-height: 1.8;
}

@media(max-width: 600px) {
    nav {
        gap: 15px;
    }

    nav a {
        margin-left: 8px;
        font-size: 13px;
    }

    .hero {
        min-height: 440px;
        padding: 65px 7%;
    }

    .hero h1 {
        font-size: 34px;
    }

    .hero p {
        font-size: 16px;
    }
}
</style>
</head>

<body>

<!-- Navigation -->
<nav>
    <div class="logo">🎓 Student Portal</div>
    <div>
        <a href="index.php">Home</a>
        <a href="#about">About</a>
        <a href="#features">Features</a>
        <a href="registration.php">Register</a>
    </div>
</nav>

<!-- Home -->
<section class="hero">
    <div class="hero-content">
        <h1>Welcome to Online Student Registration</h1>

        <p>
            Start your academic journey with us.
            Complete your student registration online
            through a simple, secure and convenient process.
        </p>

        <a href="registration.php" class="btn">
            Register Now →
        </a>
    </div>
</section>

<!-- Features -->
<section class="section" id="features">
    <h2>Why Choose Online Registration?</h2>
    <p>Everything you need for a simple registration experience.</p>

    <div class="cards">

        <div class="card">
            <div class="icon">📝</div>
            <h3>Easy Registration</h3>
            <p>Submit your student information through an easy online form.</p>
        </div>

        <div class="card">
            <div class="icon">🔒</div>
            <h3>Secure Details</h3>
            <p>Your registration information is processed securely.</p>
        </div>

        <div class="card">
            <div class="icon">⚡</div>
            <h3>Quick Process</h3>
            <p>Save time with a simple and convenient registration process.</p>
        </div>

        <div class="card">
            <div class="icon">📱</div>
            <h3>Mobile Friendly</h3>
            <p>Access the registration website from mobile, tablet or computer.</p>
        </div>

    </div>
</section>

<!-- About -->
<section class="about" id="about">
    <h2>About Student Registration</h2>
    <p>
        Our Online Student Registration System makes it easy
        for students to submit their personal and academic
        details online. Fill in the required information
        and complete your registration conveniently.
    </p>
    <br>
    <a href="registration.php" class="btn">Get Started</a>
</section>

<!-- Footer -->
<footer>
    <h3>Online Student Registration Portal</h3>
    <p>Simple • Secure • Smart</p>
    <p>© 2026 Student Registration System. All Rights Reserved.</p>
</footer>

</body>
</html>
