<?php
session_start();
include 'configuration.php';


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Verification Pending</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet" />
    <style>
        body {
            background: linear-gradient(to right, #0C4F86, #92C2D8);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            font-family: sans-serif;
        }

        .card {
            background: rgba(255, 255, 255, 0.15);
            border: none;
            color: #fff;
            border-radius: 8px;
            padding: 2rem;
            text-align: center;
            max-width: 400px;
        }

        .card h1 {
            margin-bottom: 1rem;
        }
    </style>
</head>

<body>
    <div class="card">
        <h1>You Are Blocked</h1>
        <p>Your account has been blocked by the administrator.<br>
            You cannot access your dashboard at this time.</p>

        <a href="logout.php" class="btn btn-light mt-3">Log Out</a>
    </div>
</body>

</html>