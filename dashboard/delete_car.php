<?php

include '../includes/db.php';

if(
!isset($_SESSION['user_id'])
){
    exit();
}

$id =
(int)$_GET['id'];

$userId =
$_SESSION['user_id'];

$stmt =
$conn->prepare(
"
DELETE FROM cars
WHERE id=?
AND user_id=?
"
);

$stmt->bind_param(
"ii",
$id,
$userId
);

$stmt->execute();

header(
"Location: my_cars.php"
);