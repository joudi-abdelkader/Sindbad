<?php
include 'configuration.php';
session_start();
if (isset($_POST['submit'])) {
  $email = mysqli_real_escape_string($con, $_POST['email']);
  $password = md5($_POST['password']);
  $sql2 = "Select * from users where email= '$email' && password='$password'";
  $result2 = mysqli_query($con, $sql2);
  if ($result2) {
    if (mysqli_num_rows($result2) > 0) {
      $row = mysqli_fetch_assoc($result2);
      $blocked = false;

      if ($row['role'] === 'traveler') {
        $blockRes = mysqli_query($con, "SELECT is_blocked FROM traveler_info WHERE user_id={$row['user_id']}");
        $blockRow = mysqli_fetch_assoc($blockRes);
        $blocked = isset($blockRow['is_blocked']) && $blockRow['is_blocked'];
      }

      if ($row['role'] === 'host') {
        $blockRes = mysqli_query($con, "SELECT is_blocked FROM host_info WHERE user_id={$row['user_id']}");
        $blockRow = mysqli_fetch_assoc($blockRes);
        $blocked = isset($blockRow['is_blocked']) && $blockRow['is_blocked'];
      }

      if ($blocked) {
       
        header('Location: blocked.php');
        exit();
      } else {
        session_regenerate_id(true);

        $_SESSION['name'] = $row['full_name'];
        $_SESSION['user_email'] = $row['email'];
        $_SESSION['id'] = $row['user_id'];
        $_SESSION['role']  = $row['role'];

        switch ($_SESSION['role']) {
          case 'traveler':
            header('Location: travelerhomepage.php');
            break;
          case 'host':
            header('Location: hosthomepage.php');
            break;
          case 'admin':
            header('Location: adminhomepage.php');
            break;
          default:
            header('Location: homepage.php');
        }
        exit();
      }
    } else {
      $error[] = 'incorrect email or password!';
    }
  };
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Form</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="register.css">
</head>

<body>
  <!-- Center the form vertically and horizontally using Bootstrap -->
  <div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="form-container  p-4 rounded shadow">
      <form action="" method="post">
        <h3 class="mb-4 text-center">Login Now</h3>
        <?php if (!empty($_GET['blocked'])) { ?>
          <div class="alert alert-danger">
            Your account has been blocked by an administrator.
          </div>
        <?php
        } ?>
        <?php
        if (isset($error)) {
          foreach ($error as $error) {
            echo '<span class= "error-msg">' . $error . '</span>';
          };
        };
        ?>
        <div class="mb-3">
          <input type="email" name="email" required placeholder="Enter your email" class="form-control">
        </div>
        <div class="mb-3">
          <input type="password" name="password" required placeholder="Enter your password" class="form-control">
        </div>
        <div class="d-grid mb-3">
          <input type="submit" name="submit" value="Login Now" class="btn btn-primary">
        </div>
        <p class="text-center">Don't have an account? <a href="register.php" class="link1" style="color: #4682B4;">Register Now</a></p>
        <p class="text-center">
          <a href="#" class="link1" style="color: #4682B4;">Forgot your password?</a>
        </p>
      </form>
    </div>
  </div>

  <!-- Bootstrap JS (Popper included) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>