<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Introduction</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
    // Task 1: Display Text
    echo "<h1>PHP Introduction Assignment</h1>";
    echo "<p>This page is generated using PHP.</p>";

    echo "<hr>";

    // Task 2: PHP Variables
    $student_id = "2024-1030150";
    $studentName = "Geralde, Karl Elmo";
    $course = "BSIT";
    $yearLevel = "2nd Year";

    echo "<p><strong>Id:</strong> $student_id</p>";
    echo "<p><strong>Name:</strong> $studentName</p>";
    echo "<p><strong>Course:</strong> $course</p>";
    echo "<p><strong>Year Level:</strong> $yearLevel</p>";

    echo "<hr>";

    // Task 3: Dynamic Greeting
    echo "<h2>Welcome, $studentName!</h2>";
?>

</body>
</html>