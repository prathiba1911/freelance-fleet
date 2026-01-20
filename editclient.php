<?php
include 'clientconnection.php';

// Start the session
session_start();

// Check if form is submitted
if(isset($_POST['email'])) {
    $email = $_POST['email'];

    // Fetch user details (email, firstname, lastname, country, gender) from the `client` table based on email
    $sql = mysqli_query($con, "SELECT email, firstname, lastname, country, state, gender FROM `client` WHERE email = '$email'") or die('Query failed');

    // Check if any row is fetched
    if (mysqli_num_rows($sql) > 0) {
        $fetch = mysqli_fetch_assoc($sql);

        // Store fetched email, firstname, lastname, country, state, and gender in session variables
        $_SESSION['email'] = $fetch['email'];
        $_SESSION['firstname'] = $fetch['firstname'];
        $_SESSION['lastname'] = $fetch['lastname'];
        $_SESSION['country'] = $fetch['country'];
        $_SESSION['state'] = $fetch['state']; // Added state to session
    } else {
        echo "Email is not fetched";
    }
}

// Check if form is submitted to update user details
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    // Retrieve updated form data
    $updatedFirstname = $_POST['firstname'];
    $updatedLastname = $_POST['lastname'];
    $updatedCountry = $_POST['country'];
    $updatedState = $_POST['state']; // Retrieve updated state value

    // Update user details in the database
    $updateQuery = "UPDATE `client` SET firstname = '$updatedFirstname', lastname = '$updatedLastname', country = '$updatedCountry', state = '$updatedState' WHERE email = '$email'";
    $result = mysqli_query($con, $updateQuery);

    if ($result) {
        // Update session variables with the updated values
        $_SESSION['firstname'] = $updatedFirstname;
        $_SESSION['lastname'] = $updatedLastname;
        $_SESSION['country'] = $updatedCountry;
        $_SESSION['state'] = $updatedState; // Update state in session

        echo "<script>alert('User details updated successfully.');</script>";
    } else {
        echo "Error updating user details: " . mysqli_error($con);
    }
}



// Check if the form is submitted
// Check if the form is submitted and the "jobpost" button is clicked
// Check if the form is submitted and the "jobpost" button is clicked

// Handle other form submissions similarly for other tabs (change password, post a job, etc.)
// You need to extract data from $_POST and update the database accordingly.
// Update password
if(isset($_POST['update_password'])) {
    $password = $_POST['password'];
    $new_password = $_POST['new_password'];

    // Retrieve current password from the database
    $email = $_SESSION['email'];
    $sql = "SELECT password FROM `client` WHERE email='$email'";
    $result = mysqli_query($con, $sql);
    $row = mysqli_fetch_assoc($result);
    $stored_password = $row['password'];

    // Verify if current password matches the stored password
    if(password_verify($password, $stored_password)) {
        // Hash the new password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        // Update both password and cpassword in the database
        $update_password_sql = "UPDATE `client` SET password='$hashed_password', cpassword='$hashed_password' WHERE email='$email'";
        $update_result = mysqli_query($con, $update_password_sql);
        if (!$update_result) {
            // Error occurred
            echo "<script>alert('Error updating password: " . mysqli_error($con) . "');</script>";
        } else {
            // Password updated successfully
            echo "<script>alert('Password updated successfully');</script>";
        }
    } else {
        // Current password is incorrect
        echo "<script>alert('Current password is incorrect');</script>";
    }
}

// Define upload directory
$upload_dir = "uploads/profile/";

// Check if file is uploaded successfully
if(isset($_FILES['profile_photo'])) {
    $file_name = $_FILES['profile_photo']['name'];
    $file_tmp = $_FILES['profile_photo']['tmp_name'];
    $file_size = $_FILES['profile_photo']['size'];
    $file_error = $_FILES['profile_photo']['error'];
    
    // Move the uploaded file to the upload directory with the same name
    if(move_uploaded_file($file_tmp, $upload_dir . $file_name)) {
        // Update the profile column in the database
        $email = $_SESSION['email'];
        $profile_path = $upload_dir . $file_name;
        $update_profile_sql = "UPDATE `client` SET profile='$profile_path' WHERE email='$email'";
        $result = mysqli_query($con, $update_profile_sql);
        if (!$result) {
            echo "<script>alert('Error updating profile photo: " . mysqli_error($con) . "');</script>";
        } else {
          
        }
    } else {
        echo "<script>alert('Error uploading file: Unable to move file to destination directory');</script>";
    }
}



