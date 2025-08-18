<?php
session_start();
require_once "../PHP/conect.php";

if (isset($_POST['add']))
{



$progect_name = $_POST['progect_name'];
$projectImage =$_FILES['images'];
$image_location =$_FILES['images'] ['tmp_name'];
$image_name = $_FILES['images']['name'];
$image_up = $image_name; 
$Description = $_POST['Description'];
$veiw_live = $_POST['veiw_live'];
$source_code = $_POST['source_code'];




$insert = "INSERT INTO add_progects ( progect_name, image, Description, viwe_live, source_code)
 VALUES ('$progect_name','$image_up','$Description','$veiw_live','$source_code')";	
    mysqli_query($conn, $insert);

move_uploaded_file($image_location, "../images/progects/".$image_name);



header("Location:../PHP/myprogects.php");
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" href="../css/myprogects.css">
    <title>addprogect</title>
</head>
<body class = "body_addprogect">

<nav class="navbar">
  <div class="container">
    <a href="../HTML/Home.html" class="logo">SkillSpot</a>
<ul class="nav-links">
    <li><a href="../HTML/Home.html">Home</a></li>
    <li><a href="../HTML/about.html">About</a></li>
    <li><a href="../PHP/myprogects.php">Projects</a></li>
    <li><a href="../PHP/booking.php">Request-Projects</a></li>
    <li><a href="../PHP/addprogects.php" class="add-btn">+ Add-Project</a></li>
</ul>
  </div>
</nav>



<div class="container">
    <h2>Add New Project</h2>
    <form id="projectForm" method="POST" enctype="multipart/form-data">
        <input type="text" name = "progect_name" id="projectName" placeholder="Project Name" required>
        <input type="file" name = "images" id="projectImage" accept="image/*" required>
        <textarea id="projectDesc" name = "Description" rows="4" placeholder="Project Description" required></textarea>
        <input type="url" id="projectLive" name = "veiw_live" placeholder="Live Project Link (https://...)" required>
        <input type="url" id="projectSource" name = "source_code" placeholder="Source Code Link (https://...)" required>
        <button name = "add" type="submit">Add Project</button>
    </form>

   
</div>   
</div>

</body>
</html>

