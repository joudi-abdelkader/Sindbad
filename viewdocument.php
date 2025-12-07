<?php
include 'configuration.php';
session_start();

if (empty($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}


if (!isset($_GET['user_id'])) {
  echo 'No host selected.';
  exit();
}

$user_id = intval($_GET['user_id']);


$sql = "
    SELECT hi.picture,
           hi.verification_documents,
           u.full_name
    FROM host_info AS hi
    JOIN users      AS u  ON hi.user_id = u.user_id
    WHERE hi.user_id = $user_id
";
$res = mysqli_query($con, $sql);
if (!$res || mysqli_num_rows($res) === 0) {
    echo 'Host not found.';
    exit();
}
$row      = mysqli_fetch_assoc($res);
$picPath  = htmlspecialchars($row['picture']);
$docPath  = htmlspecialchars($row['verification_documents']);
$fullName = htmlspecialchars($row['full_name']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Documents for <?= $fullName ?></title>
  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet"
  >
  <link rel="stylesheet" href="admin.css">
</head>
<body class="host-verify">

  <div class="container py-5">
  <div class="card-body text-center">
    <h1 class="mb-4">Verification Documents for <?= $fullName ?></h1>
  </div>
    <div class="row">
      <div class="col-md-6 text-center mb-3">
        <h5>Picture</h5>
        <img src="<?= $picPath ?>"
             alt="Host picture"
             class="img-fluid rounded"
             style="max-height:400px;">
      </div>
      <div class="col-md-6 text-center mb-3">
        <h5>Verification Document</h5>
        <iframe src="<?= $docPath ?>"
                width="100%"
                height="400"
                frameborder="0">
          Your browser doesn’t support embedded documents.
        </iframe>
      </div>
    </div>
    <a href="verifyhost.php" class="btn btn-back mt-4">← Back to list</a>
  </div>

  <!-- Bootstrap JS -->
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
  ></script>
</body>
</html>