?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> client Profile </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Custom CSS for circular profile photo */
        .rounded-circle {
            border-radius: 50%;
        }
         /* Custom CSS for professional information */
         .professional-info-container {
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 5px;
            margin-bottom: 20px;
        }



       
        .info-container input[type="date"]{
            width: 100%;
            border: 1px solid #ced4da;
            padding: 5px;
        }

        .professional-info-container input[type="text"],
        .professional-info-container input[type="date"],
        .professional-info-container textarea,
        .professional-info-container select {
            width: 100%;
            padding: 5px;
            margin-bottom: 10px;
            border-radius: 5px;
            border: 1px solid #ced4da;
        }

        .professional-info-container textarea {
            height: 100px;
        }

        .professional-info-container button {
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            padding: 10px 20px;
            cursor: pointer;
        }
        body {
    background: #f5f5f5;
    margin-top: 20px;
}

.ui-w-80 {
    width : 80px !important;
    height: auto;
}

.btn-default {
    border-color: rgba(24, 28, 33, 0.1);
    background  : rgba(0, 0, 0, 0);
    color       : #4E5155;
}

label.btn {
    margin-bottom: 0;
}

.btn-outline-primary {
    border-color: #26B4FF;
    background  : transparent;
    color       : #26B4FF;
}

.btn {
    cursor: pointer;
}

.text-light {
    color: #babbbc !important;
}

.btn-facebook {
    border-color: rgba(0, 0, 0, 0);
    background  : #3B5998;
    color       : #fff;
}

.btn-instagram {
    border-color: rgba(0, 0, 0, 0);
    background  : #000;
    color       : #fff;
}

.card {
    background-clip: padding-box;
    box-shadow     : 0 1px 4px rgba(24, 28, 33, 0.012);
}

.row-bordered {
    overflow: hidden;
}

.account-settings-fileinput {
    position  : absolute;
    visibility: hidden;
    width     : 1px;
    height    : 1px;
    opacity   : 0;
}

.account-settings-links .list-group-item.active {
    font-weight: bold !important;
}

html:not(.dark-style) .account-settings-links .list-group-item.active {
    background: transparent !important;
}

.account-settings-multiselect~.select2-container {
    width: 100% !important;
}

.light-style .account-settings-links .list-group-item {
    padding     : 0.85rem 1.5rem;
    border-color: rgba(24, 28, 33, 0.03) !important;
}

.light-style .account-settings-links .list-group-item.active {
    color: #4e5155 !important;
}

.material-style .account-settings-links .list-group-item {
    padding     : 0.85rem 1.5rem;
    border-color: rgba(24, 28, 33, 0.03) !important;
}

.material-style .account-settings-links .list-group-item.active {
    color: #4e5155 !important;
}

.dark-style .account-settings-links .list-group-item {
    padding     : 0.85rem 1.5rem;
    border-color: rgba(255, 255, 255, 0.03) !important;
}

.dark-style .account-settings-links .list-group-item.active {
    color: #fff !important;
}

.light-style .account-settings-links .list-group-item.active {
    color: #4E5155 !important;
}

.light-style .account-settings-links .list-group-item {
    padding     : 0.85rem 1.5rem;
    border-color: rgba(24, 28, 33, 0.03) !important;
}
.no-decoration {
    text-decoration: none;
    color: inherit; /* Optional: inherit color from parent */
}

    </style>
</head>

