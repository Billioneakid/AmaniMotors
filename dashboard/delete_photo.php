<?php

include '../includes/db.php';

if(!isset($_SESSION['user_id'])){

header("Location: ../auth/login.php");
exit();

}

$imageId =
(int)$_GET['id'];

$carId =
(int)$_GET['car_id'];

$result =
$conn->query(
"
SELECT image
FROM car_images
WHERE id=$imageId
"
);

$image = 
$result->fetch_assoc();

if($image){

@unlink(
"../uploads/cars/".
$image['image']
);


$conn->query(
"
DELETE
FROM car_images
WHERE id=$imageId
"
);

}

header(
"Location: gallery.php?car_id=".$carId
);

exit();