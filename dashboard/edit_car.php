<?php

include '../includes/db.php';
include '../includes/csrf.php';
include '../includes/header.php';

if(!isset($_SESSION['user_id'])){
    
    verify_csrf();

    header("Location: ../auth/login.php");
    exit();
}

$userId = $_SESSION['user_id'];

$carId = (int)$_GET['id'];

$stmt = $conn->prepare(
"
SELECT *
FROM cars
WHERE id=?
AND user_id=?
"
);

$stmt->bind_param(
"ii",
$carId,
$userId
);

$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows == 0){

    die("Car not found.");
}

$car = $result->fetch_assoc();

$message = "";

if(isset($_POST['update_car'])){

    $make = $_POST['make'];
    $model = $_POST['model'];
    $year = $_POST['year'];
    $price = $_POST['price'];
    $mileage = $_POST['mileage'];
    $location = $_POST['location'];
    $fuel_type = $_POST['fuel_type'];
    $description = $_POST['description'];

    $stmt = $conn->prepare(
    "
    UPDATE cars
    SET
        make=?,
        model=?,
        year=?,
        price=?,
        mileage=?,
        location=?,
        fuel_type=?,
        description=?
    WHERE id=?
    AND user_id=?
    "
    );

    $stmt->bind_param(
    "ssiissssii",
    $make,
    $model,
    $year,
    $price,
    $mileage,
    $location,
    $fuel_type,
    $description,
    $carId,
    $userId
    );

    $stmt->execute();

    $message =
    "Car updated successfully.";

    $stmt = $conn->prepare(
    "
    SELECT *
    FROM cars
    WHERE id=?
    "
    );

    $stmt->bind_param(
    "i",
    $carId
    );

    $stmt->execute();

    $car =
    $stmt
    ->get_result()
    ->fetch_assoc();
}
?>

<div class="container py-4">

<h2 class="mb-4">

Edit Car

</h2>

<?php if($message!=""){ ?>

<div class="alert alert-success">

<?php echo $message; ?>

</div>

<?php } ?>

<div class="card shadow">

<div class="card-body">

<form method="POST"><div class="mb-3">

<input
type="hidden"
name="csrf_token"
value="<?php echo csrf_token(); ?>"
>

<label>

Make

</label>

<input
type="text"
name="make"
class="form-control"
value="<?php echo htmlspecialchars($car['make']); ?>"
required
>

</div>

<div class="mb-3">

<label>

Model

</label>

<input
type="text"
name="model"
class="form-control"
value="<?php echo htmlspecialchars($car['model']); ?>"
required
>

</div>

<div class="mb-3">

<label>

Year

</label>

<input
type="number"
name="year"
class="form-control"
value="<?php echo $car['year']; ?>"
required
>

</div>

<div class="mb-3">

<label>

Price

</label>

<input
type="number"
name="price"
class="form-control"
value="<?php echo $car['price']; ?>"
required
>

</div>

<div class="mb-3">

<label>

Mileage

</label>

<input
type="text"
name="mileage"
class="form-control"
value="<?php echo htmlspecialchars($car['mileage']); ?>"
>

</div>

<div class="mb-3">

<label>

Location

</label>

<input
type="text"
name="location"
class="form-control"
value="<?php echo htmlspecialchars($car['location']); ?>"
>

</div>

<div class="mb-3">

<label>

Fuel Type

</label>

<select
name="fuel_type"
class="form-control"
>

<option value="Petrol"
<?php if($car['fuel_type']=='Petrol') echo 'selected'; ?>
>
Petrol
</option>

<option value="Diesel"
<?php if($car['fuel_type']=='Diesel') echo 'selected'; ?>
>
Diesel
</option>

<option value="Hybrid"
<?php if($car['fuel_type']=='Hybrid') echo 'selected'; ?>
>
Hybrid
</option>

<option value="Electric"
<?php if($car['fuel_type']=='Electric') echo 'selected'; ?>
>
Electric
</option>

</select>

</div>

<div class="mb-3">

<label>

Description

</label>

<textarea
name="description"
class="form-control"
rows="6"
><?php echo htmlspecialchars($car['description']); ?></textarea>

</div>

<div class="mb-3">

<label>

Listing Status

</label>

<input
type="text"
class="form-control"
value="<?php echo ucfirst($car['status']); ?>"
readonly
>

</div>

<div class="mb-3">

<label>

Featured Listing

</label>

<input
type="text"
class="form-control"
value="<?php echo $car['featured'] ? 'Yes' : 'No'; ?>"
readonly
>

</div>

<button
name="update_car"
class="btn btn-primary"
>

Save Changes

</button>

</form>

</div>

</div>

</div>

<?php include '../includes/footer.php'; ?>