<body>
<form method="POST" action="editclient.php" enctype="multipart/form-data">
<div class="container light-style flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between">
        <h4 class="font-weight-bold py-3 mb-4">
            Profile settings
        </h4>
        <h4 class="font-weight-bold py-3 mb-4" style="margin-right: 20px;">
        <a href="clientprofile.php" class="no-decoration">
            Go to profile
        </a>
        </h4>
    </div>
        <div class="card overflow-hidden">
            <div class="row no-gutters row-bordered row-border-light">
                <div class="col-md-3 pt-0">
                    <div class="list-group list-group-flush account-settings-links">
                        <a class="list-group-item list-group-item-action active" data-toggle="list"
                            href="#account-general">Personal Information</a>
                        <a class="list-group-item list-group-item-action" data-toggle="list"
                            href="#account-change-password">Change password</a>
                        <a class="list-group-item list-group-item-action" data-toggle="list"
                            href="#account-info">Logout</a>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="tab-content">
                        <div class="tab-pane fade active show" id="account-general">
                            <div class="card-body media align-items-center">
                                <img src="images/default-avatar.png" alt="Profile Photo" class="d-block rounded-circle ui-w-80">
                                <div class="media-body ml-4">
                                <label class="btn btn-outline-primary">
    <span id="selectedFileName">Upload profile photo</span>
    <input type="file" name="profile_photo" class="account-settings-fileinput" onchange="displayFileName(this)">
</label>
<script>
function displayFileName(input) {
    // Check if any file is selected
    if (input.files && input.files.length > 0) {
        // Get the file name
        var fileName = input.files[0].name;
        // Display the file name
        document.getElementById("selectedFileName").innerText = fileName;
    } else {
        // No file selected, revert to default text
        document.getElementById("selectedFileName").innerText = "Upload profile photo";
    }
}
</script>

                                    </label> &nbsp;
                                   
                                    <div class="text-light small mt-1">Allowed JPG, GIF or PNG. Max size of 800K</div>
                                </div>
                            </div>
                            <hr class="border-light m-0">
                            <div class="card-body">
                            <div class="form-group">
    <label class="form-label">Firstname</label>
    <input type="text" name="firstname" class="form-control mb-1" placeholder="Enter your Firstname" value="<?php echo isset($_SESSION['firstname']) ? $_SESSION['firstname'] : ''; ?>">
</div>

<div class="form-group">
    <label class="form-label">Lastname</label>
    <input type="text" name="lastname" class="form-control" placeholder="Enter your Lastname" value="<?php echo isset($_SESSION['lastname']) ? $_SESSION['lastname'] : ''; ?>">
</div>
                        
<div class="form-group">
    <label class="form-label">Email Address</label>
    <input type="text" name="email" class="form-control mb-1" placeholder="Enter your Email address" value="<?php echo isset($_SESSION['email']) ? $_SESSION['email'] : ''; ?>" readonly>
    <div class="alert alert-warning mt-3">
        <p>To change your email address contact us at 
        <a href="mailto:freelanceleet123@gmail.com">freelanceleet123@gmail.com</a></p>
    </div>
</div>



                            <div class="form-group">
                                <!-- <label class="form-label">Birthday</label>
                                <input type="text" class="form-control" value="May 3, 1995"> -->
                                <div class="info-container">
                               
                                </div>
                            </div>


                            <div class="form-group">
                                <label class="form-label">Country</label>
                                <select class="custom-select" name="country">
                                <option value="Afghanistan" <?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Afghanistan') ? 'selected' : ''; ?>>Afghanistan</option>
        <option value="Albania"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Albania') ? 'selected' : ''; ?>>Albania</option>
        <option value="Algeria"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Algeria') ? 'selected' : ''; ?>>Algeria</option>
        <option value="Andorra"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Andorra') ? 'selected' : ''; ?>>Andorra</option>
        <option value="Angola"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Angola') ? 'selected' : ''; ?>>Angola</option>
        <option value="Antigua and Barbuda"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Antigua and Barbuda') ? ' selected' : ''; ?>>Antigua and Barbuda</option>
