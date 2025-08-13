<?php

require_once __DIR__ . '/conect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    $name        = mysqli_real_escape_string($conn, $_POST['name']);
    $email       = mysqli_real_escape_string($conn, $_POST['email']);
    $phone       = mysqli_real_escape_string($conn, $_POST['phone']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $sql = "INSERT INTO requests (name, email, phone, description)
            VALUES ('$name', '$email', '$phone', '$description')";

    mysqli_query($conn, $sql);


    header("Location:../HTML/Pages_Thank.html");
    exit();

     
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
   <link rel="stylesheet" href="../css/bookink.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>request_Progects</title>
</head>
<body>
<html>



<nav class="navbar">
 <a href="../HTML/Home.html" class="logo">
    <img src="../images/Home/logo.jpg" alt="My Logo">
  </a>
  <ul class="nav-links">
        <li><a href="../HTML/Home.html">Home</a></li>
        <li><a href="../HTML/about.html">About</a></li>
        <li><a href="../HTML/myprogects.html">projects</a></li>
        <li><a href="../PHP/booking.php">request_Progects</a></li>

    </ul>
</nav>

<div class="form-container">
<form  method="POST">
    <label>Full Name:</label>
    <input type="text" name="name" placeholder="Enter your full name" required>

    <label>Email Address:</label>
    <input type="email" name="email" placeholder="Enter your email" required>

    <label>Phone Number:</label>
    <input type="text" name="phone" placeholder="Enter your phone number">

    <label>Work Description:</label>
    <textarea name="description" placeholder="Describe the work you need" required></textarea>

    <button name = "submit" type="submit">Submit Request</button>
</form>

</div>


</body>
</html>
