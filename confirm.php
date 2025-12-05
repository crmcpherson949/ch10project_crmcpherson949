<!--
    Name: Christopher McPherson
    Date: December 5, 2025
    File: confirm.php
    Purpose: Processes submitted form data, validates input, and displays results.
-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Confirmation</title>
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>

<h1>Building a Dynamic Form with PHP</h1>
<p><strong>Name:</strong> Christopher McPherson</p>
<p><strong>Date:</strong> December 5, 2025</p>

<?php
// 1. Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 2. Store submitted values
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $message = trim($_POST["message"]);

    // 3. Sanitize the email
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);

    // 4. Validate inputs
    if (empty($name) || empty($email) || empty($message)) {
        $output = "<div class='error'>Error: All fields are required.</div>";
    } else {
        $output = "<div class='success'>Thank you! Your form has been submitted successfully.</div>";
    }

    // 5. Display results
    echo $output;
    echo "<p><strong>Name:</strong> $name</p>";
    echo "<p><strong>Email:</strong> $email</p>";
    echo "<p><strong>Message:</strong> $message</p>";
}
?>

</body>
</html>
