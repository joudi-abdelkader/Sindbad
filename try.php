<?php
include "configuration.php";
date_default_timezone_set('Asia/Beirut');
$con = mysqli_connect("localhost", "root", "", "travel_hosting");

// DEBUG: Show PHP time and MySQL time
echo "PHP time: " . date('Y-m-d H:i:s') . "<br>";
$mysql_time = mysqli_query($con, "SELECT NOW() AS mysql_now");
echo "MySQL time: " . mysqli_fetch_assoc($mysql_time)['mysql_now'] . "<br>";

// DEBUG: Show all pending requests and their deadlines
$result = mysqli_query($con, "SELECT request_id, payment_deadline FROM stay_requests WHERE request_status = 'pending'");
while ($row = mysqli_fetch_assoc($result)) {
    echo "Request #" . $row['request_id'] . " - Deadline: " . $row['payment_deadline'] . "<br>";
}

// Try to cancel
mysqli_query($con, "
  UPDATE stay_requests
    SET request_status = 'cancelled'
  WHERE request_status = 'pending'
    AND payment_deadline < NOW()
");

echo "<br>" . mysqli_affected_rows($con) . " request(s) cancelled.";
?>
