<?php
require_once "controllerUserData.php";
include("clientconnection.php");
$email = '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Neue+Montreal&display=swap">
    <title>Client login</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Neue+Montreal&display=swap">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        
        body {
            font-family: Arial, sans-serif;
            background-color: white;
            margin: 0;
        }
        .box
 {
  width:100%;
  max-width:400px;
  background-color:#f9f9f9;
  border:1px solid #ccc;
  border-radius:5px;
  padding:16px;
  margin:0 auto;
 }
 .or-divider {
    position: relative;
    text-align: center;
}

.or-divider hr {
    border: none;
    height: 1px;
    background-color: #ccc;
    margin-top: 40px;
    margin-bottom: 40px;
    width: 105%; /* Increase the width of the divider */
    
  
}

.or-divider span {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background-color: white;
    padding: 0 10px;
}
        .form-title {
    font-family: 'Signika', serif;
    font-size:250%;
}
        nav {
            margin-top: 10px;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #fff; /* Changed background color to white */
            margin-bottom: 40px;
            margin-right: 50px;
            font-size:110%;
        }
            nav .logo {
    color: #ff4d29; /* Changed to orange color */
    font-size:180%;
    font-weight: bold;
    text-decoration: none;
}
        
        .container {
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            margin: 20px auto;
            background-color: transparent; /* Transparent background color */
        }

        h2 {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
            font-family: 'Neue Montreal', sans-serif; /* Apply Neue Montreal font */
        }
        .input-group {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}

.input-box {
    flex: 0 0 47%; /* Set width for each input box */
    margin-top: 10px;
    margin-bottom: 10px;
    width: 102%;
}

.input-box:not(:last-child) {
    margin-right: 20px; /* Add margin between input boxes */
}

.input-box:first-child {
    margin-right: 40px; /* Add margin to the right of the first input box */
}
        .input-box input {
    width: calc(100% - 10px);
    margin-top: 10px;
    margin-bottom: 15px;
    padding: 15px;
    font-size: 16px; /* Set the font size to 14px or any other desired value */
    border-radius: 10px; /* Add border-radius to create curved corners */
    border: 1px solid #B3B3B3;
}
.input-box input::placeholder {
    font-size: 16px; /* Adjust the font size of the placeholder text */
    color: #707070; /* Placeholder text color */
}
.input-box .password-input {
    position: relative;
}

.input-box .password-icon {
    position: absolute;
    right: 0px; /* Adjust the right value to move the eye icon a little bit to the right */
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
}

.input-box .password-icon i {
    color:#707070;
    font-size: 25px; /* Adjust the font size to make the eye icon bigger */
}

.input-box .password-icon.active i {
    color: #ff4d29;
}
        .form .gender-box {
            margin-top: 15px;
        }

        .gender-box h3 {
            font-size: 1rem;
            font-weight: 400;
            margin-bottom: 8px;
            margin-top: 5px;
            font-size: 18px;
        }

        .form :where(.gender-option, .gender) {
            display: flex;
            align-items: center;
            column-gap: 50px;
            flex-wrap: wrap;
            margin-top: 5px;
        }

        .form .gender {
            column-gap: 5px;
        }

        .gender input {
            accent-color: #ff4d29;
        }

        .form :where(.gender input, .gender label) {
            cursor: pointer;
        }

        .gender label {
            color:black;
            font-size: 16px;
        }

        button {
    width: 50%;
    padding: 10px;
    border: none;
    border-radius: 20px;
    background-color: #ff4d29; /* Changed to orange color */
    color: #fff;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    margin-top: 30px;
    margin-bottom: 10px;
    margin-left: auto; /* Set left margin to auto */
    margin-right: auto; /* Set right margin to auto */
    display: block; /* Ensure the button is displayed as a block element */
}

        .login-link {
            text-align: center;
            margin-top: 15px;
        }

        .login-link a {
            color: #ff4d29; /* Changed to orange color */
            text-decoration: none;
        }

        .wrapper {
    flex: 0 0 70%; /* Set width for the dropdown list */
    margin-top: 20px;
    padding: 15px; /* Increase padding to make the input box bigger */
    font-size: 17px; /* Increase font size */
    margin-left: -15px; /* Adjust the margin to move the label to the left */
}
       
        .login-container {
            display: block;
            margin-top: 20px;
            margin-bottom: 50px;
            text-decoration: none;
            text-align: center; /* Center the content horizontally */
        }
        .login-container a {
            color: #ff4d29; /* Changed to orange color */
            text-decoration: none;
        }
        .select-box {
            flex: 0 0 47%; /* Set width for each input box */
    margin-top: 10px;
    margin-bottom: 10px;
    width: 108%;
}

