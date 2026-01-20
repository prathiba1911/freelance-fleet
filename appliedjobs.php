<?php
include("freelancerconnection.php");

$query = "SELECT * FROM workdetails WHERE status IN ('pending', 'approved') ORDER BY freelancer_id ASC";
$result = mysqli_query($con, $query);



while($row = mysqli_fetch_assoc($result)) {
    // Fetch the client email based on the client_id
    $client_id = $row['client_id']; // Assuming $row contains the client_id
    $query = "SELECT email FROM client WHERE client_id = $client_id";
    $result_client = mysqli_query($con, $query);
    $row_client = mysqli_fetch_assoc($result_client);
    $clientemail = $row_client['email'];
    
    // Update the clientemail column in workdetails table
    $job_id = $row['jobid']; // Assuming jobid is the column name for job ID
    $update_query = "UPDATE workdetails SET clientemail = '$clientemail' WHERE jobid = $job_id";
    mysqli_query($con, $update_query);
}


?>



<!DOCTYPE html>
<html>
<head>
    <title></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<body>
<header style="background-color: #333; color: #fff; padding: 20px 0; display: flex; justify-content: space-between; align-items: center;">
    <h1 style="margin-left: 100px;">Freelance Fleet.</h1>
    <nav>
        <ul style="list-style: none; margin-right: 100px; margin-top: 30px; display: flex;">
            <li style="display: inline;"><a href="index.html" style="color: #fff; text-decoration: none;">Go To Home</a></li>
        </ul>
    </nav>
</header>


<h1 class="text-center text-black" style="font-size:xx-large;">Applied Jobs</h1>

<table class="table table-bordered col-md-12">
    <thead>
    <tr>
        <th scope="col">Job ID</th>
        <th scope="col">Client ID</th>
        <th scope="col">Client Email</th>
        <th scope="col">Job Title</th>
        <th scope="col">Proposed Plan</th>
        <th scope="col">Email</th>
        <th scope="col">Budget Type</th>
        <th scope="col">Hourly From</th>
        <th scope="col">Hourly To</th>
        <th scope="col">Duration</th>
        <th scope="col">Relevant Experience</th>
        <th scope="col">Cover Letter</th>
        <th scope="col">Skill</th>
        <th scope="col">Attachments</th>
        <th scope="col">Status</th>
        <th scope="col">Submit Project</th>
    </tr>
    </thead>

    <tbody>
    <?php 
    $query = "SELECT * FROM workdetails";
    $result = mysqli_query($con, $query);
    while($row = mysqli_fetch_array($result)) { ?>
      <tr>
            <td><?php echo $row['jobid']; ?></td>
            <td><?php echo $row['client_id']; ?></td>
            <td><?php echo $row['clientemail']; ?></td>
            <td><?php echo $row['jobtitle']; ?></td>
            <td><?php echo $row['proposedplan']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['budgetType']; ?></td>
            <td><?php echo $row['hourlyFrom']; ?></td>
            <td><?php echo $row['hourlyTo']; ?></td>
            <td><?php echo $row['duration']; ?></td>
            <td><?php echo $row['relevantExperience']; ?></td>
            <td><?php echo $row['coverLetter']; ?></td>
            <td><?php echo $row['skills']; ?></td>
            <td><?php echo $row['attachments']; ?></td>
            <td><?php echo $row['status']; ?></td>
           

            <td>
          <form action="appliedjobs.php" method="POST">
          <input type="hidden" name="clientemail" value="<?php echo $row['clientemail']; ?>"/>
            <input type="submit" name="submitproject" value="Submit project" style="background-color: red; color: white;margin-top:10px">

       
          </form>
         
          
        </td>
      </tr>
    <?php } ?>
  </tbody>
</table>

</body>
</html>
