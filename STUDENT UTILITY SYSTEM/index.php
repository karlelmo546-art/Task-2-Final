<!DOCTYPE html>
<html>
<head>
    <title>Student Utility System</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6ff;
            text-align: center;
        }
        form {
            background: #fff;
            width: 400px;
            margin: auto;
            padding: 20px;
            border-radius: 10px;
        }
        input {
            width: 90%;
            padding: 8px;
            margin: 5px 0;
        }
        button {
            padding: 8px 15px;
        }
        .error {
            color: red;
        }
    </style>
</head>
<body>

<h1>Student Utility System</h1>

<?php
// ---------- FUNCTIONS ----------
function clean($data) {
    return htmlspecialchars(trim($data));
}

function computeAverage($midterm, $final) {
    return ($midterm + $final) / 2;
}

function getEquivalent($avg) {
    if ($avg >= 90) return "1.00";
    elseif ($avg >= 85) return "1.25";
    elseif ($avg >= 80) return "1.50";
    elseif ($avg >= 75) return "2.00";
    elseif ($avg >= 60) return "3.00";
    else return "5.00";
}

function getRemark($avg) {
    if ($avg >= 75) return "PASSED";
    elseif ($avg >= 60) return "INCOMPLETE";
    else return "FAILED";
}

// ---------- VALIDATION ----------
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_id = clean($_POST["student_id"]);
    $name = clean($_POST["name"]);
    $section = clean($_POST["section"]);
    $subject = clean($_POST["subject"]);
    $midterm = clean($_POST["midterm"]);
    $final = clean($_POST["final"]);

    if (empty($student_id)) $errors[] = "Student ID is required";
    if (empty($name)) $errors[] = "Name is required";
    if (empty($section)) $errors[] = "Section is required";
    if (empty($subject)) $errors[] = "Subject is required";

    if ($midterm < 0 || $midterm > 100) $errors[] = "Midterm must be 0–100";
    if ($final < 0 || $final > 100) $errors[] = "Final must be 0–100";

    if (empty($errors)) {
        $average = computeAverage($midterm, $final);
        $equivalent = getEquivalent($average);
        $remark = getRemark($average);
    }
}
?>

<form method="post">
    <input type="text" name="student_id" placeholder="Student ID"><br>
    <input type="text" name="name" placeholder="Student Name"><br>
    <input type="text" name="section" placeholder="Section"><br>
    <input type="text" name="subject" placeholder="Subject"><br>
    <input type="number" name="midterm" placeholder="Midterm Grade"><br>
    <input type="number" name="final" placeholder="Final Grade"><br>
    <button type="submit">Compute</button>
</form>

<hr>

<?php
// ---------- OUTPUT ----------
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!empty($errors)) {
        echo "<div class='error'>";
        foreach ($errors as $e) echo "<p>$e</p>";
        echo "</div>";
    } else {
        echo "<h2>Student Information</h2>";
        echo "<p>ID: $student_id</p>";
        echo "<p>Name: $name</p>";
        echo "<p>Section: $section</p>";
        echo "<p>Subject: $subject</p>";

        echo "<hr>";
        echo "<p>Midterm Grade: $midterm</p>";
        echo "<p>Final Grade: $final</p>";
        echo "<p><strong>Average:</strong> $average</p>";
        echo "<p><strong>Equivalent:</strong> $equivalent</p>";
        echo "<p><strong>Remark:</strong> $remark</p>";
    }
}
?>

</body>
</html>