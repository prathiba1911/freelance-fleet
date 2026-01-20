<?php
include("freelancerconnection.php");
include('smtp/PHPMailerAutoload.php');
$firstname = '';
$lastname = '';
$email = '';
$gender = '';
$country = '';
$errors = array();
// Set your SMTP server and port
ini_set("SMTP", "smtp.gmail.com");
ini_set("smtp_port", 587);

// Enable TLS
ini_set("sendmail_from", "freelancefleet123@gmail.com");
ini_set("sendmail_path", "E:\xampp\emailverification\sendmail.exe -t -i");

// Common function
function smtp_mailer($to, $subject, $msg)
{
    $mail = new PHPMailer();
    $mail->IsSMTP();
    $mail->SMTPAuth = true;
    $mail->SMTPSecure = 'tls';
    $mail->Host = "smtp.gmail.com";
    $mail->Port = 587;
    $mail->IsHTML(true);
    $mail->CharSet = 'UTF-8';
    $mail->Username = "freelancefleet123@gmail.com";
    $mail->Password = "";
    $mail->SetFrom("freelancefleet123@gmail.com");
    $mail->Subject = $subject;
    $mail->Body = $msg;
    $mail->AddAddress($to);
    $mail->SMTPOptions = array('ssl' => array(
        'verify_peer' => false,
        'verify_peer_name' => false,
        'allow_self_signed' => false
    ));

    if (!$mail->Send()) {
        echo $mail->ErrorInfo;
        return false;
    } else {
        return true;
    }
}

if (isset($_REQUEST['img-upload'])) {
  // File upload handling
  $filename = array();

  for ($i = 0; $i < count($_FILES['multiple_image']['name']); $i++) {
      $filename[] = basename($_FILES['multiple_image']['name'][$i]);
      $uploadfile = $_FILES['multiple_image']['tmp_name'][$i];
      $targetpath = "uploads/" . $filename[$i];
      move_uploaded_file($uploadfile, $targetpath);
  }

  $images = implode(', ', $filename);
} else {
  $images = '';
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // User registration handling
    $firstname = isset($_POST['firstname']) ? $_POST['firstname'] : '';
    $lastname = isset($_POST['lastname']) ? $_POST['lastname'] : '';
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $gender = isset($_POST['gender']) ? $_POST['gender'] : '';
    $country = isset($_POST['country']) ? $_POST['country'] : '';

    // Check if passwords match
    if ($password !== $cpassword) {
        echo '<script>alert("Passwords do not match!");</script>';
        exit();
    }
 // Hash passwords
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    $hashed_cpassword = password_hash($cpassword, PASSWORD_BCRYPT);

    if ($password !== $cpassword) {
      $errors['password'] = "Confirm password not matched!";
  }

  $email_check = "SELECT * FROM freelancer WHERE email = '$email'";
  $res = mysqli_query($con, $email_check);

  if (mysqli_num_rows($res) > 0) {
      // Set the error message in a JavaScript variable
      $errorMessage = "Email that you have entered is already exist!";
  } else {
      // Continue with the insertion if there are no errors
        if (count($errors) === 0) {
          // Generate a unique freelancer_id
          $isUniqueFreelancerId = false;
          $attemptCount = 0;
      
          while (!$isUniqueFreelancerId && $attemptCount < 5) {
              $a = substr($firstname, 0, 1);
              $b = substr($lastname, 0, 1);
              $m = date('m');
              $y = date('y');
              $d = date('d');
              $freelancer_id = $a . $b . $y . $m . $d . rand(1000, 9999);
      
              // Check if the generated freelancer_id is unique
              $checkUniqueQuery = "SELECT COUNT(*) AS count FROM freelancer WHERE freelancer_id = '$freelancer_id'";
              $result = mysqli_query($con, $checkUniqueQuery);
              $row = mysqli_fetch_assoc($result);
              $isUniqueFreelancerId = $row['count'] == 0;
      
              $attemptCount++;
          }
      
          if ($isUniqueFreelancerId) {
          $encpass = password_hash($password, PASSWORD_BCRYPT);
          $code = rand(999999, 111111);
          $status = "notverified";
          $insert_data = "INSERT INTO freelancer (freelancer_id,firstname, lastname, password, cpassword, email, gender, country, uploaded_at, image,code,status)
          VALUES ('$freelancer_id','$firstname', '$lastname', '$encpass', '$encpass', '$email', '$gender', '$country', NOW(), '$images', '$code', '$status')";
          $data_check = mysqli_query($con, $insert_data);

          if ($data_check) {
              $subject = "Email Verification Code";
              $message = "Your verification code is $code";
              $sender = "From:prathibadhanush1923@gmail.com";

              if (smtp_mailer($email, $subject, $message, $sender)) {
                  $info = "We've sent a verification code to your email - $email";
                  $_SESSION['info'] = $info;
                  $_SESSION['email'] = $email;
                  $_SESSION['password'] = $password;
                  header('location: freelancer-otp.php');
                  exit();
              } else {
                  $errors['otp-error'] = "Failed while sending code!";
              }
          } else {
              $errors['db-error'] = "Failed while inserting data into the database!";
          }
      }
  }
}

// Close the database connection
} $con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Neue+Montreal&display=swap">
    <title>Freelancer Signup</title>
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
    display: inline; /* Display the logo inline */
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

