<?php
include "configuration.php";
session_start();

if (empty($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['host_id'], $_POST['action'])) {
    $host_id = intval($_POST['host_id']);
    if ($_POST['action'] === 'approve') {
        $sql_update = "UPDATE host_info SET is_verified = 1 WHERE host_id = $host_id";
    } elseif ($_POST['action'] === 'reject') {

        $sql_update = "UPDATE host_info SET is_verified = -1 WHERE host_id = $host_id";
    }
    mysqli_query($con, $sql_update);
    header("Location: {$_SERVER['PHP_SELF']}");
    exit();
}

$sql = "
  SELECT 
    hi.host_id,
    hi.user_id,
    u.full_name,
    c.country_name,
    ci.city_name
  FROM host_info AS hi
  JOIN users      AS u  ON hi.user_id    = u.user_id
  LEFT JOIN countries AS c  ON hi.country_id = c.country_id
  LEFT JOIN cities    AS ci ON hi.city_id    = ci.city_id
  WHERE hi.is_verified = 0
";
$res = mysqli_query($con, $sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Host Verification Requests - Sindbad Admin</title>
    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet">
    <!-- Custom CSS -->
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
                <h1>Host Verification Requests</h1>
            </div>
        </div>
        <?php if ($res && mysqli_num_rows($res) > 0) {
            while ($row = mysqli_fetch_assoc($res)) {
                $hostId   = (int)$row['host_id'];
                $fullName = htmlspecialchars($row['full_name']);
                $location = htmlspecialchars($row['city_name'] . ', ' . $row['country_name']);
                $user_id = htmlspecialchars($row['user_id']);
                
        ?>

                <div class="card request-card mb-3">
                    <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                        <div>
                            <p><strong>Host:</strong> <?php echo "$fullName"; ?> </p>
                            <p><strong>Location:</strong> <?php echo "$location"; ?></p>
                            <p><strong>Document Submitted:</strong>
                                <a href="viewdocument.php?user_id=<?php echo $user_id; ?>">
                                    View Document
                                </a>
                            </p>

                        </div>
                        <div class="mt-3 mt-md-0">
                            <!-- Approve form -->
                            <form method="post" class="d-inline">
                                <input type="hidden" name="host_id" value="<?= $hostId ?>">
                                <button name="action" value="approve" class="btn btn-success me-2">Approve</button>
                            </form>
                            <!-- Reject form -->
                            <form method="post" class="d-inline">
                                <input type="hidden" name="host_id" value="<?= $hostId ?>">
                                <button name="action" value="reject" class="btn btn-danger">Reject</button>
                            </form>
                        </div>
                    </div>
                </div>
        <?php }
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