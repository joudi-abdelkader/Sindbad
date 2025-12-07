<?php
include "configuration.php";
session_start();

if (empty($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}

if (isset($_POST['next'])) {
  $_SESSION['gender'] = $_POST['gender'];
  $_SESSION['birth_date'] = $_POST['birthdate'];
  $_SESSION['first_language'] = $_POST['first_language'];
  $_SESSION['second_language'] = $_POST['second_language'];
  $_SESSION['whatsapp_link'] = $_POST['phone']; 

  // Picture upload
  $target_dir = 'img/';
  $target_file = $target_dir . basename($_FILES["picture"]["name"]);
  $uploadOk = 1;
  $_SESSION['picture'] = $target_file;

  header("Location:hostcompleteregistration.php");
  exit();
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
    rel="stylesheet">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="host.css">
</head>

<body class="host-signup">
  <div class="container-fluid h-100">
    <div class="row justify-content-center align-items-center min-vh-100">
      <div class="col-11 col-md-8 col-lg-5">
        <!-- Translucent Card for the Form -->
        <div class="card host-form-card">
          <div class="card-body">
            <h3 class="mb-4 text-center">Host</h3>

            <form method="POST" enctype="multipart/form-data">
              <!-- Gender -->
              <div class="mb-3">
                <label for="gender" class="form-label">Gender:</label>
                <select class="form-select" id="gender" name="gender">
                  <option value="" selected disabled>Choose your gender</option>
                  <option value="male">Male</option>
                  <option value="female">Female</option>
                  <option value="other">Other</option>
                </select>
              </div>

              <!-- Birth Date -->
              <div class="mb-3">
                <label for="birthdate" class="form-label">Birth Date:</label>
                <input type="date" class="form-control" id="birthdate" name="birthdate">
              </div>

              <!-- Language Spoken -->
              <div class="mb-3">
                <label for="language" class="form-label">First Language:</label>
                <select class="form-select" id="language" name="first_language">
                  <option value="" selected disabled>Choose your first language</option>
                  <?php
                  $sqllanguage = 'Select * from languages ';
                  $result = mysqli_query($con, $sqllanguage);
                  if ($result) {
                    while ($row = mysqli_fetch_assoc($result)) {
                      echo "<option value='{$row['language_id']}'>" . $row['language_name'] . "</option>";
                    }
                  }
                  ?>
                </select>
              </div>
              <div class="mb-3">
                <label for="language" class="form-label">Second Language:</label>
                <select class="form-select" id="language" name="second_language">
                  <option value="" selected disabled>Choose your second language</option>
                  <?php
                  $sqllanguage = 'Select * from languages ';
                  $result = mysqli_query($con, $sqllanguage);
                  if ($result) {
                    while ($row = mysqli_fetch_assoc($result)) {
                      echo "<option value='{$row['language_id']}'>" . $row['language_name'] . "</option>";
                    }
                  }
                  ?>
                </select>
              </div>

              <!-- Whatsapp link -->
              <div class="mb-3">
                <label for="phone" class="form-label">Phone Number:</label>
                <input type="tel" class="form-control" id="phone" name="phone" placeholder="https://wa.me/1234567890" required>
              </div>

              <!-- Picture -->
              <div class="mb-3">
                <label for="picture" class="form-label">Your Picture:</label>
                <input type="file" class="form-control" id="picture" name="picture" required>
              </div>

              <!-- Next Button -->
              <div class="text-end mt-4">
                <button type="submit" class="btn btn-light" name="next">Next</button>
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