

<?php 

error_reporting(E_ALL);
ini_set('display_errors',1);

include 'includes/db.php';

$conditions = ["cars.status='approved'"];

if(!empty($_GET['make'])){

    $make = $conn->real_escape_string($_GET['make']);

    $conditions[] = "cars.make='$make'";

}

if(isset($_GET['price'])){

    $price = (int)$_GET['price'];

    $conditions[] = "cars.price <= $price";

}

if(isset($_GET['min']) && isset($_GET['max'])){

    $min = (int)$_GET['min'];

    $max = (int)$_GET['max'];

    $conditions[] = "cars.price BETWEEN $min AND $max";

}

$where = implode(" AND ", $conditions);

$sql = "
SELECT
 cars.*,
  ci.image
FROM cars


LEFT JOIN car_images ci
ON ci.car_id = cars.id
AND ci.is_cover = 1

WHERE $where

ORDER BY cars.featured DESC, cars.id DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>AmaniMotors</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="style.css">

<link rel="icon" type="image/png" href="assets/images/favicon.png">

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">

<div class="container">

<a class="navbar-brand d-flex align-items-center" href="index.php">

<img
src="assets/images/logo-light.png"
alt="AmaniMotors"
height="52"
class="me-2"
>

<span class="fw-bold fs-4">
    
   AmaniMotors

</span>

</a>

<button class="navbar-toggler"
type="button"
data-bs-toggle="collapse"
data-bs-target="#navMenu">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse" id="navMenu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="index.php">
Home
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="dashboard/post_car.php">
Sell Car
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="auth/login.php">
Login
</a>
</li>

<li class="nav-item">

<a class="nav-link"
href="favorites.php">

Favorites

</a>

</li>



</ul>

</div>

</div>

</nav>

<!-- HERO SECTION -->

<section class="hero">

<div class="overlay">

<div class="container text-center text-white">

<h1 class="display-4 fw-bold">
Drive Your Dream Car
</h1>

<p class="lead">
Kenya's Trusted Car Marketplace
</p>

<form method="GET"
class="row justify-content-center mt-4">

<div class="col-md-3 mb-2">

<input
type="text"
id="liveSearch"
class="form-control form-control-lg"
placeholder="Search Toyota, BMW, Mercedes..."

>

</div>

<div class="col-md-3 mb-2">

<input
type="text"
name="location"
class="form-control form-control-lg"
placeholder="Nairobi, Mombasa..."
>

</div>

<div class="col-md-2 mb-2">

<button class="btn btn-warning btn-lg w-100">

Search

</button>

</div>

</form>

</div>

</div>

</section>

<!-- FILTERS -->

<!-- BRAND FILTER -->

<div class="container my-5">

<h3 class="fw-bold text-center mb-4">

Browse by Brand

</h3>

<div class="brand-grid">

<a href="?make=Toyota" class="brand-item">
<img src="assets/brands/toyota.png">
<span>Toyota</span>
</a>

<a href="?make=Mercedes-BENZ" class="brand-item">
<img src="assets/brands/mercedes.png">
<span>Mercedes</span>
</a>

<a href="?make=BMW" class="brand-item">
<img src="assets/brands/bmw.png">
<span>BMW</span>
</a>

<a href="?make=Ford" class="brand-item">
<img src="assets/brands/ford.png">
<span>Ford</span>
</a>

<a href="?make=Honda" class="brand-item">
<img src="assets/brands/honda.png">
<span>Honda</span>
</a>

<a href="?make=Nissan" class="brand-item">
<img src="assets/brands/nissan.png">
<span>Nissan</span>
</a>

</div>

</div>


<!-- PRICE FILTER -->

<div class="container mb-5">

<h3 class="fw-bold text-center mb-4">

Browse by Budget

</h3>

<div class="budget-buttons">

<a href="?price=500000" class="btn btn-outline-dark">

Below 500K

</a>

<a href="?min=500000&max=1000000" class="btn btn-outline-dark">

500K - 1M

</a>

<a href="?min=1000000&max=2000000" class="btn btn-outline-dark">

1M - 2M

</a>

<a href="?min=2000000&max=3000000" class="btn btn-outline-dark">

2M - 3M

</a>

<a href="?min=3000000&max=5000000" class="btn btn-outline-dark">

3M - 5M

</a>

<a href="?min=5000000" class="btn btn-dark">

5M+

</a>

</div>

</div>







<!-- CAR LISTINGS -->

<div class="col-lg-9">

<div class="row" id="carResults">

