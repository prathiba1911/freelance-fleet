<?php
include 'clientconnection.php';

// Start the session
session_start();



// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $jobID1 = $_POST['jobID1']; // Add this line to retrieve jobID1
    $jobtitle = $_POST['jobtitle'];
    $jobdescription = $_POST['jobdescription'];
    $budgetType = $_POST['budget-type'];
    $hourlyFrom = isset($_POST['hourly-from']) ? $_POST['hourly-from'] : null;
    $hourlyTo = isset($_POST['hourly-to']) ? $_POST['hourly-to'] : null;
    $fixedAmount = isset($_POST['fixedamount']) ? $_POST['fixedamount'] : null;
    $jobCategory = $_POST['job-category'];
    $estimatedTime = $_POST['estimatedtime'];
    $skills = $_POST['skill'];
    

    // Retrieve email from session
    $email = $_SESSION['email'];

    // Construct SQL query based on budget type
    if ($budgetType == 'hourly') {
        $sql = "UPDATE client SET jobID1='$jobID1', jobtitle='$jobtitle', jobdescription='$jobdescription', budgetType='$budgetType',
                hourlyFrom='$hourlyFrom', hourlyTo='$hourlyTo', jobCategory='$jobCategory', skill='$skills', estimatedTime='$estimatedTime'
                WHERE email='$email'";
    } else {
        $sql = "UPDATE client SET jobID1='$jobID1', jobtitle='$jobtitle', jobdescription='$jobdescription', budgetType='$budgetType',
                fixedAmount='$fixedAmount', jobCategory='$jobCategory', skill='$skills', estimatedTime='$estimatedTime'
                WHERE email='$email'";
    }

   // Execute SQL query
if ($con->query($sql) === TRUE) {
    echo "<script>alert('Record updated successfully');</script>";
    echo "<script>window.location.href = 'clientprofile.php';</script>";
} else {
    echo "<script>alert('Error updating record: " . $con->error . "');</script>";
}


    // Close connection
    $con->close();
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

<form method="POST" action="postajob.php" enctype="multipart/form-data">
<div class="container">
    <h2 style="text-align: center;margin-top:20px;">Post a Job</h2>
    <div class="form-group">
        <label for="jobID1">Job ID:</label>
        <input type="text" id="jobID1" name="jobID1">
    </div>
    <div class="form-group">
        <label for="jobtitle">Job Title:</label>
        <input type="text" id="jobtitle" name="jobtitle">
    </div>
    <div class="form-group">
        <label for="jobdescription">Job Description:</label>
        <textarea id="jobdescription" name="jobdescription"></textarea>
    </div>
    <label for="email">Email:</label>
    <input type="email" id="email" name="email" value="<?php echo isset($_SESSION['email']) ? $_SESSION['email'] : ''; ?>" >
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
        <label for="job-category">Job Category:</label>
        <input type="text" id="job-category" name="job-category">
    </div>
    <div class="form-group">
        <label for="estimatedtime">Estimated time:</label>
        <input type="text" id="estimated time" name="estimatedtime">
    </div>

      <p id="success_message"></p>
    
       <div class="form-group">
        <label>Required Skills</label>
        <input type="text" name="skill" id="skill" class="form-control" />
       </div>
            <button type="submit" name="submit"id="submit" class="btn btn-info" value="Submit">Submit</button>
            <button type="button" class="skip-button" onclick="window.location.href='clientprofile.php';">Go to profile</button>

            
  


   
</div>
</form>
<?php
 include('clientconnection.php');
 $sql = $con->query("SELECT * FROM skills");
 $skills = $sql->fetch_all(MYSQLI_ASSOC);
 ?>
 <script>
 $(document).ready(function(){
     var skills = <?php echo json_encode($skills); ?>;
 
     $('#skill').tokenfield({
         autocomplete: {
             source: $.map(skills, function(skill) {
                 return skill.skillname;
             }),
             delay: 100
         },
         showAutocompleteOnFocus: true
     });
     
     $('#reg_form').on('submit', function(event){
         event.preventDefault();
         if($.trim($('#skill').val()).length == 0) {
             alert("Please Enter Atleast one Skill");
             return false;
         } else {
             var form_data = $(this).serialize();
             $('#submit').attr("disabled","disabled");
             
             // Modify here to handle form submission directly
             $.ajax({
                 url: "postajob.php", // Change to the same file
                 method: "POST",
                 data: form_data,
                 beforeSend: function(){
                     $('#submit').val('Submitting...');
                 },
                 success: function(data){
                     if(data != '') {
                         $('#skill').tokenfield('setTokens',[]);
                         $('#success_message').html(data);
                         $('#submit').attr("disabled", false);
                         $('#submit').val('Submit');
                     }
                 }
             });
             setInterval(function(){
                 $('#success_message').html('');
             }, 5000);
         }
     });
 });

 
function showHourlyInputs() {
    document.getElementById("hourly-inputs").classList.remove("hidden");
    document.getElementById("fixed-input").classList.add("hidden");
}

function showFixedInput() {
    document.getElementById("hourly-inputs").classList.add("hidden");
    document.getElementById("fixed-input").classList.remove("hidden");
}
    // Function to generate unique job ID consisting only of numbers
    function generateJobID() {
            return Math.floor(Math.random() * 900000) + 100000; // Generates a random 6-digit number
        }

        // Set unique job ID for the jobID1 input field
        document.getElementById('jobID1').value = generateJobID();

</script>
</body>
</html>
