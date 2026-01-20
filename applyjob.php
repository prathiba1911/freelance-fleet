<?php
session_start();
include('clientconnection.php');

// Fetch email from the freelancer table using the freelancer ID
$email = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Your existing code for file upload and other form data retrieval here...
    
    // Retrieve form data
    $client_id = $_POST['client_id'];
    $freelancer_id = $_POST['freelancer_id'];
    
    $jobid = $_POST['jobid'];
    $jobtitle = $_POST['jobtitle'];
    $proposedplan = $_POST['proposedplan'];
    $email = $_POST['email'];
    // Use the fetched email from the freelancer table
    // $email = $_POST['email']; // Remove this line
    $budgetType = $_POST['budget-type'];
    $hourlyFrom = isset($_POST['hourly-from']) ? $_POST['hourly-from'] : null;
    $hourlyTo = isset($_POST['hourly-to']) ? $_POST['hourly-to'] : null;
    $fixedAmount = isset($_POST['fixedamount']) ? $_POST['fixedamount'] : null;
    $duration = $_POST['duration'];
    $relevantExperience = $_POST['relevantexperience'];
    $coverLetter = $_POST['coverletter'];
    $skills = isset($_POST['skills']); // Convert skills array to comma-separated string
    $status = 'pending'; // Set default status to pending
    $created_at = date('Y-m-d H:i:s');
    $updated_at = date('Y-m-d H:i:s');
    
    // Check if the "attachments" key exists in the $_POST array
    $attachments = isset($_POST['attachments']) ? $_POST['attachments'] : null;

    // Construct SQL query for insertion
    $sql = "INSERT INTO workdetails (client_id, freelancer_id, jobid, jobtitle, proposedplan, email, budgetType, hourlyFrom, hourlyTo, fixedAmount, duration, relevantExperience, coverLetter, skills, attachments, created_at, updated_at, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    // Prepare and bind parameters for insertion
    $stmt = $con->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("ssssssssssssssssss", $client_id, $freelancer_id, $jobid, $jobtitle, $proposedplan, $email, $budgetType, $hourlyFrom, $hourlyTo, $fixedAmount, $duration, $relevantExperience, $coverLetter, $skills, $attachments, $created_at, $updated_at, $status);
        if ($stmt->execute()) {
            echo "Record inserted successfully";
            // Redirect or do something else upon successful insertion
        } else {
            echo "Error inserting record into workdetails table: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Error preparing statement: " . $con->error;
    }
}
?>







<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Post a Job</title>
<link rel="stylesheet" href="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<script src="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
 
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tokenfield/0.12.0/css/bootstrap-tokenfield.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tokenfield/0.12.0/bootstrap-tokenfield.js"></script>
<style>
/* Reset CSS */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    line-height: 1.6;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}



.form-group {
    margin-bottom: 20px;
}

label {
    display: block;
    margin-bottom: 5px;
    font-size: 18px; /* Adjust font size as needed */
}

input[type="text"],
input[type="email"],
textarea {
    width: 100%;
    padding: 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 17px; /* Adjust font size as needed */
    margin-bottom: 10px;
}

textarea {
    height: 100px;
}
.wrapper .details{
  justify-content: space-between;
}
.details button{
  border: none;
  outline: none;
  color: #fff;
  font-size: 14px;
  cursor: pointer;
  padding: 9px 15px;
  border-radius: 5px;
  background: #5372F0;
  transition: background 0.3s ease;
}
.details button:hover{
  background: #2c52ed;
}.wrapper .content{
  margin: 10px 0;
}
.content p{
  font-size: 15px;
}
.content ul{
  display: flex;
  flex-wrap: wrap;
  padding: 7px;
  margin: 12px 0;
  border-radius: 5px;
  border: 1px solid #a6a6a6;
}
.content ul  li{
  color: #333;
  margin: 4px 3px;
  list-style: none;
  border-radius: 5px;
  background: #F2F2F2;
  padding: 5px 8px 5px 10px;
  border: 1px solid #e3e1e1;
}
.content ul li i{
  height: 20px;
  width: 20px;
  color: #808080;
  margin-left: 8px;
  font-size: 12px;
  cursor: pointer;
  border-radius: 50%;
  background: #dfdfdf;
  justify-content: center;
}
.content ul input{
  flex: 1;
  padding: 5px;
  border: none;
  outline: none;
  font-size: 16px;
}
/* Additional styles for radio buttons and hidden inputs */
.radio-group {
    margin-bottom: 20px;
}

.radio-group label {
    display: inline-block;
    margin-right: 20px; /* Adjust margin as needed */
}

.radio-group input[type="radio"] {
    display: inline-block;
    margin-right: 5px;
}


.hidden {
    display: none;
}
.input-with-addon {
    display: flex;
    align-items: center;
}