<option value="Argentina"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Argentina') ? ' selected' : ''; ?>>Argentina</option>
<option value="Armenia"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Armenia') ? ' selected' : ''; ?>>Armenia</option>
<option value="Australia"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Australia') ? ' selected' : ''; ?>>Australia</option>
<option value="Austria"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Austria') ? ' selected' : ''; ?>>Austria</option>
<option value="Azerbaijan"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Azerbaijan') ? ' selected' : ''; ?>>Azerbaijan</option>
<option value="Bahamas"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Bahamas') ? ' selected' : ''; ?>>Bahamas</option>
<option value="Bahrain"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Bahrain') ? ' selected' : ''; ?>>Bahrain</option>
<option value="Bangladesh"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Bangladesh') ? ' selected' : ''; ?>>Bangladesh</option>
<option value="Barbados"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Barbados') ? ' selected' : ''; ?>>Barbados</option>
<option value="Belarus"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Belarus') ? ' selected' : ''; ?>>Belarus</option>
<option value="Belgium"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Belgium') ? ' selected' : ''; ?>>Belgium</option>
<option value="Belize"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Belize') ? ' selected' : ''; ?>>Belize</option>
<option value="Benin"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Benin') ? ' selected' : ''; ?>>Benin</option>
<option value="Bhutan"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Bhutan') ? ' selected' : ''; ?>>Bhutan</option>
<option value="Bolivia"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Bolivia') ? ' selected' : ''; ?>>Bolivia</option>
<option value="Bosnia and Herzegovina"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Bosnia and Herzegovina') ? ' selected' : ''; ?>>Bosnia and Herzegovina</option>
<option value="Botswana"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Botswana') ? ' selected' : ''; ?>>Botswana</option>
<option value="Brazil"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Brazil') ? ' selected' : ''; ?>>Brazil</option>
<option value="Brunei"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Brunei') ? ' selected' : ''; ?>>Brunei</option>
<option value="Bulgaria"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Bulgaria') ? ' selected' : ''; ?>>Bulgaria</option>
<option value="Burkina Faso"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Burkina Faso') ? ' selected' : ''; ?>>Burkina Faso</option>
<option value="Burundi"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Burundi') ? ' selected' : ''; ?>>Burundi</option>

        <option value="Cabo Verde"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Cabo Verde') ? 'selected' : ''; ?>>Cabo Verde</option>
