
<?php
$db = new PDO('sqlite:' . __DIR__ . '/registrations.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$db->exec("
CREATE TABLE IF NOT EXISTS students (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    usn TEXT NOT NULL,
    email TEXT NOT NULL,
    phone TEXT NOT NULL,
    dob TEXT NOT NULL,
    gender TEXT NOT NULL,
    department TEXT NOT NULL,
    semester TEXT NOT NULL,
    year TEXT NOT NULL,
    father TEXT NOT NULL,
    mother TEXT NOT NULL,
    guardian_phone TEXT NOT NULL,
    category TEXT NOT NULL,
    address TEXT NOT NULL,
    pincode TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)");
?>
