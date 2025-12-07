<?php
if (isset($_SESSION['role']) && $_SESSION['role'] === 'traveler') {
    $uid = (int)$_SESSION['id'];
    $r = mysqli_query($con, "SELECT is_blocked FROM traveler_info WHERE user_id = $uid LIMIT 1");
    if ($r && mysqli_fetch_assoc($r)['is_blocked']) {
        header('Location: blocked.php');
        exit();
    }
} elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'host') {
    $uid = (int)$_SESSION['id'];
    $r = mysqli_query($con, "SELECT is_blocked FROM host_info WHERE user_id = $uid LIMIT 1");
    if ($r && mysqli_fetch_assoc($r)['is_blocked']) {
        header('Location: blocked.php');
        exit();
    }
}