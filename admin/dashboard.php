<?php

include '../includes/db.php';

if(!isset($_SESSION['user_id'])){

if($_SESSION['role'] != 'admin'){

    die("Access denied");
}

    header("Location: ../auth/login.php");

    exit();
}

$totalCars =
$conn->query("
SELECT COUNT(*) as total
FROM cars
")->fetch_assoc()['total'];

$totalUsers =
$conn->query("
SELECT COUNT(*) as total
FROM users
")->fetch_assoc()['total'];

$featuredCars =
$conn->query("
SELECT COUNT(*) as total
FROM cars
WHERE featured=1
")->fetch_assoc()['total'];

$totalPayments =
$conn->query("
SELECT SUM(amount) as total
FROM payments
WHERE status='paid'
")->fetch_assoc()['total'];

$latestCars = $conn->query("
SELECT *
FROM cars
ORDER BY id DESC
LIMIT 5
");

$monthlyListings = [];

$months = [
    "Jan",
    "Feb",
    "Mar",
    "Apr",
    "May",
    "Jun",
    "Jul",
    "Aug",
    "Sep",
    "Oct",
    "Nov",
    "Dec"
];

$listingsQuery = $conn->query("

SELECT
MONTH(created_at) as month,
COUNT(*) as total

FROM cars

GROUP BY MONTH(created_at)

ORDER BY month ASC

");

while($row = $listingsQuery->fetch_assoc()){

    $monthlyListings[] = $row['total'];
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Dashboard</title>

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../style.css">
<link rel="icon" type="image/png" href="../assets/images/favicon.png">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body class="bg-light">

<div class="container-fluid">

<div class="row">

<!-- SIDEBAR -->

<div class="col-md-2 bg-dark text-white min-vh-100 p-3">

<h3 class="fw-bold mb-4">

Admin Panel

</h3>

<ul class="nav flex-column">

<li class="nav-item mb-3">

<a
href="dashboard.php"
class="nav-link text-white"
>

<i class="fa fa-chart-line"></i>

Dashboard

</a>

</li>

<li class="nav-item mb-3">

<a
href="index.php"
class="nav-link text-white"
>

<i class="fa fa-car"></i>

Manage Cars

</a>

</li>

<li class="nav-item mb-3">

<a
href="users.php"
class="nav-link text-white"
>

<i class="fa fa-users"></i>

Users

</a>

</li>

<li class="nav-item mb-3">

<a
href="../auth/logout.php"
class="nav-link text-danger"
>

<i class="fa fa-sign-out-alt"></i>

Logout

</a>

</li>

</ul>

</div>

<!-- MAIN CONTENT -->

<div class="col-md-10 p-4">

<h2 class="fw-bold mb-4">

Analytics Dashboard 📊

</h2>

<!-- STATS -->

<div class="row">

<!-- TOTAL CARS -->

<div class="col-md-3 mb-4">

<div class="card shadow border-0 stat-card">

<div class="card-body">

<h6 class="text-muted">

Total Cars

</h6>

<h2 class="fw-bold">

<?php echo $totalCars; ?>

</h2>

<i class="fa fa-car stat-icon"></i>

</div>

</div>

</div>

<!-- USERS -->

<div class="col-md-3 mb-4">

<div class="card shadow border-0 stat-card">

<div class="card-body">

<h6 class="text-muted">

Users

</h6>

<h2 class="fw-bold">

<?php echo $totalUsers; ?>

</h2>

<i class="fa fa-users stat-icon"></i>

</div>

</div>

</div>

<!-- FEATURED -->

<div class="col-md-3 mb-4">

<div class="card shadow border-0 stat-card">

<div class="card-body">

<h6 class="text-muted">

Featured Cars

</h6>

<h2 class="fw-bold">

<?php echo $featuredCars; ?>

</h2>

<i class="fa fa-star stat-icon"></i>

</div>

</div>

</div>

<!-- PAYMENTS -->

<div class="col-md-3 mb-4">

<div class="card shadow border-0 stat-card">

<div class="card-body">

<h6 class="text-muted">

Revenue

</h6>

<h2 class="fw-bold">

KES
<?php echo number_format($totalPayments ?? 0); ?>

</h2>

<i class="fa fa-money-bill stat-icon"></i>

</div>

</div>

</div>

</div>

<!-- CHARTS -->

<div class="row mt-4">

<!-- LISTINGS CHART -->

<div class="col-md-8 mb-4">

<div class="card shadow border-0">

<div class="card-body">

<h4 class="fw-bold mb-4">

Monthly Listings

</h4>

<canvas id="listingsChart"></canvas>

</div>

</div>

</div>

<!-- QUICK STATS -->

<div class="col-md-4 mb-4">

<div class="card shadow border-0 h-100">

<div class="card-body">

<h4 class="fw-bold mb-4">

Quick Insights

</h4>

<div class="mb-4">

<h6 class="text-muted">

Approved Cars

</h6>

<h3 class="fw-bold">

<?php

$approved =
$conn->query("
SELECT COUNT(*) as total
FROM cars
WHERE status='approved'
")->fetch_assoc()['total'];

echo $approved;

?>

</h3>

</div>

<div class="mb-4">

<h6 class="text-muted">

Pending Approval

</h6>

<h3 class="fw-bold">

<?php

$pending =
$conn->query("
SELECT COUNT(*) as total
FROM cars
WHERE status='pending'
")->fetch_assoc()['total'];

echo $pending;

?>

</h3>

</div>

<div>

<h6 class="text-muted">

Featured Revenue

</h6>

<h3 class="fw-bold text-success">

KES
<?php echo number_format($totalPayments ?? 0); ?>

</h3>

</div>

</div>

</div>

</div>

</div>

<!-- RECENT LISTINGS -->

<div class="card shadow border-0 mt-4">

<div class="card-body">

<h4 class="fw-bold mb-4">

Recent Listings

</h4>

<div class="table-responsive">

<table class="table table-hover">

<thead>

<tr>

<th>ID</th>
<th>Car</th>
<th>Price</th>
<th>Status</th>
<th>Date</th>

</tr>

</thead>

<tbody>

<?php while($car = $latestCars->fetch_assoc()) { ?>

<tr>

<td>

<?php echo $car['id']; ?>

</td>

<td>

<?php echo $car['make']; ?>
<?php echo $car['model']; ?>

</td>

<td>

KES
<?php echo number_format($car['price']); ?>

</td>

<td>

<?php if($car['status'] == 'approved') { ?>

<span class="badge bg-success">

Approved

</span>

<?php } else { ?>

<span class="badge bg-warning">

Pending

</span>

<?php } ?>

</td>

<td>

<?php echo date(
'd M Y',
strtotime($car['created_at'])
); ?>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

</div>

</div>

</body>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx =
document.getElementById('listingsChart');

new Chart(ctx, {

type: 'line',

data: {

labels: <?php echo json_encode($months); ?>,

datasets: [{

label: 'Car Listings',

data:
<?php echo json_encode($monthlyListings); ?>,

borderWidth: 3,

tension: 0.4,

fill: true

}]

},

options: {

responsive:true,

plugins: {

legend: {

display:true

}

},

scales: {

y: {

beginAtZero:true

}

}

}

});

</script>

</html>