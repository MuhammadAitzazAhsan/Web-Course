<?php
$name = "";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(trim($_POST["student_name"] ?? ""));
    if ($name != "") {
        $message = "Welcome, " . $name . "! Your form was submitted successfully.";
    } else {
        $message = "Please enter your name.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Course - Student Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <h1>Web Development Course</h1>
        <p class="intro">Basic student information form using PHP, HTML, CSS and JavaScript.</p>

        <form method="POST" action="">
            <label for="student_name">Student Name</label>
            <input type="text" id="student_name" name="student_name"
                   placeholder="Enter your name" value="<?php echo $name; ?>">
            <button type="submit">Submit</button>
        </form>

        <?php if ($message != ""): ?>
            <p class="message"><?php echo $message; ?></p>
        <?php endif; ?>

        <button type="button" class="secondary" onclick="showInfo()">About this project</button>
        <p id="info"></p>
    </main>
    <script src="script.js"></script>
</body>
</html>
