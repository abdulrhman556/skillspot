<?php

$host="localhost";
$user = "root";
$pass = "";
$DB = "skillspot";

  $conn = new mysqli($host, $user, $pass, $DB);
  if ($conn -> connect_error)
  {

die("Connection failed: " . $conn->connect_error);


  }