<option value="Cambodia"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Cambodia') ? 'selected' : ''; ?>>Cambodia</option>
<option value="Cameroon"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Cameroon') ? 'selected' : ''; ?>>Cameroon</option>
<option value="Canada"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Canada') ? 'selected' : ''; ?>>Canada</option>
<option value="Central African Republic"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Central African Republic') ? 'selected' : ''; ?>>Central African Republic</option>
<option value="Chad"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Chad') ? 'selected' : ''; ?>>Chad</option>
<option value="Chile"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Chile') ? 'selected' : ''; ?>>Chile</option>
<option value="China"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'China') ? 'selected' : ''; ?>>China</option>
<option value="Colombia"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Colombia') ? 'selected' : ''; ?>>Colombia</option>
<option value="Comoros"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Comoros') ? 'selected' : ''; ?>>Comoros</option>
<option value="Congo (Congo-Brazzaville)"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Congo (Congo-Brazzaville)') ? 'selected' : ''; ?>>Congo (Congo-Brazzaville)</option>
<option value="Costa Rica"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Costa Rica') ? 'selected' : ''; ?>>Costa Rica</option>
<option value="Croatia"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Croatia') ? 'selected' : ''; ?>>Croatia</option>
<option value="Cuba"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Cuba') ? 'selected' : ''; ?>>Cuba</option>
<option value="Cyprus"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Cyprus') ? 'selected' : ''; ?>>Cyprus</option>
<option value="Czechia (Czech Republic)"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Czechia (Czech Republic)') ? 'selected' : ''; ?>>Czechia (Czech Republic)</option>
<option value="Democratic Republic of the Congo"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Democratic Republic of the Congo') ? 'selected' : ''; ?>>Democratic Republic of the Congo</option>
<option value="Denmark"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Denmark') ? 'selected' : ''; ?>>Denmark</option>
<option value="Djibouti"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Djibouti') ? 'selected' : ''; ?>>Djibouti</option>
<option value="Dominica"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Dominica') ? 'selected' : ''; ?>>Dominica</option>
<option value="Dominican Republic"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Dominican Republic') ? 'selected' : ''; ?>>Dominican Republic</option>
<option value="Ecuador"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Ecuador') ? 'selected' : ''; ?>>Ecuador</option>
<option value="Egypt"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Egypt') ? 'selected' : ''; ?>>Egypt</option>
<option value="El Salvador"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'El Salvador') ? 'selected' : ''; ?>>El Salvador</option>
<option value="Equatorial Guinea"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Equatorial Guinea') ? 'selected' : ''; ?>>Equatorial Guinea</option>
<option value="Eritrea"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Eritrea') ? 'selected' : ''; ?>>Eritrea</option>
<option value="Estonia"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Estonia') ? 'selected' : ''; ?>>Estonia</option>
<option value="Eswatini (fmr. "Swaziland")"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Eswatini (fmr. "Swaziland")') ? 'selected' : ''; ?>>Eswatini (fmr. "Swaziland")</option>
<option value="Ethiopia"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Ethiopia') ? 'selected' : ''; ?>>Ethiopia</option>
<option value="Fiji"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Fiji') ? 'selected' : ''; ?>>Fiji</option>
<option value="Finland"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Finland') ? 'selected' : ''; ?>>Finland</option>
<option value="France"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'France') ? 'selected' : ''; ?>>France</option>
<option value="Gabon"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Gabon') ? 'selected' : ''; ?>>Gabon</option>
<option value="Gambia"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Gambia') ? 'selected' : ''; ?>>Gambia</option>
<option value="Georgia"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Georgia') ? 'selected' : ''; ?>>Georgia</option>
<option value="Germany"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Germany') ? 'selected' : ''; ?>>Germany</option>
<option value="Ghana"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Ghana') ? 'selected' : ''; ?>>Ghana</option>
<option value="Greece"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Greece') ? 'selected' : ''; ?>>Greece</option>
<option value="Grenada"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Grenada') ? 'selected' : ''; ?>>Grenada</option>
<option value="Guatemala"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Guatemala') ? 'selected' : ''; ?>>Guatemala</option>
<option value="Guinea"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Guinea') ? 'selected' : ''; ?>>Guinea</option>
<option value="Guinea-Bissau"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Guinea-Bissau') ? 'selected' : ''; ?>>Guinea-Bissau</option>
<option value="Guyana"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Guyana') ? 'selected' : ''; ?>>Guyana</option>
<option value="Haiti"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Haiti') ? 'selected' : ''; ?>>Haiti</option>
<option value="Holy See"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Holy See') ? 'selected' : ''; ?>>Holy See</option>
<option value="Honduras"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Honduras') ? 'selected' : ''; ?>>Honduras</option>
<option value="Hungary"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Hungary') ? 'selected' : ''; ?>>Hungary</option>
<option value="Iceland"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Iceland') ? 'selected' : ''; ?>>Iceland</option>
<option value="India"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'India') ? 'selected' : ''; ?>>India</option>
<option value="Indonesia"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Indonesia') ? 'selected' : ''; ?>>Indonesia</option>
<option value="Iran"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Iran') ? 'selected' : ''; ?>>Iran</option>
<option value="Iraq"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Iraq') ? 'selected' : ''; ?>>Iraq</option>
<option value="Ireland"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Ireland') ? 'selected' : ''; ?>>Ireland</option>
<option value="Israel"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Israel') ? 'selected' : ''; ?>>Israel</option>
<option value="Italy"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Italy') ? 'selected' : ''; ?>>Italy</option>
<option value="Jamaica"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Jamaica') ? 'selected' : ''; ?>>Jamaica</option>
<option value="Japan"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Japan') ? 'selected' : ''; ?>>Japan</option>
<option value="Jordan"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Jordan') ? 'selected' : ''; ?>>Jordan</option>
<option value="Kazakhstan"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Kazakhstan') ? 'selected' : ''; ?>>Kazakhstan</option>
<option value="Kenya"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Kenya') ? 'selected' : ''; ?>>Kenya</option>
<option value="Kiribati"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Kiribati') ? 'selected' : ''; ?>>Kiribati</option>
<option value="Kuwait"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Kuwait') ? 'selected' : ''; ?>>Kuwait</option>
<option value="Kyrgyzstan"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Kyrgyzstan') ? 'selected' : ''; ?>>Kyrgyzstan</option>
<option value="Laos"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Laos') ? 'selected' : ''; ?>>Laos</option>
<option value="Latvia"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Latvia') ? 'selected' : ''; ?>>Latvia</option>
<option value="Lebanon"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Lebanon') ? 'selected' : ''; ?>>Lebanon</option>
<option value="Lesotho"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Lesotho') ? 'selected' : ''; ?>>Lesotho</option>
<option value="Liberia"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Liberia') ? 'selected' : ''; ?>>Liberia</option>
<option value="Libya"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Libya') ? 'selected' : ''; ?>>Libya</option>
<option value="Liechtenstein"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Liechtenstein') ? 'selected' : ''; ?>>Liechtenstein</option>
<option value="Lithuania"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Lithuania') ? 'selected' : ''; ?>>Lithuania</option>
<option value="Luxembourg"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Luxembourg') ? 'selected' : ''; ?>>Luxembourg</option>
<option value="Madagascar"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Madagascar') ? 'selected' : ''; ?>>Madagascar</option>
<option value="Malawi"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Malawi') ? 'selected' : ''; ?>>Malawi</option>
<option value="Malaysia"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Malaysia') ? 'selected' : ''; ?>>Malaysia</option>
<option value="Maldives"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Maldives') ? 'selected' : ''; ?>>Maldives</option>
<option value="Mali"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Mali') ? 'selected' : ''; ?>>Mali</option>
<option value="Malta"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Malta') ? 'selected' : ''; ?>>Malta</option>
<option value="Marshall Islands"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Marshall Islands') ? 'selected' : ''; ?>>Marshall Islands</option>
<option value="Mauritania"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Mauritania') ? 'selected' : ''; ?>>Mauritania</option>
<option value="Mauritius"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Mauritius') ? 'selected' : ''; ?>>Mauritius</option>
<option value="Mexico"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Mexico') ? 'selected' : ''; ?>>Mexico</option>
<option value="Micronesia"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Micronesia') ? 'selected' : ''; ?>>Micronesia</option>
<option value="Moldova"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Moldova') ? 'selected' : ''; ?>>Moldova</option>
<option value="Monaco"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Monaco') ? 'selected' : ''; ?>>Monaco</option>
<option value="Mongolia"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Mongolia') ? 'selected' : ''; ?>>Mongolia</option>
<option value="Montenegro"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Montenegro') ? 'selected' : ''; ?>>Montenegro</option>
<option value="Morocco"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Morocco') ? 'selected' : ''; ?>>Morocco</option>
<option value="Mozambique"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Mozambique') ? 'selected' : ''; ?>>Mozambique</option>
<option value="Myanmar (formerly Burma)"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Myanmar (formerly Burma)') ? 'selected' : ''; ?>>Myanmar (formerly Burma)</option>
<option value="Namibia"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Namibia') ? 'selected' : ''; ?>>Namibia</option>
<option value="Nauru"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Nauru') ? 'selected' : ''; ?>>Nauru</option>
<option value="Nepal"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Nepal') ? 'selected' : ''; ?>>Nepal</option>
<option value="Netherlands"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Netherlands') ? 'selected' : ''; ?>>Netherlands</option>
<option value="New Zealand"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'New Zealand') ? 'selected' : ''; ?>>New Zealand</option>
<option value="Nicaragua"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Nicaragua') ? 'selected' : ''; ?>>Nicaragua</option>
<option value="Niger"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Niger') ? 'selected' : ''; ?>>Niger</option>
<option value="Nigeria"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Nigeria') ? 'selected' : ''; ?>>Nigeria</option>
<option value="North Korea"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'North Korea') ? 'selected' : ''; ?>>North Korea</option>
<option value="North Macedonia"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'North Macedonia') ? 'selected' : ''; ?>>North Macedonia</option>
<option value="Norway"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Norway') ? 'selected' : ''; ?>>Norway</option>
<option value="Oman"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Oman') ? 'selected' : ''; ?>>Oman</option>
<option value="Pakistan"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Pakistan') ? 'selected' : ''; ?>>Pakistan</option>
<option value="Palau"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Palau') ? 'selected' : ''; ?>>Palau</option>
<option value="Palestine State"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Palestine State') ? 'selected' : ''; ?>>Palestine State</option>
<option value="Panama"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Panama') ? 'selected' : ''; ?>>Panama</option>
<option value="Papua New Guinea"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Papua New Guinea') ? 'selected' : ''; ?>>Papua New Guinea</option>
<option value="Paraguay"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Paraguay') ? 'selected' : ''; ?>>Paraguay</option>
<option value="Peru"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Peru') ? 'selected' : ''; ?>>Peru</option>
<option value="Philippines"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Philippines') ? 'selected' : ''; ?>>Philippines</option>
<option value="Poland"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Poland') ? 'selected' : ''; ?>>Poland</option>
<option value="Portugal"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Portugal') ? 'selected' : ''; ?>>Portugal</option>
<option value="Qatar"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Qatar') ? 'selected' : ''; ?>>Qatar</option>
<option value="Romania"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Romania') ? 'selected' : ''; ?>>Romania</option>
<option value="Russia"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Russia') ? 'selected' : ''; ?>>Russia</option>
<option value="Rwanda"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Rwanda') ? 'selected' : ''; ?>>Rwanda</option>
<option value="Saint Kitts and Nevis"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Saint Kitts and Nevis') ? 'selected' : ''; ?>>Saint Kitts and Nevis</option>
<option value="Saint Lucia"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Saint Lucia') ? 'selected' : ''; ?>>Saint Lucia</option>
<option value="Saint Vincent and the Grenadines"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Saint Vincent and the Grenadines') ? 'selected' : ''; ?>>Saint Vincent and the Grenadines</option>
<option value="Samoa"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Samoa') ? 'selected' : ''; ?>>Samoa</option>
<option value="San Marino"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'San Marino') ? 'selected' : ''; ?>>San Marino</option>
<option value="Sao Tome and Principe"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Sao Tome and Principe') ? 'selected' : ''; ?>>Sao Tome and Principe</option>
<option value="Saudi Arabia"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Saudi Arabia') ? 'selected' : ''; ?>>Saudi Arabia</option>
<option value="Senegal"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Senegal') ? 'selected' : ''; ?>>Senegal</option>
<option value="Serbia"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Serbia') ? 'selected' : ''; ?>>Serbia</option>
<option value="Seychelles"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Seychelles') ? 'selected' : ''; ?>>Seychelles</option>
<option value="Sierra Leone"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Sierra Leone') ? 'selected' : ''; ?>>Sierra Leone</option>
<option value="Singapore"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Singapore') ? 'selected' : ''; ?>>Singapore</option>
<option value="Slovakia"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Slovakia') ? 'selected' : ''; ?>>Slovakia</option>
<option value="Slovenia"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Slovenia') ? 'selected' : ''; ?>>Slovenia</option>
<option value="Solomon Islands"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Solomon Islands') ? 'selected' : ''; ?>>Solomon Islands</option>
<option value="Somalia"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Somalia') ? 'selected' : ''; ?>>Somalia</option>
<option value="South Africa"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'South Africa') ? 'selected' : ''; ?>>South Africa</option>
<option value="South Korea"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'South Korea') ? 'selected' : ''; ?>>South Korea</option>
<option value="South Sudan"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'South Sudan') ? 'selected' : ''; ?>>South Sudan</option>
<option value="Spain"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Spain') ? 'selected' : ''; ?>>Spain</option>
<option value="Sri Lanka"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Sri Lanka') ? 'selected' : ''; ?>>Sri Lanka</option>
<option value="Sudan"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Sudan') ? 'selected' : ''; ?>>Sudan</option>
<option value="Suriname"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Suriname') ? 'selected' : ''; ?>>Suriname</option>
<option value="Sweden"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Sweden') ? 'selected' : ''; ?>>Sweden</option>
<option value="Switzerland"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Switzerland') ? 'selected' : ''; ?>>Switzerland</option>
<option value="Syria"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Syria') ? 'selected' : ''; ?>>Syria</option>
<option value="Tajikistan"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Tajikistan') ? 'selected' : ''; ?>>Tajikistan</option>
<option value="Tanzania"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Tanzania') ? 'selected' : ''; ?>>Tanzania</option>
<option value="Thailand"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Thailand') ? 'selected' : ''; ?>>Thailand</option>
<option value="Timor-Leste"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Timor-Leste') ? 'selected' : ''; ?>>Timor-Leste</option>
<option value="Togo"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Togo') ? 'selected' : ''; ?>>Togo</option>
<option value="Tonga"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Tonga') ? 'selected' : ''; ?>>Tonga</option>
<option value="Trinidad and Tobago"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Trinidad and Tobago') ? 'selected' : ''; ?>>Trinidad and Tobago</option>
<option value="Tunisia"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Tunisia') ? 'selected' : ''; ?>>Tunisia</option>
<option value="Turkey"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Turkey') ? 'selected' : ''; ?>>Turkey</option>
<option value="Turkmenistan"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Turkmenistan') ? 'selected' : ''; ?>>Turkmenistan</option>
<option value="Tuvalu"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Tuvalu') ? 'selected' : ''; ?>>Tuvalu</option>
<option value="Uganda"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Uganda') ? 'selected' : ''; ?>>Uganda</option>
<option value="Ukraine"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Ukraine') ? 'selected' : ''; ?>>Ukraine</option>
<option value="United Arab Emirates"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'United Arab Emirates') ? 'selected' : ''; ?>>United Arab Emirates</option>
<option value="United Kingdom"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'United Kingdom') ? 'selected' : ''; ?>>United Kingdom</option>
<option value="United States of America"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'United States of America') ? 'selected' : ''; ?>>United States of America</option>
<option value="Uruguay"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Uruguay') ? 'selected' : ''; ?>>Uruguay</option>
<option value="Uzbekistan"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Uzbekistan') ? 'selected' : ''; ?>>Uzbekistan</option>
<option value="Vanuatu"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Vanuatu') ? 'selected' : ''; ?>>Vanuatu</option>
<option value="Venezuela"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Venezuela') ? 'selected' : ''; ?>>Venezuela</option>
<option value="Vietnam"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Vietnam') ? 'selected' : ''; ?>>Vietnam</option>
<option value="Yemen"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Yemen') ? 'selected' : ''; ?>>Yemen</option>
<option value="Zambia"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Zambia') ? 'selected' : ''; ?>>Zambia</option>
<option value="Zimbabwe"<?php echo (isset($_SESSION['country']) && $_SESSION['country'] == 'Zimbabwe') ? 'selected' : ''; ?>>Zimbabwe</option>
</select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">State</label>
                                    <input type="text" name="state" class="form-control mb-1" placeholder="Enter your state">
                                </div>
                          
                            <hr class="border-light m-0">
                            <div class="card-body pb-2">
                             

                            </div>
                                <button type="submit" class="btn btn-primary" name="update" style="margin-top: 20px;margin-right:20px;">Save Changes</button>&nbsp;
