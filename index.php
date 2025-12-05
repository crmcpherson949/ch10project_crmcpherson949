<!--
    Name: Christopher McPherson
    Date: December 5, 2025
    File: index.php
    Purpose: Displays the form for the PHP project.
-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Building a Dynamic Form with PHP</title>
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>

    <h1>Building a Dynamic Form with PHP</h1>
    <p><strong>Name:</strong> Christopher McPherson</p>
    <p><strong>Date:</strong> December 2025</p>

    <form action="confirm.php" method="POST">

        <label for="name">Name:</label><br>
        <input type="text" id="name" name="name" required><br><br>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required><br><br>

        <label for="message">Message:</label><br>
        <textarea id="message" name="message" required></textarea><br><br>

        <input type="submit" value="Submit">

    </form>

</body>
</html>
