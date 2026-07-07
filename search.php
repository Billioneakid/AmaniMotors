<?php

include 'includes/db.php';

$search = $_GET['search'] ?? '';

$sql = "
SELECT cars.*, car_images.image
FROM cars

LEFT JOIN car_images
ON cars.id = car_images.car_id

WHERE (
    cars.make LIKE ?
    OR cars.model LIKE ?
    OR cars.location LIKE ?
)

AND cars.status='approved'

GROUP BY cars.id

ORDER BY cars.id DESC
";

$term = "%$search%";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "sss",
    $term,
    $term,
    $term
);

$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows > 0){

while($car = $result->fetch_assoc()){

?>

<div class="col-md-6 col-lg-4 mb-4">

<div class="card car-card shadow-sm h-100">

<img
src="uploads/<?php echo $car['image']; ?>"
class="card-img-top"
>

<div class="card-body">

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

<a
href="car.php?id=<?php echo $car['id']; ?>"
class="btn btn-dark w-100 mt-2"
>

View Details

</a>

</div>

</div>

</div>

<?php
}

}else{

echo "

<div class='col-12'>

<div class='alert alert-warning'>

No cars found

</div>

</div>

";

}
?>