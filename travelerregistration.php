<?php
include "configuration.php";
session_start();

if (empty($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}

if (isset($_POST['submit'])) {
  $gender = $_POST['gender'];
  $phone = $_POST['phone'];  
  $target_dir = 'img/';
  $target_file = $target_dir . basename($_FILES["picture"]["name"]);
  $uploadOk = 1;
  $sql = "INSERT INTO traveler_info 
    (gender, picture, whatsapp_link, user_id)
    VALUES (
      '$gender',
      '$target_file',
      '$phone',
      '{$_SESSION['id']}'
    )";
  if (mysqli_query($con, $sql)) {
    $user_id = $_SESSION['id'];
    $update_role = "UPDATE users SET role = 'traveler' WHERE user_id = '$user_id'";
    mysqli_query($con, $update_role);
    $_SESSION['role'] = 'traveler';
    header("Location: travelerhomepage.php");
    exit();
  } else {
    echo "Error: " . mysqli_error($con);
  }
  
}

  

 
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Host Form</title>
  <!-- Bootstrap CSS -->
  <link 
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
    rel="stylesheet"
  >
  <!-- Custom CSS -->
  <link rel="stylesheet" href="traveler.css">
</head>
<body class="traveler-signup">

  <div class="container-fluid h-100">
    <div class="row justify-content-center align-items-center min-vh-100">
      <div class="col-11 col-md-8 col-lg-5">
        <!-- Translucent Card for the Form -->
        <div class="card traveler-form-card">
          <div class="card-body">
            <h3 class="mb-4 text-center">Traveler</h3>
            
            <form method="POST" enctype="multipart/form-data">
              <!-- Gender -->
              <div class="mb-3">
                <label for="gender" class="form-label">Gender:</label>
                <select class="form-select" id="gender">
                  <option value="" selected disabled>Choose your gender</option>
                  <option value="male">Male</option>
                  <option value="female">Female</option>
                  
                </select>
              </div>
              
              <!-- Whatsapp link -->
              <div class="mb-3">
                <label for="phone" class="form-label">Phone Number:</label>
                <input type="tel" class="form-control" id="phone" placeholder="https://wa.me/1234567890" name="phone" required>
              </div>

              <!-- Picture -->
              <div class="mb-3">
                <label for="picture" class="form-label">Your Picture:</label>
                <input type="file" class="form-control" id="picture" name="picture" required>
              </div>
              
              <!-- Submint Button -->
              <div class="text-end mt-4">

                <button type="submit" class="btn btn-light" name="submit">submit</button>
             
        </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS (Popper included) -->
  <script 
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js">
  </script>
</body>
</html>
