<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>my_progect</title>
    <style>





body {
    margin: 0;
    padding: 0;
min-height: 100vh; /* يضمن ان الصفحة تبدأ بطول الشاشة */
height: auto;      /* ويكبر الطول تلقائي حسب المحتوى */
 background-image: url("../images/progects/BGprogects.jpg");
  background-repeat: no-repeat;
  background-size: cover;  /* يخلي الصورة تظهر كاملة */
  background-position: center;
  background-color: #3200bdff;    /* لون الخلفية حوالين الصورة */    
}

.navbar {
  background: linear-gradient(90deg, #3d02ac, #9500a8);
  padding: 15px 0;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

.navbar .container {
  width: 90%;
  margin: auto;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.navbar .logo {
  color: #fff;
  font-size: 1.6rem;
  font-weight: bold;
  text-decoration: none;
}

.navbar .nav-links {
  list-style: none;
  display: flex;
  gap: 20px;
}

.navbar .nav-links li a {
  color: #fff;
  text-decoration: none;
  padding: 10px 20px;
  background: rgba(255, 255, 255, 0.15);
  border-radius: 25px;
  transition: all 0.3s ease-in-out;
}

.navbar .nav-links li a:hover {
  background: #fff;
  color: #3d02ac;
}

.nav-links .add-btn {
    background: #eff300ff;
    color: black !important;
    padding: 8px 15px;
    border-radius: 20px;
    font-weight: bold;
    transition: background 0.3s ease, transform 0.3s ease;
}

.nav-links .add-btn:hover {
    background: #ffd500;
    transform: scale(1.1);
}




.projects-section {
    padding: 40px;
    text-align: center;
}

.projects-section h2 {
    margin-bottom: 20px;
    font-size: 28px;
}

.projects-container {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
    padding: 20px;
}

.project-card {
    background: #031ae957;
    width: 280px;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    overflow: hidden;
    transition: transform 0.3s ease;
}

.project-card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
}

.project-card h3 {
    margin: 15px;
    font-size: 18px;
    text-align: center;
}

.project-card p {
    margin: 0 15px 15px;
    font-size: 14px;
    color: #e4e4e4f5;
    text-align: center;
}

.btn-group {
    display: flex;
    justify-content:center;
    gap: 10px;
    padding: 0 15px 15px;
}
.btn {
    display: inline-block;
    padding: 8px 12px;
    background: #2804f1ff;
    color: #fff;
    text-decoration: none;
    border-radius: 5px;
    font-size: 14px;
}

.btn-alt {
    background: #eff300ff;
    color:black;
}

.project-card:hover {
    transform: translateY(-5px);
}
    </style>
</head>

<body>
<nav class="navbar">
  <div class="container">
    <a href="../HTML/Home.html" class="logo">SkillSpot</a>
<ul class="nav-links">
    <li><a href="../HTML/Home.html">Home</a></li>
    <li><a href="../HTML/about.html">About</a></li>
    <li><a href="../PHP/myprogects.php">Projects</a></li>
    <li><a href="../PHP/booking.php">Request Projects</a></li>
    <li><a href="../PHP/addprogects.php" class="add-btn">+ Add Project</a></li>
</ul>
  </div>
</nav>



<section class='projects-section'>
    <h2>My Projects</h2>
    <div class='projects-container'>
        <?php
        session_start();
        require_once "../PHP/conect.php";

        $result = mysqli_query($conn ,"SELECT * FROM add_progects");
        while ($row = mysqli_fetch_array($result)) {
            echo "
            <div class='project-card'>
                <img src='../images/progects/{$row['image']}' alt='Projects'>
                <h3>{$row['progect_name']}</h3>
                <p>{$row['Description']}</p>
                <div class='btn-group'>
                    <a href='{$row['viwe_live']}' class='btn'>View Live</a>
                    <a href='{$row['source_code']}' class='btn btn-alt'>Source Code</a>
                </div>
            </div>
            ";
        }
        ?>
    </div>
</section>


</body>
</html>
