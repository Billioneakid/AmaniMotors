<?php

include '../includes/db.php';
include '../includes/header.php';

if(!isset($_SESSION['user_id'])){

    header("Location: ../auth/login.php");
    exit();
}

$userId = $_SESSION['user_id'];

$stmt = $conn->prepare(
"
SELECT *
FROM cars
WHERE user_id=?
ORDER BY id DESC
"
);

$stmt->bind_param("i",$userId);

$stmt->execute();

$result = $stmt->get_result();

?>

<div class="container py-4">

<h2 class="mb-4">
My Listings
</h2>

<div class="card shadow">

<div class="card-body">

<table class="table">

<thead>

<tr>

<th>Car</th>
<th>Price</th>
<th>Status</th>
<th>Actions</th>

</tr>

</thead>

<tbody>

<?php

while($car = $result->fetch_assoc()){

    $carId = $car['id'];

    $viewsResult = $conn->query("
SELECT COUNT(*) total
FROM car_views
WHERE car_id = $carId
");

$views =
$viewsResult->fetch_assoc()['total'];

$favoritesResult = $conn->query("
SELECT COUNT(*) total
FROM favorites
WHERE car_id = $carId
");

$favorites =
$favoritesResult->fetch_assoc()['total'];

$messagesResult = $conn->query("
SELECT COUNT(*) total
FROM messages
WHERE car_id = $carId
");

$messages =
$messagesResult->fetch_assoc()['total'];

?>



<tr>

<td>

<?php echo $car['make']; ?>

<?php echo $car['model']; ?>

</td>

<td>

KES <?php echo number_format($car['price']); ?>

</td>

<td>

<span class="badge bg-<?php
echo $car['status']=='sold'
?
'danger'
:
'success';
?>">

<?php echo ucfirst($car['status']); ?>

</span>

<br><br>

<small>

👁 Views:
<?php echo $views; ?>

</small>

<br>

<small>

❤️ Favorites:
<?php echo $favorites; ?>

</small>

<br>

<small>

💬 Messages:
<?php echo $messages; ?>

</small>

</td>

<td>

<a
href="edit_car.php?id=<?php echo $car['id']; ?>"
class="btn btn-sm btn-primary"
>

Edit

</a>

<a
href="gallery.php?car_id=<?php echo $car['id']; ?>"
class="btn btn-sm btn-info"
>

Photos

</a>

<a
href="delete_car.php?id=<?php echo $car['id']; ?>"
class="btn btn-sm btn-danger"
onclick="return confirm('Delete listing?')"
>

Delete

</a>

<a
href="mark_sold.php?id=<?php echo $car['id']; ?>"
class="btn btn-sm btn-success"
>

Sold

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

<?php include '../includes/footer.php'; ?>