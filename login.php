<?php
session_start();
require "config.php";

if($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST["name"];
  $password = $_POST["password"];

  $sql = "SELECT * FROM users WHERE name = ? ";
  $stmt = mysqli_prepare($conn, $sql);
  mysqli_stmt_bind_param($stmt, "s", $name);
  mysqli_stmt_execute($stmt);

  $result = mysqli_stmt_get_result($stmt);
  $user  = mysqli_fetch_assoc($result);

  if($user && password_verify($password, $user["password"])) {
    $_SESSION["user"] = $user["name"];
    header("Location: dashboard.php");
    exit;
  }else {
    echo "Invalid login";
  }
}
?>