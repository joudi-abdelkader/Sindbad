<?php
include "configuration.php";
session_start();

if (empty($_SESSION['id'])) {
  header('Location: login.php');
  exit();
}



$sql = "
  SELECT
    r.report_id,
    r.status,
    r.reported_id,
    r.message ,
    reporter.full_name AS reporter_name,
    reported.full_name AS reported_name,
    r.created_at
  FROM reports AS r
  JOIN users AS reporter
    ON r.reporter_id = reporter.user_id
  JOIN users AS reported
    ON r.reported_id = reported.user_id
  ORDER BY r.created_at DESC
";
$res = mysqli_query($con, $sql);
if (isset($_POST['resolve'])) { 
  $reportId= $_POST['report_id'];
  $reportedId= $_POST['reported_id'];
  mysqli_query($con,
    "UPDATE reports
       SET status = 'resolved'
     WHERE report_id = $reportId"
  );
  header("Location: usermanagement.php");
  exit();
}


if (isset($_POST['delete'])) {
  $reportId=$_POST['report_id'];
  mysqli_query($con,
    "DELETE FROM reports
     WHERE report_id = $reportId"
  );
  header("Location: {$_SERVER['PHP_SELF']}");
  exit();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Reports - Sindbad Admin</title>
  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet">
  <!-- Re-use your Host Verification CSS -->
  <link rel="stylesheet" href="admin.css">
</head>

<body class="host-verify">
    <!-- Navbar (like hosthomepage) -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background-color: #092F4E;">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">
        <img src="img/092F4E.png" alt="Sindbad Logo" style="max-width: 100px;">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar"
        aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="adminNavbar">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item mx-2">
            <a class="nav-link" href="usermanagement.php">👥User Management</a>
          </li>
          <li class="nav-item mx-2">
            <a class="nav-link" href="verifyhost.php">🛂Host Verification</a>
          </li>
          <li class="nav-item mx-2">
            <a class="nav-link" href="reportmanagment.php">🚨Reports & Issues</a>
          </li>
          <li class="nav-item mx-2">
            <a class="nav-link" href="adminearning.php">💰Earning Management</a>
          </li>
          <li class="nav-item mx-2">
            <a class="nav-link" href="logout.php">🚪Logout</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <div class="container request-container" style="padding-top: 150px;">
    <div class="card mb-4 header-card">
      <div class="card-body text-center">
        <h1>Manage Reports</h1>
      </div>
    </div>

    <!-- Report -->
    <?php 
            if ($res && mysqli_num_rows($res) > 0) {
                while ($rep = mysqli_fetch_assoc($res)) {
                  ?>
    <div class="card request-card mb-3">
    
      <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
        <div>
        
                  <?php
                  echo '<p><strong>Reported by:</strong>'.htmlspecialchars($rep['reporter_name']).'</p>';
                  echo '<p><strong>Reported User:</strong>'.htmlspecialchars($rep['reported_name']).'</p>';
                  echo '<p class="fst-italic">'.htmlspecialchars($rep['message']).'</p>';
                ?>
               
        </div>
        <form  method="post"  class="d-flex mt-3 mt-md-0">
        <input type="hidden" name="report_id"   value="<?php echo $rep['report_id']; ?>">
        <input type="hidden" name="reported_id" value="<?php echo $rep['reported_id']; ?>">
      
          <button type="submit" name="resolve" value="resolve" class="btn btn-success me-2"
          <?php if ($rep['status'] !== 'pending') echo 'disabled'; ?>>Resolve</button>
          <button type="submit" name="delete" value="delete" class="btn btn-danger">Delete</button>
       
            </form>
          
      </div>
      
    </div>
    <?php 
          }
        } else {
          echo '<p class="text-muted">No reviews yet.</p>';
        }
        ?>

    <!-- Back to Admin Home -->
    <div class="text-center mt-4">
      <a href="adminhomepage.php" class="btn btn-back">Back to home page</a>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
     <script>
    document.addEventListener('DOMContentLoaded', function() {
      window.addEventListener('scroll', function() {
        if (window.innerWidth < 992) {
          var nav = document.getElementById('adminNavbar');
          if (nav.classList.contains('show')) {
            document.querySelector('.navbar-toggler').click();
          }
        }
      });
    });
  </script>
</body>

</html>