nav-li {
    display: inline-block;
  
}

    </style>
</head>
<body>
    <nav>
        <a href="index.html" class="logo">Freelance Fleet.</a>
        <div class="login-link">
            Here to hire talent? &nbsp;<a href="signup-user.php">Apply as a client</a>
        </div>
    </nav>
    <?php
    require_once 'vendor/autoload.php';

    $clientID = '336892451840-juqdire4c97fderqs5pih44tgdu006i3.apps.googleusercontent.com';
    $clientSecret = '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';
    $redirectUri = 'http://localhost/project/signup-user.php';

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
        $firstname =  $google_account_info->givenName;
        $lastname =  $google_account_info->familyName;

        echo "<script>
                document.getElementById('firstname').value = '$firstname';
                document.getElementById('lastname').value = '$lastname';
                document.getElementById('email').value = '$email';
              </script>";
    }
?>

<section>
    <form action="signup-freelancer.php" class="form" method="POST" enctype="multipart/form-data" style="margin: 0 auto; max-width: 500px;">
    <nav-li>
    <center>
        <h1 class="form-title" style="font-size: 39px;margin-bottom: 60px;">Sign up to find work you <span style="display: inline;">love</span></h1>
    </center>
</nav-li>


        <br>
        <center><a href="<?php echo $client->createAuthUrl() ?>"><img src="google-signup.jpg" width="256"></a></center>
        <div class="or-divider">
    <hr>
    <span>or</span>
