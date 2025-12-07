<?php
include "configuration.php";
session_start();
if (empty($_SESSION['id'])) {
  header('Location: login.php');
  exit();
}

if (isset($_POST['submit'])) {
  $country_id = $_POST['country'];
  $city_id = $_POST['city'];
  $offer_room = (int) $_POST['offer_room'];
  $tour_price = $_POST['tour_price'];
  $description = mysqli_real_escape_string($con, $_POST['description']);


  
  $target_dir = 'img/';
  $target_file = $target_dir . basename($_FILES["document"]["name"]);
  $uploadOk = 1;



  $sql = "INSERT INTO host_info 
    (gender, birth_date, first_language_id, second_language_id, whatsapp_link, picture, country_id, city_id, offer_room, tour_price_perday, description, verification_documents, user_id)
    VALUES (
      '{$_SESSION['gender']}',
      '{$_SESSION['birth_date']}',
      '{$_SESSION['first_language']}',
      '{$_SESSION['second_language']}',
      '{$_SESSION['whatsapp_link']}',
      '{$_SESSION['picture']}',
      '$country_id',
      '$city_id',
      '$offer_room',
      '$tour_price',
      '$description',
      '$target_file',
      '{$_SESSION['id']}'
    )";
  if (mysqli_query($con, $sql)) {
    $user_id = $_SESSION['id'];
    $update_role = "UPDATE users SET role = 'host' WHERE user_id = '$user_id'";
    mysqli_query($con, $update_role);
    $_SESSION['role'] = 'host';
    header("Location: hosthomepage.php");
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
  <title>Host Request</title>
  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="host.css">
</head>

<body class="host-request">

  <div class="container-fluid h-100">
    <div class="row justify-content-center align-items-center min-vh-100">
      <div class="col-11 col-md-8 col-lg-5">
        <!-- Translucent Card for the Form -->
        <div class="card host-form-card">
          <div class="card-body">
            <h3 class="mb-4 text-center">Host</h3>

            <form method="POST" enctype="multipart/form-data">
              <!-- Country -->
              <div class="mb-3">
                <label for="country" class="form-label">Country:</label>
                <select class="form-select" id="country" name="country">
                  <option value="" selected disabled>Choose your Country</option>
                  <?php
                  $sqlcountry = 'SELECT * FROM countries';
                  $result = mysqli_query($con, $sqlcountry);
                  if ($result) {
                    while ($row = mysqli_fetch_assoc($result)) {
                      echo "<option value='{$row['country_id']}'>"
                        . $row['country_name']
                        . "</option>";
                    }
                  }
                  ?>
                </select>
              </div>

              <!-- City -->
              <div class="mb-3">
                <label for="city" class="form-label">City:</label>
                <select class="form-select" id="city" name="city">
                  <option value="" selected disabled>Choose your City</option>
                  <?php
                  // pull all cities, but tag each with its country_id
                  $sqlcity = 'SELECT * FROM cities';
                  $result = mysqli_query($con, $sqlcity);
                  if ($result) {
                    while ($row = mysqli_fetch_assoc($result)) {
                      echo "<option value='{$row['city_id']}' "
                        . "data-country='{$row['country_id']}'>"
                        . $row['city_name']
                        . "</option>";
                    }
                  }
                  ?>
                </select>
              </div>

              <!-- Offers Room -->
              <div class="mb-3">
                <label for="offersRoom" class="form-label">Offers Room:</label>
                <select class="form-select" id="offersRoom" name="offer_room">
                  <option value="" selected disabled>Select</option>
                  <option value="1">Yes</option>
                  <option value="0">No</option>
                </select>
              </div>

              <!-- Price Per Day -->
              <div class="mb-3">
                <label for="pricePerDay" class="form-label">Price Per Day:</label>
                <input type="number" class="form-control" id="pricePerDay" placeholder="e.g., 50" name="tour_price" required>
              </div>

              <!-- Hosting Description -->
              <div class="mb-3">
                <label for="hostingDescription" class="form-label">Hosting description:</label>
                <textarea class="form-control" id="hostingDescription" rows="3" placeholder="Describe your hosting..." name="description" required></textarea>
              </div>

              <!-- Verification Documents -->
              <div class="mb-3">
                <label for="verificationDocs" class="form-label">Verification Documents:</label>
                <input type="file" name="document" class="form-control" required>
              </div>

              <!-- Submit Button -->
              <div class="d-flex justify-content-between align-items-center mt-4">
                <a href="hostregistration.php" class="btn btn-light">Back</a>
                <button type="submit" class="btn btn-light px-4" name="submit">
                  Submit Request
                </button>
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
  <!-- simple JS to filter cities by country -->
  <script>
    document.getElementById('country').addEventListener('change', function() {
      var countryId = this.value;
      var citySelect = document.getElementById('city');
      for (var i = 0; i < citySelect.options.length; i++) {
        var opt = citySelect.options[i];
        // keep the placeholder
        if (!opt.getAttribute('data-country')) {
          opt.style.display = '';
        } else if (opt.getAttribute('data-country') === countryId) {
          opt.style.display = '';
        } else {
          opt.style.display = 'none';
        }
      }
      citySelect.selectedIndex = 0;
    });
  </script>
</body>

</html>