<?php

include '../includes/db.php';
include '../includes/header.php';

if(!isset($_SESSION['user_id'])){

    header("Location: ../auth/login.php");
    exit();
}

$userId = $_SESSION['user_id'];

$totalCars = $conn->query("
SELECT COUNT(*) total
FROM cars
WHERE user_id=$userId
")->fetch_assoc()['total'];

$availableCars = $conn->query("
SELECT COUNT(*) total
FROM cars
WHERE user_id=$userId
AND status='available'
")->fetch_assoc()['total'];

$soldCars = $conn->query("
SELECT COUNT(*) total
FROM cars
WHERE user_id=$userId
AND status='sold'
")->fetch_assoc()['total'];

$favorites = $conn->query("
SELECT COUNT(*) total
FROM favorites
")->fetch_assoc()['total'];

$chartLabels = [];
$viewData = [];
$messageData = [];

$carsChart = $conn->query("
SELECT id, make, model
FROM cars
WHERE user_id=$userId
");

while($row = $carsChart->fetch_assoc()){

    $carId = $row['id'];

    $chartLabels[] =
    $row['make'].' '.$row['model'];

    $views = $conn->query("
    SELECT COUNT(*) total
    FROM car_views
    WHERE car_id=$carId
    ")->fetch_assoc()['total'];

    $messages = $conn->query("
    SELECT COUNT(*) total
    FROM messages
    WHERE car_id=$carId
    ")->fetch_assoc()['total'];

    $viewData[] = $views;
    $messageData[] = $messages;
}

?>

<div class="container py-4">

<h2 class="mb-4">

Dashboard

</h2>

<div class="row">

<div class="col-md-3 mb-3">

<div class="card shadow border-0">

<div class="card-body text-center">

<h3>

<?php echo $totalCars; ?>

</h3>

<p>Total Listings</p>

</div>

</div>

</div>

<div class="col-md-3 mb-3">

<div class="card shadow border-0">

<div class="card-body text-center">

<h3>

<?php echo $availableCars; ?>

</h3>

<p>Available Cars</p>

</div>

</div>

</div>

<div class="col-md-3 mb-3">

<div class="card shadow border-0">

<div class="card-body text-center">

<h3>

<?php echo $soldCars; ?>

</h3>

<p>Sold Cars</p>

</div>

</div>

</div>

<div class="col-md-3 mb-3">

<div class="card shadow border-0">

<div class="card-body text-center">

<h3>

<?php echo $favorites; ?>

</h3>

<p>Favorites</p>

</div>

</div>

</div>

</div>

<div class="card shadow mt-4">

<div class="card-body">

<h4>Quick Actions</h4>

<a
href="post_car.php"
class="btn btn-primary m-1"
>
Post Car
</a>

<a
href="my_cars.php"
class="btn btn-success m-1"
>
My Listings
</a>

<a
href="../messages/inbox.php"
class="btn btn-warning m-1"
>
Messages
</a>

<a
href="profile.php"
class="btn btn-dark m-1"
>
Profile
</a>

<a
href="settings.php"
class="btn btn-secondary m-1"
>

Settings

</a>

</div>

</div>

<h3 class="mt-5">

Recent Listings

</h3>

<div class="card shadow">

<div class="card-body">

<?php

$cars = $conn->query("
SELECT *
FROM cars
WHERE user_id=$userId
ORDER BY id DESC
LIMIT 5
");

while($car = $cars->fetch_assoc()){

?>

<div class="border-bottom py-3">

<h5>

<?php echo $car['make']; ?>

<?php echo $car['model']; ?>

</h5>

<p>

KES <?php
echo number_format(
$car['price']
);
?>

</p>

</div>

<?php } ?>

</div>

</div>

<div class="card shadow mt-4">

<div class="card-body">

<h4>

Seller Analytics

</h4>

<canvas id="analyticsChart"></canvas>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx =
document.getElementById(
'analyticsChart'
);

new Chart(ctx, {

type: 'bar',

data: {

labels:

<?php
echo json_encode(
$chartLabels
);
?>,

datasets: [

{
label: 'Views',

data:

<?php
echo json_encode(
$viewData
);
?>,

borderWidth: 1
},

{
label: 'Messages',

data:

<?php
echo json_encode(
$messageData
);
?>,

borderWidth: 1
}

]

},

options: {

responsive: true,

plugins: {

legend: {

position: 'top'

}

}

}

});

</script> 


<?php include '../includes/footer.php'; ?>