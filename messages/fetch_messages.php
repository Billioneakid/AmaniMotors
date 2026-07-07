<?php

include '../includes/db.php';

if(!isset($_SESSION['user_id'])){

    exit();
}

$currentUser =
$_SESSION['user_id'];

$receiver =
(int)$_GET['receiver'];

$carId =
(int)$_GET['car'];

$stmt = $conn->prepare("

SELECT *

FROM messages

WHERE car_id=?

AND (

(sender_id=? AND receiver_id=?)

OR

(sender_id=? AND receiver_id=?)

)

ORDER BY id ASC

");

$stmt->bind_param(

"iiiii",

$carId,

$currentUser,
$receiver,

$receiver,
$currentUser

);

$stmt->execute();

$result =
$stmt->get_result();

while($msg =
$result->fetch_assoc()){

if(
$msg['sender_id']
==
$currentUser
){

echo '

<div class="text-end mb-2">

<span class="badge bg-primary p-2">

'.$msg['message'].'

</span>

</div>';

}else{

echo '

<div class="text-start mb-2">

<span class="badge bg-secondary p-2">

'.$msg['message'].'

</span>

</div>';

}

}