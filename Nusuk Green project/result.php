<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<title>Submission Result</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="result-box">

<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){

$name = $_POST['name'];
$email = $_POST['email'];
$package = $_POST['package'];
$message = $_POST['message'];

echo "<h1>Thank you $name 🌿</h1>";
echo "<p>Your request has been received successfully.</p>";

echo "<div class='result-details'>";
echo "<p><b>Email:</b> $email</p>";
echo "<p><b>Package:</b> $package</p>";
echo "<p><b>Message:</b> $message</p>";
echo "</div>";

echo "<a href='contact.html' class='back-btn'>← Back to Contact</a>";

}

?>

</div>

</body>
</html>