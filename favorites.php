<?php

include 'includes/db.php';

if(!isset($_SESSION['user_id'])){

header("Location: auth/login.php");

exit();
}

$user_id = $_SESSION['user_id'];

$sql = "

SELECT cars.*, car_images.image

FROM favorites

JOIN cars
ON favorites.car_id = cars.id

LEFT JOIN car_images
ON cars.id = car_images.car_id

WHERE favorites.user_id=?

GROUP BY cars.id

ORDER BY favorites.id DESC

";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i",$user_id);

$stmt->execute();

$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html>
<head>

<title>My Favorites</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container mt-5">

<h2 class="fw-bold mb-4">

Saved Cars ❤️

</h2>

<div class="row">

<?php while($car = $result->fetch_assoc()) { ?>

<div class="col-md-4 mb-4">

<div class="card car-card shadow-sm">

<img
src="uploads/<?php echo $car['image']; ?>"
class="card-img-top"
>

<div class="card-body">

<h5 class="fw-bold">

<?php echo $car['make']; ?>
<?php echo $car['model']; ?>

</h5>

<p class="text-success fw-bold">

KES <?php echo number_format($car['price']); ?>

</p>

<a
href="car.php?id=<?php echo $car['id']; ?>"
class="btn btn-dark w-100"
>

View Details

</a>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>