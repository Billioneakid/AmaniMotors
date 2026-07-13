<?php


require_once __DIR__.'/db.php';

if(session_status() === PHP_SESSION_NONE){

    session_start();
}

?>

<?php

$unreadMessages = 0;

if(
isset($_SESSION['user_id'])
&&
isset($conn)
){

    $uid = (int)$_SESSION['user_id'];

    $countQuery = $conn->query("

    SELECT COUNT(*) as total

    FROM messages

    WHERE

    receiver_id = $uid

    AND

    is_read = 0

    ");

    if($countQuery){

        $unreadMessages =
        $countQuery->fetch_assoc()['total'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>AmaniMotors</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="/car_marketplace/style.css">

<link rel="icon" type="image/png" href="/car_marketplace/assets/images/favicon.png">


<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">

<div class="container">

<a
class="navbar-brand d-flex align-items-center"
href="/car_marketplace/"
>

     <img src="/car_marketplace/assets/images/logo-light.png"
         alt="AmaniMotors"
         class="site-logo me-2"
         >


       <span class="fw-bold">

       AmaniMotors
       
       </span>  

</a>

<button
class="navbar-toggler"
type="button"
data-bs-toggle="collapse"
data-bs-target="#navbarNav"
>

<span class="navbar-toggler-icon"></span>

</button>

<div
class="collapse navbar-collapse"
id="navbarNav"
>

<ul class="navbar-nav ms-auto align-items-lg-center">

<li class="nav-item">

<a
class="nav-link"
href="/car_marketplace/"
>

Home

</a>

</li>

<?php if(isset($_SESSION['user_id'])) { ?>

<li class="nav-item">

<a
class="nav-link"
href="/car_marketplace/dashboard/post_car.php"
>

Sell Car

</a>

</li>

<li class="nav-item">

<a
class="nav-link"
href="/car_marketplace/dashboard/"
>

Dashboard

</a>

</li>

<li class="nav-item">


<a
class="nav-link"
href="/car_marketplace/favorites.php"
>

Favorites

</a>

</li>

<li class="nav-item">

<a
class="nav-link"
href="/car_marketplace/messages/index.php"
>

Messages

<?php if($unreadMessages > 0){ ?>

<span class="badge bg-danger">

<?php echo $unreadMessages; ?>

</span>

<?php } ?>

</a> 

</li>

<li class="nav-item">

<a
class="nav-link"
href="/car_marketplace/dashboard/my_cars.php"
>

My Listings

</a>

</li>

<li class="nav-item">

<a
class="nav-link"
href="/car_marketplace/dashboard/apply_dealer.php"
>

Become Dealer

</a>

</li>

<?php if(
isset($_SESSION['role'])
&&
$_SESSION['role'] == 'admin'
) { ?>

<li class="nav-item">

<a
class="nav-link"
href="/car_marketplace/admin/dashboard.php"
>

Admin

</a>

</li>

<?php } ?>

<li class="nav-item ms-lg-3">

<a
href="/car_marketplace/auth/logout.php"
class="btn btn-danger"
>

Logout

</a>

</li>

<?php } else { ?>

<li class="nav-item">

<a
class="nav-link"
href="/car_marketplace/auth/login.php"
>

Login

</a>

</li>

<li class="nav-item ms-lg-2">

<a
href="/car_marketplace/auth/register.php"
class="btn btn-warning"
>

Register

</a>

</li>

<?php } ?>

</ul>

</div>

</div>

</nav>