</div>
        <div class="input-group">
            <div class="input-box">
                <label>First Name</label>
                <input type="text" id="firstname" name="firstname" placeholder="Enter your first name" required value="<?php echo $firstname ?>"/>
            </div>
            <div class="input-box">
                <label>Last Name</label>
                <input type="text" id="lastname" name="lastname" placeholder="Enter your last name" required  value="<?php echo $lastname ?>"/>
            </div>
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
            <div class="input-box">
                <label>Confirm Password</label>
                <div class="password-input">
                    <input type="password" id="cpassword" name="cpassword" placeholder="must be same as password" required />
                    <span class="password-icon" onclick="togglePasswordVisibility('cpassword')">
                        <i class="uil uil-eye-slash"></i>
                    </span>
                </div>
                <div id="passwordError" class="error-message"></div>
            </div>
            <div class="input-box">
                <label>Email Address</label>
                <input type="email" id="email" name="email" placeholder="Enter your email address" required value="<?php echo $email ?>"/>
            </div>
            
            <div class="gender-box">
                <label>Gender</label>
                <div class="gender-option">
                    <div class="gender">
                        <input type="radio" id="check-male" name="gender" value="male" required />
                        <label for="check-male">Male</label>
                    </div>
                    <div class="gender">
                        <input type="radio" id="check-female" name="gender" value="female" required />
                        <label for="check-female">Female</label>
                    </div>
                    <div class="gender">
                        <input type="radio" id="check-other" name="gender" value="prefer_not_to_say" required />
                        <label for="check-other">Prefer not to say</label>
                    </div>
                </div>
            </div>
            <div class="select-label">  
    <label>State</label>
            </div>
    <div class="select-box">
        <select name="country" id="country" required>
            <option value="" selected disabled>Select Country</option>
        <option value="Afghanistan">Afghanistan</option>
        <option value="Albania">Albania</option>
        <option value="Algeria">Algeria</option>
        <option value="Andorra">Andorra</option>
        <option value="Angola">Angola</option>
        <option value="Antigua and Barbuda">Antigua and Barbuda</option>
        <option value="Argentina">Argentina</option>
        <option value="Armenia">Armenia</option>
        <option value="Australia">Australia</option>
        <option value="Austria">Austria</option>
        <option value="Azerbaijan">Azerbaijan</option>
        <option value="Bahamas">Bahamas</option>
        <option value="Bahrain">Bahrain</option>
        <option value="Bangladesh">Bangladesh</option>
        <option value="Barbados">Barbados</option>
        <option value="Belarus">Belarus</option>
        <option value="Belgium">Belgium</option>
        <option value="Belize">Belize</option>
        <option value="Benin">Benin</option>
        <option value="Bhutan">Bhutan</option>
        <option value="Bolivia">Bolivia</option>
        <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
        <option value="Botswana">Botswana</option>
        <option value="Brazil">Brazil</option>
        <option value="Brunei">Brunei</option>
        <option value="Bulgaria">Bulgaria</option>
        <option value="Burkina Faso">Burkina Faso</option>
        <option value="Burundi">Burundi</option>
        <option value="Cabo Verde">Cabo Verde</option>
        <option value="Cambodia">Cambodia</option>
        <option value="Cameroon">Cameroon</option>
        <option value="Canada">Canada</option>
        <option value="Central African Republic">Central African Republic</option>
        <option value="Chad">Chad</option>
        <option value="Chile">Chile</option>
        <option value="China">China</option>
        <option value="Colombia">Colombia</option>
        <option value="Comoros">Comoros</option>
        <option value="Congo (Congo-Brazzaville)">Congo (Congo-Brazzaville)</option>
        <option value="Costa Rica">Costa Rica</option>
        <option value="Croatia">Croatia</option>
        <option value="Cuba">Cuba</option>
        <option value="Cyprus">Cyprus</option>
        <option value="Czechia (Czech Republic)">Czechia (Czech Republic)</option>
        <option value="Democratic Republic of the Congo">Democratic Republic of the Congo</option>
        <option value="Denmark">Denmark</option>
        <option value="Djibouti">Djibouti</option>
        <option value="Dominica">Dominica</option>
        <option value="Dominican Republic">Dominican Republic</option>
        <option value="Ecuador">Ecuador</option>
        <option value="Egypt">Egypt</option>
        <option value="El Salvador">El Salvador</option>
        <option value="Equatorial Guinea">Equatorial Guinea</option>
        <option value="Eritrea">Eritrea</option>
        <option value="Estonia">Estonia</option>
        <option value="Eswatini (fmr. "Swaziland")">Eswatini (fmr. "Swaziland")</option>
        <option value="Ethiopia">Ethiopia</option>
        <option value="Fiji">Fiji</option>
        <option value="Finland">Finland</option>
        <option value="France">France</option>
        <option value="Gabon">Gabon</option>
        <option value="Gambia">Gambia</option>
        <option value="Georgia">Georgia</option>
        <option value="Germany">Germany</option>
        <option value="Ghana">Ghana</option>
        <option value="Greece">Greece</option>
        <option value="Grenada">Grenada</option>
        <option value="Guatemala">Guatemala</option>
        <option value="Guinea">Guinea</option>
        <option value="Guinea-Bissau">Guinea-Bissau</option>
        <option value="Guyana">Guyana</option>
        <option value="Haiti">Haiti</option>
        <option value="Holy See">Holy See</option>
        <option value="Honduras">Honduras</option>
        <option value="Hungary">Hungary</option>
        <option value="Iceland">Iceland</option>
        <option value="India">India</option>
        <option value="Indonesia">Indonesia</option>
        <option value="Iran">Iran</option>
        <option value="Iraq">Iraq</option>
        <option value="Ireland">Ireland</option>
        <option value="Israel">Israel</option>
        <option value="Italy">Italy</option>
        <option value="Jamaica">Jamaica</option>
        <option value="Japan">Japan</option>
        <option value="Jordan">Jordan</option>
        <option value="Kazakhstan">Kazakhstan</option>
        <option value="Kenya">Kenya</option>
        <option value="Kiribati">Kiribati</option>
        <option value="Kuwait">Kuwait</option>
        <option value="Kyrgyzstan">Kyrgyzstan</option>
        <option value="Laos">Laos</option>
        <option value="Latvia">Latvia</option>
        <option value="Lebanon">Lebanon</option>
        <option value="Lesotho">Lesotho</option>
        <option value="Liberia">Liberia</option>
        <option value="Libya">Libya</option>
        <option value="Liechtenstein">Liechtenstein</option>
        <option value="Lithuania">Lithuania</option>
        <option value="Luxembourg">Luxembourg</option>
        <option value="Madagascar">Madagascar</option>
        <option value="Malawi">Malawi</option>
        <option value="Malaysia">Malaysia</option>
        <option value="Maldives">Maldives</option>
        <option value="Mali">Mali</option>
        <option value="Malta">Malta</option>
        <option value="Marshall Islands">Marshall Islands</option>
        <option value="Mauritania">Mauritania</option>
        <option value="Mauritius">Mauritius</option>
        <option value="Mexico">Mexico</option>
        <option value="Micronesia">Micronesia</option>
        <option value="Moldova">Moldova</option>
        <option value="Monaco">Monaco</option>
        <option value="Mongolia">Mongolia</option>
        <option value="Montenegro">Montenegro</option>
        <option value="Morocco">Morocco</option>
        <option value="Mozambique">Mozambique</option>
        <option value="Myanmar (formerly Burma)">Myanmar (formerly Burma)</option>
        <option value="Namibia">Namibia</option>
        <option value="Nauru">Nauru</option>
        <option value="Nepal">Nepal</option>
        <option value="Netherlands">Netherlands</option>
        <option value="New Zealand">New Zealand</option>
        <option value="Nicaragua">Nicaragua</option>
        <option value="Niger">Niger</option>
        <option value="Nigeria">Nigeria</option>
        <option value="North Korea">North Korea</option>
        <option value="North Macedonia">North Macedonia</option>
        <option value="Norway">Norway</option>
        <option value="Oman">Oman</option>
        <option value="Pakistan">Pakistan</option>
        <option value="Palau">Palau</option>
        <option value="Palestine State">Palestine State</option>
        <option value="Panama">Panama</option>
        <option value="Papua New Guinea">Papua New Guinea</option>
        <option value="Paraguay">Paraguay</option>
        <option value="Peru">Peru</option>
        <option value="Philippines">Philippines</option>
        <option value="Poland">Poland</option>
        <option value="Portugal">Portugal</option>
        <option value="Qatar">Qatar</option>
        <option value="Romania">Romania</option>
        <option value="Russia">Russia</option>
        <option value="Rwanda">Rwanda</option>
        <option value="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
        <option value="Saint Lucia">Saint Lucia</option>
        <option value="Saint Vincent and the Grenadines">Saint Vincent and the Grenadines</option>
        <option value="Samoa">Samoa</option>
        <option value="San Marino">San Marino</option>
        <option value="Sao Tome and Principe">Sao Tome and Principe</option>
        <option value="Saudi Arabia">Saudi Arabia</option>
        <option value="Senegal">Senegal</option>
        <option value="Serbia">Serbia</option>
        <option value="Seychelles">Seychelles</option>
        <option value="Sierra Leone">Sierra Leone</option>
        <option value="Singapore">Singapore</option>
        <option value="Slovakia">Slovakia</option>
        <option value="Slovenia">Slovenia</option>
        <option value="Solomon Islands">Solomon Islands</option>
        <option value="Somalia">Somalia</option>
        <option value="South Africa">South Africa</option>
        <option value="South Korea">South Korea</option>
        <option value="South Sudan">South Sudan</option>
        <option value="Spain">Spain</option>
        <option value="Sri Lanka">Sri Lanka</option>
        <option value="Sudan">Sudan</option>
        <option value="Suriname">Suriname</option>
        <option value="Sweden">Sweden</option>
        <option value="Switzerland">Switzerland</option>
        <option value="Syria">Syria</option>
        <option value="Tajikistan">Tajikistan</option>
        <option value="Tanzania">Tanzania</option>
        <option value="Thailand">Thailand</option>
        <option value="Timor-Leste">Timor-Leste</option>
        <option value="Togo">Togo</option>
        <option value="Tonga">Tonga</option>
        <option value="Trinidad and Tobago">Trinidad and Tobago</option>
        <option value="Tunisia">Tunisia</option>
        <option value="Turkey">Turkey</option>
        <option value="Turkmenistan">Turkmenistan</option>
        <option value="Tuvalu">Tuvalu</option>
        <option value="Uganda">Uganda</option>
        <option value="Ukraine">Ukraine</option>
        <option value="United Arab Emirates">United Arab Emirates</option>
        <option value="United Kingdom">United Kingdom</option>
        <option value="United States of America">United States of America</option>
        <option value="Uruguay">Uruguay</option>
        <option value="Uzbekistan">Uzbekistan</option>
        <option value="Vanuatu">Vanuatu</option>
        <option value="Venezuela">Venezuela</option>
        <option value="Vietnam">Vietnam</option>
        <option value="Yemen">Yemen</option>
        <option value="Zambia">Zambia</option>
        <option value="Zimbabwe">Zimbabwe</option>
        </select>
    </div>
    <div class="form-group">
      <label for="image">Upload Your Certtificates</label>
       <input type="file" name="multiple_image[]" class="form-control" multiple required/>
      </div>  
      
       <p class="error"><?php if(!empty($msg)){ echo $msg; } ?></p>


            <div class="input-cbox">
                <input type="checkbox" name="terms" id="terms"/>
                <label>Yes, I understand and agree to the <a href ="terms.html">Freelance Fleet Terms of Service</a>, including the User Agreement and Privacy Policy.</label>
            </div>
            <button type="submit" name="img-upload">Create My Account</button>
            <input type="hidden" name="selectedCountry" id="selectedCountry" value="">
            <div class="login-container">
                Not a member? <a href="login-freelancer.php">Login here</a>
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
        var firstname = '<?php echo isset($firstname) ? $firstname : ''; ?>';
        var lastname = '<?php echo isset($lastname) ? $lastname : ''; ?>';
        var email = '<?php echo isset($email) ? $email : ''; ?>';

        document.getElementById('firstname').value = firstname;
        document.getElementById('lastname').value = lastname;
        document.getElementById('email').value = email;
    });

    </script>
</body>
</html>
