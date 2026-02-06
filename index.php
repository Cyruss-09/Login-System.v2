<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
    />
    <link rel="stylesheet" href="style.css" />
    <title>Login System</title>
  </head>
  <body>
    <h1>Facebool</h1>
    <div class="container">
      <form action="login.php" method="POST" class="user-input">
        <div class="input-group">
          <i class="fas fa-user"></i>
          <input type="text" name="name" id="name" placeholder="Name" />
        </div>

         <div class="input-group">
          <i class="fas fa-lock"></i>
          <input type="password" name="password" id="password" placeholder="Password">
        </div>

        <button type="submit" class="login" id="btnLogin">Log In</button>

        <a href="#" class="forgot">
          <p>Forgot Password?</p>
        </a>
        
        <p class="border-bottom"></p>

        <button type="submit" class="new-account" id="btnCreate">
          <a href="register.php">Create new account</a>
        </button>
      </form>
    </div>
  </body>
</html>