<button type="button" class="btn btn-default" style="margin-top: 20px;">Cancel</button>
                            </div>
                            </div>
                        </div>
                         <div class="tab-pane fade" id="account-change-password">
                            <div class="card-body pb-2">
                                <div class="form-group">
                                    <label class="form-label">Current password</label>
                                    <input type="password" name="password" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">New password</label>
                                    <input type="password" name="new_password" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Repeat new password</label>
                                    <input type="password" name="cpassword" class="form-control">
                                    <button type="submit" class="btn btn-primary" name="update_password" style="margin-top: 20px;margin-right:20px;">Update Password</button>&nbsp;
<button type="button" class="btn btn-default" style="margin-top: 20px;">Cancel</button>

                                </div>
                            </div>
                        </div>

                    <!-- professional information begins here -->
<div class="tab-pane fade" id="account-info">
    <div class="professional-info-container" style="background-color: white;">
        <!-- Professional Information -->
        <div class="container">
            <div class="info">
            <p>Are you sure you want to log out?</p>
    <div class="mt-3">
        <a href="logout-user.php" class="btn btn-primary">Logout</a>
        <a href="clientprofile.php" class="btn btn-secondary">Cancel</a>
    </div>
        </div>
    </div>
</div>      
</div>

                        <!-- Other tabs content -->
         


                        <!-- professtional information contents ends here -->
                        <div class="tab-pane fade" id="account-social-links">
                            <div class="card-body pb-2">
                            
                    
                </div>
            </div>
        
            <!-- PHP code for applying ends here -->
        </div>
    </div>   
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-u1OknCvxWvY5kfmNBILK2hRnQC3Pr17a+RTT6rIHI7NnikvbZlHgTPOOmMi466C8" crossorigin="anonymous"></script>
</body>
</html>


                            </div>
                        </div>
                        
                       <div class="tab-pane fade" id="account-job-links">
    <div class="card-body pb-2">
        <div class="form-group">
            
        </div>
            
        </div>
    </div>
</div>

                            
                        <div class="tab-pane fade" id="account-notifications"style="display: flex; flex-direction: column; justify-content: center; align-items: center;margin-top:50px;">
   
    </div>
</div>

                    </div>
                </div>
            </div>
        </div>
    
    </div>
    </form>



   </script>
    <script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
    <script src="https://code.jquery.com/jquery-1.10.2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.0/dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript">

    </script>
   

   </body>
   </html>
   