<?php while($car = $result->fetch_assoc()) { ?>

<div class="col-md-6 col-lg-4 mb-4">

<div class="card car-card shadow-sm h-100">

<img
src="uploads/<?php echo htmlspecialchars($car['image']); ?>"
class="card-img-top"
alt="<?php echo htmlspecialchars($car['make'].' '.$car['model']); ?>"
>

<div class="card-body">

<div class="favorite-btn-container">

<button
class="favorite-btn"
data-car="<?php echo $car['id']; ?>"
>

❤

</button>

</div>

<h5 class="fw-bold">

<?php echo $car['make']; ?>
<?php echo $car['model']; ?>

</h5>

<p class="text-muted mb-1">

📍 <?php echo $car['location']; ?>

</p>

<p class="text-muted">

<?php echo $car['year']; ?> •
<?php echo $car['fuel_type']; ?>

</p>

<h4 class="text-success fw-bold">

KES <?php echo number_format($car['price']); ?>

</h4>

<div class="d-grid gap-2 mt-3">

<a
href="car.php?id=<?php echo $car['id']; ?>"
class="btn btn-dark"
>

View Details

</a>

</div>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

</div>

</div>

<!-- FEATURED CARS -->

<div class="container mt-5">

<div class="d-flex
justify-content-between
align-items-center
mb-4">

<h2 class="fw-bold">

Featured Cars ⭐

</h2>

</div>

<div class="row">

<?php

$featured = $conn->query("

SELECT cars.*, car_images.image

FROM cars

LEFT JOIN car_images
ON cars.id = car_images.car_id

WHERE cars.featured=1

AND cars.status='approved'

AND (
    cars.featured_until IS NULL
    OR cars.featured_until > NOW()
)

GROUP BY cars.id

ORDER BY cars.id DESC

LIMIT 6

");

while($car = $featured->fetch_assoc()){

?>

<div class="col-md-6 col-lg-4 mb-4">

<div class="card featured-card shadow h-100">

<!-- BADGE -->

<div class="featured-badge">

Featured

</div>

<img
src="uploads/<?php echo htmlspecialchars($car['image']); ?>"
class="card-img-top"
alt="<?php echo htmlspecialchars($car['make'].' '.$car['model']); ?>"
>

<div class="card-body">

<h5 class="fw-bold">

<?php echo $car['make']; ?>
<?php echo $car['model']; ?>

</h5>

<p class="text-muted">

📍 <?php echo $car['location']; ?>

</p>

<h4 class="text-success fw-bold">

KES <?php echo number_format($car['price']); ?>

</h4>

<a
href="car.php?id=<?php echo $car['id']; ?>"
class="btn btn-dark w-100 mt-2"
>

View Details

</a>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

<!-- FOOTER -->

<footer class="bg-dark text-white mt-5 py-5">

<div class="container">

<div class="row">

<div class="col-md-4 mb-4">

<img
src="assets/images/logo-light.png"
height="70"
class="mb-3"
alt="AmaniMotors">

<p>

Kenya's trusted online marketplace for buying and selling vehicles.

</p>

</div>

<div class="col-md-4 mb-4">

<h5>

Quick Links

</h5>

<ul class="list-unstyled">

<li>

<a href="index.php" class="text-white text-decoration-none">

Home

</a>

</li>

<li>

<a href="dashboard/post_car.php" class="text-white text-decoration-none">

Sell Car

</a>

</li>

<li>

<a href="favorites.php" class="text-white text-decoration-none">

Favorites

</a>

</li>

<li>

<a href="auth/login.php" class="text-white text-decoration-none">

Login

</a>

</li>

</ul>

</div>

<div class="col-md-4 mb-4">

<h5>

Contact

</h5>

<p>

📧 info@amanimotors.co.ke

</p>

<p>

📞 +254 700 000 000

</p>

<p>

📍 Mombasa, Kenya

</p>

</div>

</div>

<hr class="border-secondary">

<div class="text-center">

© <?php echo date('Y'); ?>

<strong>AmaniMotors</strong>

All Rights Reserved.

</div>

</div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>

const searchInput =
document.getElementById('liveSearch');

const resultsContainer =
document.getElementById('carResults');

let timeout = null;

searchInput.addEventListener('keyup', function(){

clearTimeout(timeout);

timeout = setTimeout(() => {

let query = searchInput.value;

fetch(`search.php?search=${query}`)

.then(response => response.text())

.then(data => {

resultsContainer.innerHTML = data;

});

}, 300);

});

</script>

<script>

const favoriteButtons =
document.querySelectorAll('.favorite-btn');

favoriteButtons.forEach(button => {

button.addEventListener('click', function(){

const carId =
this.dataset.car;

fetch('favorite.php', {

method:'POST',

headers:{
'Content-Type':
'application/x-www-form-urlencoded'
},

body:`car_id=${carId}`

})

.then(response => response.text())

.then(data => {

if(data === "login_required"){

alert("Please login first");

window.location =
'auth/login.php';

}

if(data === "added"){

button.classList.add('active');

}

if(data === "removed"){

button.classList.remove('active');

}

});

});

});

</script>

</body>
</html>

