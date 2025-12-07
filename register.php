<?php
include 'configuration.php';
session_start();
if (isset($_POST['submit'])) {
  $name = $_POST['name'];
  $email = mysqli_real_escape_string($con, $_POST['email']);
  $password = md5($_POST['password']);
  $cpassword = md5($_POST['cpassword']);
  $sql = "SELECT * from users where email='$email' && password='$password'";
  $result = mysqli_query($con, $sql);
  if (mysqli_num_rows($result) > 0) {
    $error[] = 'user already exist!';
  } else {
    if ($password != $cpassword) {
      $error[] = 'password not matched!';
    } elseif (!preg_match('/^(?=.*[A-Za-z])(?=.*\d)(?=.*[^A-Za-z\d]).{8,}$/', $_POST['password'])) {
      $error[] = 'Password must be at least 8 characters and include a letter, a number, and a special character.';
    } else {
      $sql2 = "INSERT INTO users(full_name,email,password) VALUES('$name','$email','$password')";
      mysqli_query($con, $sql2);
      $id = mysqli_insert_id($con);
      $_SESSION['name'] = $name;
      $_SESSION['user_email'] = $email;
      $_SESSION['id'] = $id;







      header('location:homepage.php');
      exit();
    }
  }
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register Form</title>
  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="register.css">
</head>

<body>
  <!-- Center the form vertically and horizontally -->
  <div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="form-container  p-4 rounded shadow">
      <form action="" method="post">
        <h3 class="mb-4 text-center">Register Now</h3>
        <?php
        if (isset($error)) {
          foreach ($error as $error) {
            echo '<span class= "error-msg">' . $error . '</span>';
          };
        };
        ?>
        <div class="mb-3">
          <input type="text" name="name" required placeholder="Enter your name" class="form-control">
        </div>
        <div class="mb-3">
          <input type="email" name="email" required placeholder="Enter your email" class="form-control">
        </div>
        <div class="mb-3">
          <input type="password" name="password" required placeholder="Enter your password" class="form-control">
        </div>
        <div class="mb-3">
          <input type="password" name="cpassword" required placeholder="Confirm your password" class="form-control">
        </div>
        <div class="d-grid mb-3">
          <input type="submit" name="submit" value="Register Now" class="btn btn-primary">
        </div>
        <p class="text-center">Already have an account? <a href="login.php" class="link1" style="color: #4682B4;">Login Now</a></p>
      </form>
    </div>
  </div>

  <!-- Bootstrap JS (Popper included) -->
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js">
  </script>
</body>

</html>