.input-with-addon input[type="text"] {
    flex: 1;
    padding: 20px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

.input-with-addon span {
    margin-left: 10px;
    color: #555;
}
button {
    margin-top: 30px;
    padding: 10px 20px;
    background-color: #ff4d29;
    color: #fff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.skip-button {
    margin-left: 30px;
    margin-top: 20px;
    background-color:#ff4d29;

}

button:hover {
    background-color: #ff6e4a;
}

.skip-button:hover {
    background-color: #b2b2b2;
}
.pages {
  color: #fff;
  padding: 10px;
  border-radius: 5px;
  margin-top: 30px;
  margin-bottom: 100px;
  display: flex;
  justify-content: flex-end; /* Align contents to the right */
}


.pages ul {
  list-style-type: none;
  margin: 0;
  padding: 0;
}

.pages ul li {
  display: inline-block;
  margin-right: 5px; /* Adjust margin as needed */
}

.pages ul li a {
    background-color: #333;
  display: block;
  color:#fff;
  text-decoration: none;
  font-weight: bold;
  padding: 5px 10px; /* Adjust padding as needed */
  border-radius: 5px;
}

.pages ul li a:hover {
  background-color: #333;
  color:#fff ;
}

</style>
</head>
<body>
<header style="background-color: #333; color: #fff; padding: 20px 0; display: flex; justify-content: space-between; align-items: center;">
    <h1 style="margin-left: 100px;">Freelance Fleet.</h1>
    <nav>
        <ul style="list-style: none; margin-right: 100px; margin-top: 30px;">
            <li style="display: inline;"><a href="index.html" style="color: #fff; text-decoration: none;">Go To Home</a></li>
        </ul>
    </nav>
</header>


<div class="container">

        

       

    <h2 style="text-align: center;margin-top:20px;">Submit a proposal</h2>
    <div class="form-group">
    <div class="form-group">
    </div>
    <form method="POST" action="applyjob.php" enctype="multipart/form-data">
        <label for="client_id">Client ID:</label>
        <input type="text" id="client_id" name="client_id">
    </div>
    <div class="form-group">
    <label for="freelancer_id">Freelancer ID:</label>
    <input type="text" id="freelancer_id" name="freelancer_id" value="<?php echo isset($_SESSION['freelancer_id']) ? $_SESSION['freelancer_id'] : ''; ?>">
</div>

    <div>
        <label for="jobid">Job ID:<?php echo $jobid; ?></label>
         
    </div>
        <label for="jobtitle">Job Title:</label>
        <input type="text" id="jobtitle" name="jobtitle">
      
    <div class="form-group">
        <label for="proposedplan">Proposed Plan:</label>
        <textarea id="proposedplan" name="proposedplan"></textarea>
    </div>
    <label for="email">Email:</label>
    <input type="email" id="email" name="email">
      <!-- Radio buttons for budget type -->
    <!-- Radio buttons for budget type -->
<!-- Radio buttons for budget type -->
<div class="radio-group">
    <label>Budget Type:</label>
    <label><input type="radio" name="budget-type" value="hourly" onclick="showHourlyInputs()"> Hourly Rate</label>
    <label><input type="radio" name="budget-type" value="fixed" onclick="showFixedInput()"> Fixed Price</label>
</div>


   <!-- Hourly rate inputs -->
<div class="form-group hidden" id="hourly-inputs">
    <label for="hourly-from">Hourly Rate (From):</label>
    <div class="input-with-addon">
        <input type="text" id="hourly-from" name="hourly-from">
        <span>/hr</span>
    </div>
    <label for="hourly-to">Hourly Rate (To):</label>
    <div class="input-with-addon">
        <input type="text" id="hourlyto" name="hourly-to">
        <span>/hr</span>
    </div>
</div>
    <!-- Fixed price input -->
    <div class="form-group hidden" id="fixed-input">
        <label for="fixedamount">Fixed Amount:</label>
        <input type="text" id="fixedamount" name="fixedamount">
    </div>
    <div class="form-group">
        <label for="duration">How long will this project take:</label>
        <input type="text" id="duration" name="duration">
    </div>
    <div class="form-group">
        <label for="relevantexperience">Relevant Experience:</label>
        <input type="text" id="relevantexperience" name="relevantexperience">
        
    </div>
    <div class="form-group">
        <label for="coverletter">Cover Letter:</label>
        <textarea id="coverletter" name="coverletter"></textarea>
    </div>

    <div class="form-group">
        <label for="image">Attachments</label>
        <input type="file" name="multiple_image[]" class="form-control" multiple/>
    </div>
      <p id="success_message"></p>
    
       <div class="form-group">
        <label>Skills</label>
        <input type="text" name="skills" id="skills" class="form-control" />
       </div>
       <button type="submit" name="img-upload">Submit a proposal</button>
           
                
            

   
</div>
</form>

<script>

    function showHourlyInputs() {
        document.getElementById("hourly-inputs").classList.remove("hidden");
        document.getElementById("fixed-input").classList.add("hidden");
    }

    function showFixedInput() {
        document.getElementById("hourly-inputs").classList.add("hidden");
        document.getElementById("fixed-input").classList.remove("hidden");
    }
</script>
</body>
</html>

