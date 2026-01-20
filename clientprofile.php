<?php
// Start the session
session_start();
include('clientconnection.php');
// Check if email is set in session
if(isset($_SESSION['email'])) {
  

    // Prepare and execute query to fetch client information
    $email = $_SESSION['email'];
    $sql = "SELECT client_id, firstname, lastname, email, gender, country FROM client WHERE email = '$email'";
    $result = $con->query($sql);

    // Check if query was successful
    if ($result->num_rows > 0) {
        // Fetch data from the result set
        $row = $result->fetch_assoc();
        $client_id = $row['client_id'];
        $firstname = $row['firstname'];
        $lastname = $row['lastname'];
        $email = $row['email'];
        $gender = $row['gender'];
        $country = $row['country'];
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Freelancer Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color:white;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1300px;
            max-height: fit-content;
            margin: 20px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            display: flex; /* Use flexbox for layout */
            flex-wrap: wrap; /* Allow wrapping on smaller screens */
            font-size: 18px;
        }

        .profile-info {
            flex: 0 0 100%; /* Full width on smaller screens, 100% */
         
        }

      


        .profile-details {
            flex: 1; /* Take remaining space */
            order: 2; /* Push to the bottom on smaller screens */
            margin-bottom: 10px;
        }

        .profile-details p {
            margin: 5px 0;
            margin-bottom: 10px;
        }

        .profile-details h3 {
            margin-bottom: 30px;
        }

        .bio {
            margin-top: 20px;
        }

        button {
            padding: 10px 20px;
            background-color: #ff4d29;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        /* Tab Styles */
        .tabs {
            margin-top: 80px;
    margin-bottom: 20px;
    flex: 1; /* Change to 1 to make it take up all available space */
    margin-left: 0px;
}


        .tabs input[type="radio"] {
            display: none;
        }

        .tabs label {
            width: 355.2px;
            display: inline-block;
            padding: 10px 20px;
            background-color: #f0f0f0;
            color: #333;
            font-weight: bold;
            border: 1px solid #ccc;
           
            cursor: pointer;
        }

        .tabs input[type="radio"]:checked + label {
            background-color:  #ff4d29;
            color: #fff;
            border-bottom: 1px solid #ff4d29;
        }

        .tab-content {
    border: 1px solid #ccc;
    padding: 40px; /* Increase padding for larger content */
    border-radius: 0 0 5px 5px;
    width: calc(100% - 80px); /* Adjust width as needed */
    height: auto;
    text-align: center; /* Center align the content */
}

.tab-panel {
    display: none;
    margin-top: 20px; /* Add margin for spacing */
}

.tabs input[type="radio"]:checked ~ .tab-content .tab-panel {
    display: block;
}

        .navbar {
            overflow: hidden;
            background-color: #333;
        }

        .navbar-brand {
            float: left;
            display: block;
            color: #f2f2f2;
            text-align: center;
            padding: 14px 16px;
            text-decoration: none;
        }

        .navbar .dropdown {
            float: right;
            overflow: hidden;
        }

        .navbar .dropdown .dropbtn {
            font-size: 16px;
            border: none;
            outline: none;
            color: #f2f2f2;
            padding: 14px 16px;
            background-color: inherit;
            font-family: inherit;
            margin: 0;
        }

        .navbar a:hover, .dropdown:hover .dropbtn {
            background-color: #ddd;
            color: black;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
        }

        .dropdown-content a {
            float: none;
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            text-align: left;
        }

        .dropdown-content a:hover {
            background-color: #ddd;
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }
        .job-posts-container {
    border: 1px solid #ccc; /* Border style */
    background-color: white; /* Background color */
    padding: 20px; /* Add some padding for spacing */
}

    </style>
</head>
<body>
<div class="navbar">
        <a class="navbar-brand" href="clienthome.html">Freelance Fleet</a>
        <div class="dropdown">
            <button class="dropbtn">Settings</button>
            <div class="dropdown-content">
                <a href="#">My Profile</a>
                <a href="logout-freelancer.php">Logout</a>
            </div>
        </div>
    </div>
    <h1 style="text-align: center;margin-top:30px;">Client Profile</h2>
    <div class="container">
        <div class="profile-info">
            <div class="profile-picture" style="float: left; width: 25%; border-radius: 50%">
                <!-- Profile picture goes here -->
                <img src="images/default-avatar.png" alt="Profile Picture" width="100%">
                <!-- Hourly rate and location -->
                <p style="margin-top: 20px;">State:</p>
                <p style="margin-top: 20px;">Country: <?php echo $country; ?></p>
            </div>
            <div class="profile-details" style="float:right; width: 70%;margin-top: 10px;">
                <!-- Profile details -->
                <h3>Client Information</h3>
                <p><strong>Client ID:</strong> <?php echo $client_id; ?></p>
    <p><strong>Client Name:</strong><?php echo $firstname; ?>&nbsp;<?php echo $lastname; ?></p>
    <p><strong>Email:</strong> <?php echo $_SESSION['email']; ?></p>
                <p>total reviews</p>
                <p><strong>Gender:</strong> <?php echo $gender; ?></p>
                <div class="bio";>
                <p><strong>Bio:</strong>
                    <p></p>
                   
                </div>
            </div>
        </div>
        
        <!-- Personal Information Section -->
        <div class="personal-info"style="margin-left:800px;">
         
           

            <a href="editclient.html"><button>Edit Profile</button></a>
            <a href="logout-user.php"><button>Log Out</button></a>
        </div>
    </div>
    <!-- Tabs section -->
    <div class="container">
        <div class="tabs">
            <!-- Tab Buttons -->
            <input type="radio" name="tab" id="tab1" checked><label for="tab1">Reviews & Ratings</label>
            <input type="radio" name="tab" id="tab2"><label for="tab2">Posted Jobs</label>

            <!-- Tab Content -->
            <div class="tab-content">
                <!-- Reviews & Ratings Tab -->
                
                    


                </div>
                <!-- Posted Jobs Tab -->
                <div class="tab-panel">
                    <!-- Posted jobs content -->
                    <?php
// Check if email is set in session
if(isset($_SESSION['email'])) {
    // Retrieve the email from the session
    $email = $_SESSION['email'];

    // Prepare and execute query to fetch client_id based on email
    $sql_client = "SELECT client_id FROM client WHERE email = '$email'";
    $result_client = $con->query($sql_client);

    // Check if query was successful
    if ($result_client->num_rows > 0) {
        // Fetch client_id from the result set
        $row_client = $result_client->fetch_assoc();
        $client_id = $row_client['client_id'];

        // Prepare and execute query to fetch job details using client_id
        $sql_jobs = "SELECT jobID1, jobtitle, jobdescription, budgetType, hourlyFrom, hourlyTo, fixedAmount, jobCategory, skill, estimatedTime 
        FROM client
        WHERE client_id = $client_id";
    
$result_jobs = mysqli_query($con, $sql_jobs);


        // Check if jobs are found for this client
        if ($result_jobs->num_rows > 0) {
            while ($rows = $result_jobs->fetch_assoc()) {
                ?>
                <div class="col-md-18" style="padding-bottom: 10px;">
                    <div class="p-3 border">
                        <h3 style="text-align: center"><?php echo $rows['jobtitle']; ?></h3>
                        <p><b>Client ID:</b> <?php echo $client_id; ?></p>
                        <p><b>Job ID:</b> <?php echo $rows['jobID1']; ?></p>
                        <p><?php echo $rows['jobdescription']; ?></p>
                        <p><b>Budget Type:</b> <?php echo $rows['budgetType']; ?></p>
                        <?php if ($rows['budgetType'] == 'hourly'): ?>
                            <p><b>Hourly Rate:</b> From <?php echo $rows['hourlyFrom']; ?> to <?php echo $rows['hourlyTo']; ?></p>
                        <?php else: ?>
                            <p><b>Fixed Amount:</b> <?php echo $rows['fixedAmount']; ?></p>
                        <?php endif; ?>
                        <p><b>Job Category:</b> <?php echo $rows['jobCategory']; ?></p>
                        <p><b>Skills Required:</b> <?php echo $rows['skill']; ?></p>
                        <p><b>Estimated Time:</b> <?php echo $rows['estimatedTime']; ?></p>
                        <!-- You may want to fetch the email associated with this job here if needed -->
                    </div>
                </div>
                <?php
            }
        } else {
            echo "No jobs found for this client.";
        }
    } else {
        echo "Client not found.";
    }
} else {
    // If email is not set in session, redirect to login page or handle the situation accordingly
    header("Location: login-user.php");
    exit();
}
?>

<!-- Posted Jobs Tab -->
    <!-- Posted jobs content -->
    <div class="job-posts-container">
        <?php
        // Check if email is set in session
        if (isset($_SESSION['email'])) {
            // Retrieve the email from the session
            $email = $_SESSION['email'];

            // Prepare and execute query to fetch client_id based on email
            $sql_client = "SELECT client_id FROM client WHERE email = '$email'";
            $result_client = $con->query($sql_client);

            // Check if query was successful
            if ($result_client->num_rows > 0) {
                // Fetch client_id from the result set
                $row_client = $result_client->fetch_assoc();
                $client_id = $row_client['client_id'];

                // Prepare and execute query to fetch job details using client_id
                $sql_jobs = "SELECT jobID2, title, description, bgttyp, hrlyfrm, hrlyto, fxdamnt, category, skills, estimatedtme 
                FROM client
                WHERE client_id = $client_id";

                $result_jobs = mysqli_query($con, $sql_jobs);

                // Check if jobs are found for this client
                if ($result_jobs->num_rows > 0) {
                    while ($rows = $result_jobs->fetch_assoc()) {
                        ?>
                        <div class="job-post">
                            <h3><?php echo $rows['title']; ?></h3>
                            <p><b>Client ID:</b> <?php echo $client_id; ?></p>
                            <p><strong>Job ID:</strong> <?php echo $rows['jobID2']; ?></p>
                            <p><strong>Description:</strong> <?php echo $rows['description']; ?></p>
                            <p><strong>Budget Type:</strong> <?php echo $rows['bgttyp']; ?></p>
                            <?php if ($rows['bgttyp'] == 'hourly'): ?>
                                <p><strong>Hourly Rate:</strong> From <?php echo $rows['hrlyfrm']; ?> to <?php echo $rows['hrlyto']; ?></p>
                            <?php else: ?>
                                <p><strong>Fixed Amount:</strong> <?php echo $rows['fxdamnt']; ?></p>
                            <?php endif; ?>
                            <p><strong>Job Category:</strong> <?php echo $rows['category']; ?></p>
                            <p><strong>Skills Required:</strong> <?php echo $rows['skills']; ?></p>
                            <p><strong>Estimated Time:</strong> <?php echo $rows['estimatedtme']; ?></p>
                        </div>
                        <?php
                    }
                } else {
                    echo "No jobs found for this client.";
                }
            } else {
                echo "Client not found.";
            }
        } else {
            // If email is not set in session, redirect to login page or handle the situation accordingly
            header("Location: login-user.php");
            exit();
        }
    }}
        ?>
    </div>


    





                    <!-- PHP code to display posted jobs -->
                </div>
            </div>
        </div>
    </div>
    <!-- JavaScript code -->
    <script>
        // Function to show the selected tab panel
        function showTabPanel(panelIndex) {
            var tabPanels = document.querySelectorAll(".tab-content .tab-panel");
            // Hide all tab panels
            tabPanels.forEach(function(panel) {
                panel.style.display = "none";
            });
            // Show the selected tab panel
            tabPanels[panelIndex].style.display = "block";
        }

        // Add click event listener to each tab button
        var tabButtons = document.querySelectorAll(".tabs label");
        tabButtons.forEach(function(button, index) {
            button.addEventListener("click", function() {
                // Display the corresponding tab panel when a button is clicked
                showTabPanel(index);
            });
        });
    </script>
</body>
</html>
