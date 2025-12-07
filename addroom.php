<?php
include "configuration.php";
session_start();

if (empty($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}
if (isset($_GET['host_id']) && is_numeric($_GET['host_id'])) {
    $host_id = (int)$_GET['host_id'];
} else {
    $q = mysqli_query($con,"
  SELECT host_id
    FROM host_info
   WHERE user_id = $user_id
   LIMIT 1
");
$host_id = (int)mysqli_fetch_assoc($q)['host_id'];
}

if (isset($_POST['submit'])) {
    $description  = mysqli_real_escape_string($con, $_POST['description']);
    $price        = mysqli_real_escape_string($con, $_POST['price']);
    $maxGuests    = mysqli_real_escape_string($con, $_POST['max_guests']);

    $target_dir = 'img/';
    $target_file = $target_dir . basename($_FILES["document"]["name"]);
    $uploadOk = 1;

    $sql = "
      INSERT INTO rooms
        (host_id, room_images, room_description, room_price_pernight, max_guests)
      VALUES
        ('$host_id', '$target_file', '$description', '$price', '$maxGuests')
    ";
    if (! mysqli_query($con, $sql)) {
        die("DB error: " . mysqli_error($con));
    }
    mysqli_query(
        $con,
        "UPDATE host_info
          SET offer_room = 1
        WHERE host_id = '$host_id'"
    );

    header("Location: room.php?host_id={$host_id}");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Add Room</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet">
    <link rel="stylesheet" href="host.css">
</head>

<body class="host-request">

    <div class="container-fluid h-100">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-11 col-md-8 col-lg-5">
                <div class="card host-form-card">
                    <div class="card-body">
                        <h3 class="mb-4 text-center">Add a Room</h3>

                        <form method="POST" enctype="multipart/form-data">
                            <!-- Room Image -->
                            <div class="mb-3">
                                <label for="image" class="form-label">Room Image:</label>
                                <input
                                    type="file"
                                    name="document"
                                    id="image"
                                    class="form-control"
                                    required>
                            </div>

                            <!-- Room Description -->
                            <div class="mb-3">
                                <label for="description" class="form-label">Description:</label>
                                <textarea
                                    class="form-control"
                                    id="description"
                                    name="description"
                                    rows="3"
                                    placeholder="Describe your room..."
                                    required>
                </textarea>
                            </div>

                            <!-- Price Per Night -->
                            <div class="mb-3">
                                <label for="price" class="form-label">Price Per Night:</label>
                                <input
                                    type="number"
                                    class="form-control"
                                    id="price"
                                    name="price"
                                    placeholder="e.g., 30"
                                    required>
                            </div>

                            <!-- Max Guests -->
                            <div class="mb-3">
                                <label for="max_guests" class="form-label">Max Guests:</label>
                                <input
                                    type="number"
                                    class="form-control"
                                    id="max_guests"
                                    name="max_guests"
                                    placeholder="e.g., 2"
                                    required>
                            </div>

                            <!-- Submit -->
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <a href="hostprofile.php" class="btn btn-light">Back</a>
                                <button
                                    type="submit"
                                    class="btn btn-light px-4"
                                    name="submit">
                                    Add Room
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js">
    </script>
</body>

</html>