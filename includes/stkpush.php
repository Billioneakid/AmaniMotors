if(session_status() === PHP_SESSION_NONE){
    session_start();
}

<?php

include 'db.php';
include 'mpesa_config.php';

$phone = $_POST['phone'];
$car_id = $_POST['car_id'];

$amount = 500;

function getAccessToken(){

$credentials =
base64_encode(
CONSUMER_KEY . ':' . CONSUMER_SECRET
);

$url =
'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials';

$curl = curl_init($url);

curl_setopt($curl,
CURLOPT_HTTPHEADER,
['Authorization: Basic '.$credentials]
);

curl_setopt($curl,
CURLOPT_RETURNTRANSFER,
true
);

$response = curl_exec($curl);

if(!$response){

    die(
    "cURL Error: ".
    curl_error($curl)
    );
}

$result = json_decode($response);

if(!isset($result->access_token)){

    echo "<pre>";
    print_r($result);
    echo "</pre>";
    exit();
}

return $result->access_token;

}

$access_token = getAccessToken();

$timestamp = date('YmdHis');

$password = base64_encode(
BUSINESS_SHORTCODE .
PASSKEY .
$timestamp
);

$url =
'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest';

$data = [

'BusinessShortCode' => BUSINESS_SHORTCODE,

'Password' => $password,

'Timestamp' => $timestamp,

'TransactionType' =>
'CustomerPayBillOnline',

'Amount' => $amount,

'PartyA' => $phone,

'PartyB' => BUSINESS_SHORTCODE,

'PhoneNumber' => $phone,

'CallBackURL' => CALLBACK_URL,

'AccountReference' =>
'Car Marketplace',

'TransactionDesc' =>
'Boost Listing Payment'

];

$payload = json_encode($data);

$curl = curl_init($url);

curl_setopt($curl,
CURLOPT_HTTPHEADER,
[
'Content-Type:application/json',
'Authorization:Bearer '.$access_token
]
);

curl_setopt($curl,
CURLOPT_RETURNTRANSFER,
true
);

curl_setopt($curl,
CURLOPT_POST,
true
);

curl_setopt($curl,
CURLOPT_POSTFIELDS,
$payload
);

$response = curl_exec($curl);

$result = json_decode($response);

$checkout =
$result->CheckoutRequestID ?? '';

$stmt = $conn->prepare("
INSERT INTO payments
(user_id,car_id,phone,amount,checkout_request_id)

VALUES(?,?,?,?,?)
");

if(!isset($_SESSION['user_id'])){

    die(
    "You must login first."
    );
}

$user_id = $_SESSION['user_id'];

$stmt->bind_param(
"iisis",
$user_id,
$car_id,
$phone,
$amount,
$checkout
);

$stmt->execute();

echo "

<div style='font-family:Arial;padding:40px;'>

<h2>STK Push Sent ✅</h2>

<p>Check your phone to complete payment.</p>

</div>

";
?>