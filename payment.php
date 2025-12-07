<?php

include "configuration.php";
session_start();

if (empty($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['request_id'])) {
    echo "No request specified.";
    exit();
}
include 'blocktraveler.php';
$requestId = (int)$_GET['request_id'];

$sql = "
  SELECT
    r.arrival_date,
    r.leaving_date,
    r.total_amount,
    u.full_name    AS host_name,
    c.country_name,
    ci.city_name
  FROM stay_requests AS r
  JOIN host_info   AS h  ON r.host_id    = h.user_id
  JOIN users       AS u  ON h.user_id    = u.user_id
  LEFT JOIN countries AS c  ON h.country_id = c.country_id
  LEFT JOIN cities    AS ci ON h.city_id    = ci.city_id
  WHERE r.request_id = $requestId
  LIMIT 1
";
$res = mysqli_query($con, $sql);
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $amount =floatval( $_POST['total_amount']);
    $platformfees = $amount * 0.05;
    $paid = 1;
    $now  = date('Y-m-d H:i:s');
    mysqli_query($con, "
    UPDATE stay_requests
       SET request_status = 'accepted'
     WHERE request_id= $requestId
");
    $insert="INSERT INTO payments (request_id, amount, is_paid, platform_fee, payment_timestamp)
     values ('$requestId','$amount', '$paid', '$platformfees','$now') ";

     mysqli_query($con, $insert) or die(mysqli_error($con));
     header('Location: travelerhomepage.php');
    exit();

}


?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Confirm and Pay – Sindbad</title>

  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet"/>
  <!-- Your Custom CSS -->
  <link rel="stylesheet" href="traveler.css"/>
</head>
<body style="background: linear-gradient(to right, #0C4F86, #92C2D8);" class="d-flex flex-column min-vh-100">

  <main class="flex-grow-1">
    <div class="container py-5">
        <?php 
                 if ($res && mysqli_num_rows($res) > 0) {
                while ($data = mysqli_fetch_assoc($res)) {
                ?>
      <div class="card mx-auto" style="max-width:600px; background: rgba(255,255,255,0.9);">
        <div class="card-body text-center">
          <h1 class="mb-4">Confirm and Pay</h1>
          
          <div class="text-start p-3 mb-4" style="background:white; border-radius:8px;">
            <h5>Booking Details</h5>
            <p><strong>Host:</strong> <?= htmlspecialchars($data['host_name']) ?></p>
            <p><strong>Location:</strong> <?= htmlspecialchars($data['city_name'] . ', ' . $data['country_name']) ?></p>
            <p><strong>Check-in:</strong> <?= date('F j, Y', strtotime($data['arrival_date'])) ?></p>
            <p><strong>Check-out:</strong> <?= date('F j, Y', strtotime($data['leaving_date'])) ?></p>
            <p><strong>Total Amount:</strong> $<?=htmlspecialchars($data['total_amount']) ?></p>
          </div>

          <h5 class="mb-3">Choose Payment Method</h5>
          <form method="POST" class="mb-3">
            <div class="d-flex justify-content-center gap-3 mb-4">
              <div class="form-check">
                <input class="form-check-input" type="radio" name="payment_method" id="omt" value="OMT" required>
                <label class="form-check-label" for="omt">OMT</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="payment_method" id="wish" value="Wish Money">
                <label class="form-check-label" for="wish">Wish Money</label>
              </div>
               <input type="hidden" name="total_amount" value="<?php echo htmlspecialchars($data['total_amount'])?>">
            </div>
            <button type="submit" class="btn btn-primary">Submit Payment</button>
          </form>

          <a href="payandstay.php" class="btn btn-secondary btn-sm">Cancel</a>
        </div>
      </div>
      <?php
                }
            }
            ?>
    </div>
  </main>

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