.select-box select {
    width: calc(100% - 10px);
    margin-bottom: 15px;
    padding: 15px;
    font-size: 16px;
    border: 1px solid #B3B3B3;
    border-radius: 10px; /* Add border-radius to create curved corners */
    background-color: #fff;
    cursor: pointer;
}
.select-label {
    margin-top: 20px;
}


    </style>
</head>
<body>
    <nav>
        <a href="index.html" class="logo">Freelance Fleet.</a>
        <div class="login-link">
            Are You A Freelancer? &nbsp;<a href="login-freelancer.php">Log in here</a>
        </div>
    </nav>
    <?php
    require_once 'vendor/autoload.php';

    $clientID = '336892451840-juqdire4c97fderqs5pih44tgdu006i3.apps.googleusercontent.com';
    $clientSecret = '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';
    $redirectUri = 'http://localhost/project/login-user.php';

    $client = new Google_Client();
    $client->setClientId($clientID);
    $client->setClientSecret($clientSecret);
    $client->setRedirectUri($redirectUri);
    $client->addScope("email");
    $client->addScope("profile");

    if (isset($_GET['code'])) {
        $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
        $client->setAccessToken($token['access_token']);

        $google_oauth = new Google_Service_Oauth2($client);
        $google_account_info = $google_oauth->userinfo->get();
        $email =  $google_account_info->email;

        echo "<script>
                document.getElementById('email').value = '$email';
              </script>";
    }
?>

<section>
    <form action="login-user.php" class="form" method="POST" enctype="multipart/form-data" style="margin: 0 auto; max-width: 500px;">
        <center><h1 class="form-title">Log in to Freelance fleet</h1></center>
        <br>
        <center><a href="<?php echo $client->createAuthUrl() ?>"><img src="google-signin.png" width="256"></a></center>
        <div class="or-divider">
    <hr>
    <span>or</span>
</div>
        <div class="input-box">
                <label>Email Address</label>
                <input type="email" id="email" name="email" placeholder="Enter your email address" required value="<?php echo $email ?>"/>
            </div>
        <div class="input-box">
            <label>Password</label>
            <div class="password-input">
                <input type="password" id="password" name="password" placeholder="must have 8 or more characters" required />
                <span class="password-icon" onclick="togglePasswordVisibility('password')">
                    <i class="uil uil-eye-slash"></i>
                </span>
            </div>
        </div>
         
            
  
            <button type="submit" name="login">Log In</button>
            <input type="hidden" name="selectedCountry" id="selectedCountry" value="">
            <div class="login-container">
                Not a member? <a href="signup-user.php">Signup here</a>
            </div>
        </form>
    </section>

     <script>
        function togglePasswordVisibility(inputId) {
        var input = document.getElementById(inputId);
        var icon = input.nextElementSibling.querySelector('i');
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove('uil-eye-slash');
            icon.classList.add('uil-eye');
        } else {
            input.type = "password";
            icon.classList.remove('uil-eye');
            icon.classList.add('uil-eye-slash');
        }
    }
    document.addEventListener('DOMContentLoaded', function() {
        var email = '<?php echo isset($email) ? $email : ''; ?>';
        document.getElementById('email').value = email;
    });

    </script>
</body>
</html>
