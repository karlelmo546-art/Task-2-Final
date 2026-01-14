<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
$errors = [];
$data = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    function clean($value) {
        return htmlspecialchars(trim($value));
    }

    // Validation
    if (empty($_POST["fullname"])) $errors[] = "Full Name is required.";
    else $data["fullname"] = clean($_POST["fullname"]);

    if (empty($_POST["email"]) || !filter_var($_POST["email"], FILTER_VALIDATE_EMAIL))
        $errors[] = "Valid Email is required.";
    else $data["email"] = clean($_POST["email"]);

    if (empty($_POST["age"]) || $_POST["age"] <= 0)
        $errors[] = "Age must be a positive number.";
    else $data["age"] = clean($_POST["age"]);

    if (empty($_POST["gender"])) $errors[] = "Gender is required.";
    else $data["gender"] = clean($_POST["gender"]);

    if (empty($_POST["course"])) $errors[] = "Course is required.";
    else $data["course"] = clean($_POST["course"]);

    if (empty($_POST["contact"]) || !ctype_digit($_POST["contact"]))
        $errors[] = "Contact number must contain digits only.";
    else $data["contact"] = clean($_POST["contact"]);

    if (empty($_POST["address"])) $errors[] = "Address is required.";
    else $data["address"] = clean($_POST["address"]);
}
?>

<h1>Student Registration Form</h1>

<form method="post" action="">
    <input type="text" name="fullname" placeholder="Full Name"><br>
    <input type="email" name="email" placeholder="Email Address"><br>
    <input type="number" name="age" placeholder="Age"><br>

    <!-- FIXED GENDER ALIGNMENT -->
    <div class="gender-group">
    <p>Gender:</p>

    <label class="gender-option">
        <input type="radio" name="gender" value="Male"> Male
    </label>

    <label class="gender-option">
        <input type="radio" name="gender" value="Female"> Female
    </label>

    <label class="gender-option">
        <input type="radio" name="gender" value="Other"> Other
    </label>
</div>

    <select name="course">
        <option value="">Select Course</option>
        <option value="BSIT">BSIT</option>
        <option value="BSE">BSE</option>
        <option value="BSBA">BSBA</option>
    </select><br>

    <input type="text" name="contact" placeholder="Contact Number"><br>
    <textarea name="address" placeholder="Address"></textarea><br>

    <button type="submit">Submit</button>
</form>

<hr>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!empty($errors)) {
        echo "<h3>Error(s):</h3>";
        foreach ($errors as $error) {
            echo "<p>$error</p>";
        }
    } else {
        echo "<h2>Form Submitted</h2>";
        foreach ($data as $key => $value) {
            echo "<p><strong>" . ucfirst($key) . ":</strong> $value</p>";
        }
    }
}
?>

</body>
</html>