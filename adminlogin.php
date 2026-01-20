<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script
      src="https://kit.fontawesome.com/64d58efce2.js"
      crossorigin="anonymous"
    ></script>
    <link rel="stylesheet" href="css/adminstyle.css" />
    <title>Sign in & Sign up Form</title>
  </head>
  <body>
    <div class="container">
      <div class="forms-container">
        <div class="signin-signup">
          <form method="post" action="admin.php" class="sign-up-form">
            <h2 class="title">Admin Login</h2>
            <div class="input-field">
              <i class="fas fa-user"></i>
              <input type="text" placeholder="User ID" required="" autocomplete="off" name="adname"/>
            </div>
            <div class="input-field">
              <i class="fas fa-lock"></i>
              <input type="password" id="passwordInput" placeholder="Password"  required="" name="pass" />
            </div>          
            <input type="submit" class="btn" value="Log In" />
          </form>
        </div>
      </div>
      <div class="panels-container">
        <div class="panel left-panel">
          <div class="content">
            <h3>Welcome, Administrator!</h3>
            <p>
              Lead Freelance Fleet with passion, purpose, and unwavering commitment.Together, let's create a thriving community where talents flourish and dreams take flight." <br>
              <span style="float: right;"><i>- Freelance Fleet</i></span>
            </p>
            <div class="center" style="margin-top: 10px; margin-left: 70px;">
              <button class="btn transparent" id="sign-in-btn" style="text-align: center;">
                  <a href="index.html" style="text-decoration: none; color: white;">Go Home</a>
              </button>
          </div>
          </div>
          <img src="img/register.svg" class="image" alt="" />
        </div>
      </div>
    </div>
  </body>
</html>
