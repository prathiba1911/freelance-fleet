<?php 
session_start();
require "freelancerconnection.php";
include('smtp/PHPMailerAutoload.php');
function someFunction() {
    // Check if 'email' key is set in the $_SESSION array
    if (isset($_SESSION['email'])) {
        // Access the 'email' key safely
        return $_SESSION['email'];
    } else {
        // Handle the case when 'email' key is not set
        // You can set a default value or show an error message
        return null;
    }
}
$freelancer_id="";
$email = "";
$name = "";
$errors = array();

// Set your SMTP server and port
ini_set("SMTP", "smtp.gmail.com");
ini_set("smtp_port", 587);

// Enable TLS
ini_set("sendmail_from", "");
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
    $mail->Username = "prathibadhanush1923@gmail.com";
    $mail->Password = "";
    $mail->SetFrom("prathibadhanush1923@gmail.com");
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

    //if user click verification code submit button
    if(isset($_POST['check'])){
        $_SESSION['info'] = "";
        $otp_code = mysqli_real_escape_string($con, $_POST['otp']);
        $check_code = "SELECT * FROM freelancer WHERE code = $otp_code";
        $code_res = mysqli_query($con, $check_code);
        if(mysqli_num_rows($code_res) > 0){
            $fetch_data = mysqli_fetch_assoc($code_res);
            $fetch_code = $fetch_data['code'];
            $email = $fetch_data['email'];
            $code = 0;
            $status = 'verified';
            $update_otp = "UPDATE freelancer SET code = $code, status = '$status' WHERE code = $fetch_code";
            $update_res = mysqli_query($con, $update_otp);
            if($update_res){  
                $_SESSION['name'] = $name;
                $_SESSION['email'] = $email;
                header('location: wait.html');
                exit();
            }else{
                $errors['otp-error'] = "Failed while updating code!";
            }
        }else{
            $errors['otp-error'] = "You've entered incorrect code!";
        }
    }

    //if user clicks login button
if(isset($_POST['login'])){
    $freelancer_id = isset($_POST['freelancer_id']) ? mysqli_real_escape_string($con, $_POST['freelancer_id']) : '';
    $password = isset($_POST['password']) ? mysqli_real_escape_string($con, $_POST['password']) : '';
    
    $query = "SELECT * FROM freelancer WHERE freelancer_id = '$freelancer_id'";
    $res = mysqli_query($con, $query);

    if(mysqli_num_rows($res) > 0){
        $fetch = mysqli_fetch_assoc($res);
        $fetch_pass = $fetch['password'];

        if(password_verify($password, $fetch_pass)){
            $_SESSION['freelancer_id'] = $fetch['freelancer_id']; // Assuming 'freelancer_id' is the correct column name
            $status = $fetch['status'];

            if($status == 'verified'){
                $_SESSION['password'] = $password;
                header('location:freelancerhome.html');
            } else {
                $info = "It's look like you haven't still verified your email - " . $fetch['email'];
                $_SESSION['info'] = $info;
                header('location: freelancer-otp.php');
            }
        } else {
            echo "<script>alert('Incorrect password!');</script>"; // Display alert box for incorrect password
        }
    } else {
        $errors['freelancer_id'] = "It's look like you're not yet a member! Click on the bottom link to signup.";
    }
}


    //if user click continue button in forgot password form
    if(isset($_POST['check-email'])){
        $email = mysqli_real_escape_string($con, $_POST['email']);
        $check_email = "SELECT * FROM freelancer WHERE email='$email'";
        $run_sql = mysqli_query($con, $check_email);
        if(mysqli_num_rows($run_sql) > 0){
            $code = rand(999999, 111111);
            $insert_code = "UPDATE freelancer SET code = $code WHERE email = '$email'";
            $run_query =  mysqli_query($con, $insert_code);
            if($run_query){
                $subject = "Password Reset Code";
                $message = "Your password reset code is $code";
                $sender = "From: ";
                if(smtp_mailer($email, $subject, $message, $sender)){
                    $info = "We've sent a password reset otp to your email - $email";
                    $_SESSION['info'] = $info;
                    $_SESSION['email'] = $email;
                    header('location: freelancerreset-code.php');
                    exit();
                }else{
                    $errors['otp-error'] = "Failed while sending code!";
                }
            }else{
                $errors['db-error'] = "Something went wrong!";
            }
        }else{
            $errors['email'] = "This email address does not exist!";
        }
    }

// if user click check reset otp button
if (isset($_POST['check-reset-otp'])) {
    $_SESSION['info'] = "";
    $otp_code = mysqli_real_escape_string($con, $_POST['otp']);
    $email = $_SESSION['email']; // getting email from the session

    $check_code = "SELECT * FROM freelancer WHERE email = '$email' AND code = $otp_code";
    $code_res = mysqli_query($con, $check_code);

    if (mysqli_num_rows($code_res) > 0) {
        $fetch_data = mysqli_fetch_assoc($code_res);
        $info = "Please create a new password that you don't use on any other site.";
        $_SESSION['info'] = $info;
        header('location: freelancernew-password.php');
        exit();
    } else {
        $errors['otp-error'] = "You've entered incorrect code!";
    }
}
    //if user click change password button
    if(isset($_POST['change-password'])){
        $_SESSION['info'] = "";
        $password = mysqli_real_escape_string($con, $_POST['password']);
        $cpassword = mysqli_real_escape_string($con, $_POST['cpassword']);
        if($password !== $cpassword){
            $errors['password'] = "Confirm password not matched!";
        }else{
            $code = 0;
            $email = $_SESSION['email']; //getting this email using session
            $encpass = password_hash($password, PASSWORD_BCRYPT);
            $update_pass = "UPDATE freelancer SET code = $code, password = '$encpass' WHERE email = '$email'";
            $run_query = mysqli_query($con, $update_pass);
            if($run_query){
                $info = "Your password changed. Now you can login with your new password.";
                $_SESSION['info'] = $info;
                header('Location: freelancerpassword-changed.php');
            }else{
                $errors['db-error'] = "Failed to change your password!";
            }
        }
    }
    
   //if login now button click
    if(isset($_POST['login-now'])){
        header('Location: login-freelancer.php');
    }
  
?>