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

$conn->query(
"
UPDATE car_images
SET is_cover=0
WHERE car_id=$carId
"
);

$conn->query(
"
UPDATE car_images
SET is_cover=1
WHERE id=$imageId
"
);

header(
"Location: gallery.php?car_id=".$carId
);

exit();