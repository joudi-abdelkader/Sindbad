<?php
include "configuration.php";
session_start();

if (empty($_SESSION['id'])) {
  header('Location: login.php');
  exit();
}
include 'blocktraveler.php';
 mysqli_query($con, "
    UPDATE stay_requests
       SET request_status = 'cancelled'
     WHERE request_status = 'pending'
       AND payment_deadline < NOW()
");
$affected = mysqli_affected_rows($con);
error_log("Expired $affected pending requests");
$travelerUserId = (int)$_SESSION['id'];

$roomId = isset($_GET['room_id']) ? (int)$_GET['room_id'] : null;
$roomPrice = 0.0;
if ($roomId) {
  $rq = mysqli_query(
    $con,
    "SELECT room_price_pernight
         FROM rooms
        WHERE room_id = $roomId
        LIMIT 1"
  );
  if ($rq && mysqli_num_rows($rq) > 0) {
    $rr = mysqli_fetch_assoc($rq);
    $roomPrice = (float)$rr['room_price_pernight'];
  }
}

if (!isset($_GET['host_id'])) {
  echo "No host selected.";
  exit();
}
$hostInfoId = (int)$_GET['host_id'];

$sql = "
  SELECT user_id AS host_user_id,
         tour_price_perday
    FROM host_info
   WHERE host_id = $hostInfoId
   LIMIT 1
";
$res = mysqli_query($con, $sql);
if (!$res || mysqli_num_rows($res) === 0) {
  echo "Host not found.";
  exit();
}
$row         = mysqli_fetch_assoc($res);
$hostUserId  = (int)$row['host_user_id'];
$pricePerDay = (float)$row['tour_price_perday'];

$sqlDates = "
  SELECT arrival_date, leaving_date
    FROM stay_requests
   WHERE host_id       = $hostUserId
     AND request_status IN ('accepted','confirmed','pending')
";
$dateRes = mysqli_query($con, $sqlDates);

$bookedDates = [];
while ($r = mysqli_fetch_assoc($dateRes)) {
  $start  = new DateTime($r['arrival_date']);
  $end    = (new DateTime($r['leaving_date']))->modify('+1 day');
  $period = new DatePeriod($start, new DateInterval('P1D'), $end);
  foreach ($period as $dt) {
    $bookedDates[] = $dt->format('Y-m-d');
  }
}
$bookedDates = array_values(array_unique($bookedDates));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  
  list($arrival, $departure) = explode(' - ', $_POST['stay_dates']);
  $arrival   = mysqli_real_escape_string($con, trim($arrival));
  $departure = mysqli_real_escape_string($con, trim($departure));
  $totalAmount = (float) $_POST['total_amount'];


  $now  = date('Y-m-d H:i:s');
  $status  = 'pending';
 
  $paymentDeadline = date('Y-m-d H:i:s', strtotime('+1 day'));

 
  if (!$roomId) {
    

    $insert = "
      INSERT INTO stay_requests
        (traveler_id, host_id, arrival_date, leaving_date,
         request_status, created_at, payment_deadline,total_amount)
      VALUES
        ($travelerUserId, $hostUserId,
         '$arrival', '$departure',
         '$status', '$now', '$paymentDeadline','$totalAmount')
    ";
    mysqli_query($con, $insert) or die(mysqli_error($con));


    header('Location: travelerhomepage.php');
    exit();
  } else {


    $insert1 = "
      INSERT INTO stay_requests
        (traveler_id, host_id,room_id, arrival_date, leaving_date,
         request_status, created_at, payment_deadline,total_amount)
      VALUES
        ($travelerUserId, $hostUserId,$roomId,
         '$arrival', '$departure',
         '$status', '$now', '$paymentDeadline','$totalAmount')
    ";
    mysqli_query($con, $insert1) or die(mysqli_error($con));


    header('Location: travelerhomepage.php');
    exit();
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Request a Stay</title>

  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet" />
  <!-- jQuery UI CSS -->
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css" />
  <!-- Your Custom Styles -->
  <link rel="stylesheet" href="traveler.css" />
</head>

<body style="background: linear-gradient(to right, #0C4F86, #92C2D8)">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="card bg-transparent border-0 text-center">
          <div class="card-body">
            <h1 class="mb-4 text-white">Request a Stay</h1>
            <div class="card calendar p-4">
              <h2 class="h5 mb-3">Select Your Stay Dates</h2>
              <form method="POST">
                <input type="hidden" name="total_amount" id="total_amount_input" value="0">
                <div class="mb-3">
                  <label for="checkin_checkout" class="form-label text-dark">
                    Check-in &amp; Check-out Dates:
                  </label>
                  <input
                    type="text"
                    id="checkin_checkout"
                    name="stay_dates"
                    required
                    placeholder="YYYY-MM-DD - YYYY-MM-DD"
                    class="form-control text-center" />
                </div>

                <p class="text-dark">
                  <strong>Host Price per Day ($):</strong>
                  <?= number_format($pricePerDay, 2) ?>
                </p>

                <?php if ($roomPrice > 0){ ?>
                  <p class="text-dark">
                    <strong>Room Price per Night ($):</strong>
                    <?= number_format($roomPrice, 2) ?>
                  </p>
                <?php }; ?>

                <p class="text-dark">
                  <strong>Total Price:</strong>
                  $<span id="total_price">0.00</span>
                </p>
                <button class="btn btn-primary px-4" type="submit">
                  Confirm Booking
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- jQuery + jQuery UI + Bootstrap Bundle -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    $(function() {
      // Injected from PHP
      let bookedDates = <?= json_encode($bookedDates) ?>;
      let pricePerDay = <?= json_encode($pricePerDay) ?>;
      let roomPrice = <?= json_encode($roomPrice) ?>;
      let checkinDate = null;
      let checkoutDate = null;

      $("#checkin_checkout").datepicker({
        numberOfMonths: 2,
        dateFormat: "yy-mm-dd",
        minDate: 0,
        showButtonPanel: true,

        beforeShowDay(date) {
          let d = $.datepicker.formatDate('yy-mm-dd', date);
          if (bookedDates.indexOf(d) !== -1) {
            return [false, 'booked', 'Already booked'];
          }
          let cls = "";
          if (checkinDate && checkoutDate && d >= checkinDate && d <= checkoutDate) {
            cls = "range";
          }
          return [true, cls];
        },

        onSelect(date) {
          if (!checkinDate) {
            checkinDate = date;
            $(this).val(date + " - ");
          } else {
            checkoutDate = date;
            $(this).val(checkinDate + " - " + checkoutDate);
            $(this).datepicker("refresh");
            calculateTotal();
          }
        }
      });

      function calculateTotal() {
        if (!checkinDate || !checkoutDate) return;

        const start = new Date(checkinDate);
        const end = new Date(checkoutDate);
        const msPerDay = 1000 * 60 * 60 * 24;
        const days = Math.round((end - start) / msPerDay) + 1;

        const total = days * pricePerDay + days * roomPrice;
        $("#total_price").text(total.toFixed(2));    
        $("#total_amount_input").val(total.toFixed(2));
      }

    });
  </script>
</body>

</html>