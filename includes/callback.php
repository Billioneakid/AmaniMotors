<?php

include 'includes/db.php';

$data = file_get_contents('php://input');

$response = json_decode($data,true);

file_put_contents(
'mpesa_log.txt',
json_encode($response),
FILE_APPEND
);

$callback =
$response['Body']['stkCallback'];

$resultCode =
$callback['ResultCode'];

$checkout =
$callback['CheckoutRequestID'];

if($resultCode == 0){

$conn->query("

UPDATE payments

SET status='paid'

WHERE checkout_request_id='$checkout'

");

$payment = $conn->query("

SELECT * FROM payments

WHERE checkout_request_id='$checkout'

")->fetch_assoc();

$car_id = $payment['car_id'];

$conn->query("

UPDATE cars

SET

featured=1,

featured_until=
DATE_ADD(NOW(), INTERVAL 30 DAY)

WHERE id='$car_id'

");

}
?>