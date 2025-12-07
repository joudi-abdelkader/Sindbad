<?php
include "configuration.php";
session_start();

if (empty($_SESSION['id'])) {
  header('Location: login.php');
  exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $uid = (int)$_POST['user_id'];
  $role = $_POST['role'];

  if (isset($_POST['block'])) {
     if ($role === 'traveler') {
        mysqli_query($con,
          "UPDATE traveler_info
              SET is_blocked = 1
            WHERE user_id = $uid"
        ) or die(mysqli_error($con));
    } 
    elseif ($role === 'host') {
        mysqli_query($con,
          "UPDATE host_info
              SET is_blocked = 1
            WHERE user_id = $uid"
        ) or die(mysqli_error($con));
    }
  }
  if (isset($_POST['unblock'])) {
    if ($role === 'traveler') {
        mysqli_query($con,
          "UPDATE traveler_info
              SET is_blocked = 0
            WHERE user_id = $uid"
        ) or die(mysqli_error($con));
    }
    elseif ($role === 'host') {
        mysqli_query($con,
          "UPDATE host_info
              SET is_blocked = 0
            WHERE user_id = $uid"
        ) or die(mysqli_error($con));
    }
  }
  if (isset($_POST['verify'])) {
    header('Location: viewdocument.php?user_id=' . $uid);
    exit();
  }
  if (isset($_POST['delete'])) {
    mysqli_query(
      $con,
      "DELETE FROM users
            WHERE user_id = '$uid'"
    );
  }


  header("Location: " . $_SERVER['PHP_SELF']);
  exit();
}


$sql = "
  SELECT
    u.user_id,
    u.full_name,
    u.email,
    u.role,
    hi.host_id,
    tr.traveler_id,
    COALESCE(hi.is_verified, 0) AS is_verified,
    COALESCE(tr.is_blocked, hi.is_blocked, 0) AS is_blocked
  FROM users AS u
  LEFT JOIN host_info     AS hi ON hi.user_id     = u.user_id
  LEFT JOIN traveler_info AS tr ON tr.user_id     = u.user_id
  WHERE u.role != 'admin'
";
$res = mysqli_query($con, $sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Users - Sindbad Admin</title>
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet">
  <link rel="stylesheet" href="admin.css">
</head>

<body class="manage-users">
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

  <div class="container-fluid manage-users-container " style="padding-top: 150px;">
    <div class="card manage-users-card mx-auto p-4">
      <h1 class="text-center mb-4 " style="color: #092F4E;">Manage Users</h1>

      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead>
            <tr>
              <th>User ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Role</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php
            if ($res && mysqli_num_rows($res) > 0) {
              while ($row = mysqli_fetch_assoc($res)) {
                $userid     = (int)$row['user_id'];
                $fullName   = htmlspecialchars($row['full_name']);
                $email      = htmlspecialchars($row['email']);
                $role       = htmlspecialchars($row['role']);
                $isVerified = (int)$row['is_verified'];
                $isBlocked  = (int)$row['is_blocked'];
            ?>
                <tr>
                  <td><?php echo $userid; ?></td>
                  <td><?php echo $fullName; ?></td>
                  <td><?php echo $email; ?></td>
                  <td><?php echo $role; ?></td>
                  <td>
                    <?php
                    if ($role === 'host') {
                      echo $isVerified ? 'Approved' : 'Pending';
          
                    } else {
                      echo $isBlocked ? 'Blocked' : 'Active';
                    }
                    ?>
                  </td>
                  <td>
                    <?php if ($role === 'traveler') { ?>
                      <form method="post" class="d-inline">
                        <input type="hidden" name="user_id" value="<?php echo $userid; ?>">
                        <input type="hidden" name="role" value="<?php echo $role; ?>">
                        <?php if ($isBlocked) { ?>
                          <button name="unblock" class="btn btn-sm btn-danger me-2">Unblock</button>
                        <?php } else { ?>
                          <button name="block" class="btn btn-sm btn-success me-2">Block</button>
                        <?php } ?>
                        <button name="delete" class="btn btn-sm btn-danger">Delete</button>
                      </form>
                    <?php } elseif ($role === 'host') { ?>
                      <form method="post" class="d-inline">
                        <input type="hidden" name="user_id" value="<?php echo $userid; ?>">
                        <input type="hidden" name="role" value="<?php echo $role; ?>">
                        
                        <?php if ($isVerified) { ?>
                          <?php if ($isBlocked) { ?>
                            <button name="unblock" class="btn btn-sm btn-danger me-2">Unblock</button>
                          <?php } else { ?>
                            <button name="block" class="btn btn-sm btn-success me-2">Block</button>
                          <?php } ?>
                          <button name="delete" class="btn btn-sm btn-danger">Delete</button>

                        <?php } else { ?>
                          <button name="verify" class="btn btn-sm btn-success me-2">Verify</button>
                          <button name="delete" class="btn btn-sm btn-danger">Delete</button>
                        <?php } ?>
                      </form>
                    <?php } ?>
                  </td>
                </tr>
              <?php
              } // end while
            } else {
              ?>
              <tr>
                <td colspan="6" class="text-center">No users found.</td>
              </tr>
            <?php
            } // end if
            ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="text-center mt-4">
      <a href="adminhomepage.php" class="btn btn-back">Back to home page</a>
    </div>
  </div>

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