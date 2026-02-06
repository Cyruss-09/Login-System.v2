<?php
require "config.php";

if($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST["name"];
  $email = $_POST["email"];
  $password = $_POST["password"];
  $confirmpassword = $_POST["confirmpassword"];

  if($password !== $confirmpassword) {
    die("Password do not match");
  }

  $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

  $sql = "INSERT INTO users (name, email, password)
          VALUES (?, ?, ?)";

  $stmt = mysqli_prepare($conn, $sql);
  mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hashedPassword);
  mysqli_stmt_execute($stmt);

  header("location: index.php");
  exit;
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
    />
    <link rel="stylesheet" href="create.css" />
    <title>Create Account</title>
  </head>
  <body>
    <div class="container">
      <h2>Create a new account</h2>
      <form action="register.php" method="POST" class="user-input">
        <div class="input-group">
          <i class="fas fa-user"></i>
          <input type="text" name="name" id="name" placeholder="Name" />
        </div>

        <div class="input-group">
          <i class="fas fa-lock"></i>
          <input
            type="password"
            name="password"
            id="password"
            placeholder="Password"
          />
        </div>

        <div class="input-group">
          <i class="fas fa-lock"></i>
          <input
            type="password"
            name="confirmpassword"
            id="confirmpassword"
            placeholder="Confirm Password"
          />
        </div>

        <div class="input-group">
          <i class="fas fa-envelope"></i>
          <input type="email" name="email" id="email" placeholder="Email" />
        </div>

        <button type="submit" id="btnSignup">Sign up</button>

        <a href="index.php" class="already-account">
          <p>Already have an account</p>
        </a>
      </form>
    </div>
  </body>
</html>
