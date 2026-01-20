<?php
    // Include database connection file
    include 'freelancerconnection.php';
   

   
    if(isset($_POST['apply'])) {
        // Retrieve form data
        $bookedFreelancerEmail = $_POST['bookedfreelancer_email'] ?? '';
        $project = $_POST['project'] ?? '';
        $language = $_POST['language'] ?? '';
        $dueTime = $_POST['duetime'] ?? '';
        $clientEmail = $_SESSION['email']; // Assuming you've already retrieved client's email
    
        // Retrieve freelancer_id based on the provided email
        $getFreelancerIdSql = "SELECT freelancer_id FROM freelancer WHERE email = ?";
        $stmt = mysqli_prepare($con, $getFreelancerIdSql);
        mysqli_stmt_bind_param($stmt, "s", $bookedFreelancerEmail);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $freelancer_id);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
    
        // Retrieve client_id based on the client's email
        $getClientIdSql = "SELECT client_id FROM client WHERE email = ?";
        $stmt = mysqli_prepare($con, $getClientIdSql);
        mysqli_stmt_bind_param($stmt, "s", $clientEmail);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $client_id);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
    
        // Insert job request into database with the fetched client_id and freelancer_id
        $jobRequestSql = "INSERT INTO job_requests (email, freelancer_id, project, skills, due_time, client_id) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($con, $jobRequestSql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sssssi", $clientEmail, $freelancer_id, $project, $language, $dueTime, $client_id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            echo "<script>alert('Job request sent successfully.');</script>";
        } else {
            echo "<script>alert('Error: " . mysqli_error($con) . "');</script>";
        }
    }
    


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Career</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <!-- Custom CSS -->
    <link href="portal_style.css" rel="stylesheet">
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer"/>
    <style>
        body {
            background-color: #ffffff;
            background-size: cover;
            color: black; /* Set text color to black */
        }

        .p-3 {
    background-color: white;
    color: black; /* Set text color to black */
    width: 100%;
    border: 1px solid black !important ; /* Add black border */
}


        b {
            padding-right: 2px;
        }

        .form-label {
            text-align: left;
            color: black; /* Set text color to black */
        }

        .navbar-brand {
            color: black; /* Set text color to black */
            font-weight: bold;
            padding: 20px;
        }
  /* Custom CSS for search box */
  .search-container {
    margin-top: 10px;
    margin-left: auto; /* Automatically adjust the left margin */
    margin-right: auto; /* Automatically adjust the right margin */
    display: flex;
    align-items: center;
    justify-content: center; /* Center the content horizontally */
    width: 600px; /* Adjust width as needed */
    border: 1px solid #ccc;
    border-radius: 5px;
    overflow: hidden;
}

        .search-box {
            flex: 1;
            padding: 8px 10px;
            border: none;
            outline: none;
            font-size: 16px;

        }
        .search-btn {
    background-color: white;
    color: #ff4d29;
    padding: 8px;
    border: none;
    border-radius: 50%; /* Make the button round */
    cursor: pointer;
    transition: background-color 0.3s;
}

.search-btn:hover {
    background-color: #ff6347; /* Darker shade of orange on hover */
}
.apply-btn {
    background-color: #ff4d29;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.apply-btn:hover {
    background-color: #ff6347;
}
.custom-apply-btn:hover {
    background-color: #ff6347; /* Darker shade of orange on hover */
}


    </style>
</head>
<body>
    <!-- Navigation bar -->

<nav style="background-color: #333;">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <!-- Freelancer Fleet on the left -->
        <a class="navbar-brand" href="index.html" style="color: white; font-size:32px;">Freelance Fleet</a> <!-- Updated text color to black -->
        <!-- Home button on the right -->
        <a href="index.html" style="color: white;text-decoration:none;margin-right:35px">Go to Home</a>
    </div>
</nav>



    <div>
        
    <div style="padding-top: 20px; padding-left: 70px;">
    <!-- Links without text decoration -->
   
</div>
<!-- Search box -->
<div class="search-container">
    <input type="text" class="search-box" id="jobSearch" placeholder="Search for jobs">
    <button class="search-btn"><i class="fas fa-search"></i></button>
</div>

<h2 style="color: black;text-align: left;font-size: 30px;padding-top: 20px; padding-left: 70px">Job lists</h2>

    </div>
    <div class="container px-4" style="margin-top: 20px;padding-left: 240px;">
        <div class="row">
            <?php 
            $sql = "SELECT client_id, jobID1, jobtitle, jobdescription, budgetType, hourlyFrom, hourlyTo, fixedAmount, jobCategory, skill, estimatedTime, email FROM client";
            $result = mysqli_query($con, $sql);

            if ($result->num_rows > 0) {
                while ($rows = $result->fetch_assoc()) {
                    $client_id = $rows['client_id'];
            ?>
                    <div class="col-md-18" style="padding-bottom: 10px;">
                        <div class="p-3 border">
                            <h3 style="text-align: center"><?php echo $rows['jobtitle']; ?></h3>
                            <p><b>Client ID:</b> <?php echo $rows['client_id']; ?></p>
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
                            <p><b>Email:</b> <?php echo $rows['email']; ?></p>
                            <!-- Add Client ID -->
                            
                            <button type="button" onclick="window.location.href='applyjob.php'" class="btn btn-primary custom-apply-btn" style="background-color: #ff4d29;">Apply Now</button>

</script>


                        </div>
                    </div>

                   
                

   



            <?php
                }
            }
     
            ?>
            
        </div>
    </div>   
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-u1OknCvxWvY5kfmNBILK2hRnQC3Pr17a+RTT6rIHI7NnikvbZlHgTPOOmMi466C8" crossorigin="anonymous"></script>
</body>
</html>
