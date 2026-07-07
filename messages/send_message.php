<?php

include '../includes/db.php';

if(!isset($_SESSION['user_id'])){

    exit();
}

$sender =
$_SESSION['user_id'];

$receiver =
(int)$_POST['receiver'];

$carId =
(int)$_POST['car_id'];

$message =
trim($_POST['message']);

$stmt = $conn->prepare("

INSERT INTO messages

(

sender_id,
receiver_id,
car_id,
message

)

VALUES

(?,?,?,?)

");

$stmt->bind_param(

"iiis",

$sender,
$receiver,
$carId,
$message

);

$stmt->execute();

echo "success";