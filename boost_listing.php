<?php

include 'includes/db.php';

$car_id = $_GET['car_id'];

?>

<!DOCTYPE html>
<html>
<head>

<title>Boost Listing</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="icon" type="image/png" href="assets/images/favicon.png">

</head>

<body>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card shadow p-4">

<h3 class="mb-4">

Boost Listing ⭐

</h3>

<p>

Feature your car for 30 days.

</p>

<h2 class="text-success">

KES 500

</h2>

<form method="POST" action="includes/stkpush.php">

<input
type="hidden"
name="csrf_token"
value="<?php echo csrf_token(); ?>"
>

<input
type="hidden"
name="car_id"
value="<?php echo $car_id; ?>"
>

<input
type="text"
name="phone"
class="form-control mb-3"
placeholder="2547XXXXXXXX"
required
>

<button class="btn btn-success w-100">

Pay with Mpesa

</button>

</form>

</div>

</div>

</div>

</div>

</body>
</html>C:\xampp\htdocs\car_marketplace\includes