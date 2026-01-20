<?php
include('freelancerconnection.php')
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
<style>
  
</style>
<header style="background-color: #333; color: #fff; padding: 20px 0; display: flex; justify-content: space-between; align-items: center;">
    <h1 style="margin-left: 100px;">Freelance Fleet.</h1>
    <nav>
        <ul style="list-style: none; margin-right: 100px; margin-top: 30px; display: flex;">
            <li style="display: inline;"><a href="clienthome.html" style="color: #fff; text-decoration: none;">Go To Home</a></li>
        </ul>
    </nav>
</header>

<h1 class="text-center text-black" style="font-size:xx-large;">Job Requests</h1>

<table class="table table-bordered col-md-12">
  <thead>
    <tr>
        <th scope="col">Client ID</th>
        <th scope="col">Freelancer ID</th>
        <th scope="col">Job Title</th>
        <th scope="col">Proposed Plan</th>
        <th scope="col">Email</th>
        <th scope="col">Budget Type</th>
        <th scope="col">Hourly From</th>
        <th scope="col">Hourly To</th>
        <th scope="col">Fixed Amount</th>
        <th scope="col">Duration</th>
        <th scope="col">Relevant Experience</th>
        <th scope="col">Cover Letter</th>
        <th scope="col">Skill</th>
        <th scope="col">Attachments</th>
        <th scope="col">Action</th>

    </tr>
  </thead>
  <tbody>
    <?php 
    $query = "SELECT * FROM workdetails";
    $result = mysqli_query($con, $query);
    while($row = mysqli_fetch_array($result)) { ?>
      <tr>
        <td><?php echo $row['client_id']; ?></td>
        <td><?php echo $row['freelancer_id']; ?></td>
        <td><?php echo $row['jobtitle']; ?></td>
        <td><?php echo $row['proposedplan']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['budgetType']; ?></td>
        <td><?php echo $row['hourlyFrom']; ?></td>
        <td><?php echo $row['hourlyTo']; ?></td>
        <td><?php echo $row['fixedAmount']; ?></td>
        <td><?php echo $row['duration']; ?></td>
        <td><?php echo $row['relevantExperience']; ?></td>
        <td><?php echo $row['coverLetter']; ?></td>
        <td><?php echo $row['skills']; ?></td>
        <td><?php echo $row['attachments']; ?></td>
       
        <td>
          <form action="jobrequests.php" method="POST">
          <input type="hidden" name="freelancer_id" value="<?php echo $row['freelancer_id']; ?>"/>
            <input type="submit" name="approve" value="Approve" style="background-color:#0074D9; color: white;"&nbsp;&nbsp;>
            <input type="submit" name="decline" value="Decline" style="background-color: red; color: white;margin-top:10px">
       <!-- Completed button under Project Status -->
       <input type="submit" name="completed" value="Completed" style="background-color:green; color: white;margin-top:10px">
          </form>
         
          
        </td>
      </tr>
    <?php } ?>
  </tbody>
</table>

<?php
if (isset($_POST['approve'])) {
    $freelancer_id = $_POST['freelancer_id'];
    $select = "UPDATE workdetails SET status = 'approved' WHERE freelancer_id = '$freelancer_id' ";
    $result = mysqli_query($con, $select);
    if ($result) {
        header("location: appliedjobs.php");
    }
}

if (isset($_POST['decline'])) {
    $freelancer_id = $_POST['freelancer_id'];
    $select = "UPDATE workdetails SET status = 'declined' WHERE freelancer_id = '$freelancer_id' ";
    $result = mysqli_query($con, $select);
    if ($result) {
        header("location: appliedjobs.php");
    }
}
?>

</body>
</html>
