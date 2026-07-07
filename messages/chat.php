<?php

include '../includes/db.php';
include '../includes/csrf.php';

if(!isset($_SESSION['user_id'])){
    
    verify_csrf();

    header("Location: ../auth/login.php");

    exit();
}

$currentUser = $_SESSION['user_id'];

$otherUser = (int)$_GET['user'];

if($otherUser == $currentUser){

    die("You cannot message yourself.");
}

$carId = (int)$_GET['car'];

$stmt = $conn->prepare("

UPDATE messages

SET is_read = 1

WHERE

receiver_id = ?

AND

sender_id = ?

AND

car_id = ?

");

$stmt->bind_param(

"iii",

$currentUser,
$otherUser,
$carId

);

$stmt->execute();

?>

<?php include '../includes/header.php'; ?>

<div class="container py-4">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="card shadow">

<div class="card-header">

<h4 class="mb-0">

Chat

</h4>

</div>

<div
class="card-body"
id="chat-box"
style="
height:400px;
overflow-y:auto;
"
>

Loading messages...

</div>

<div class="card-footer">

<form id="chatForm">

<input
type="hidden"
name="csrf_token"
value="<?php echo csrf_token(); ?>"
>

<input
type="hidden"
id="receiver"
value="<?php echo $otherUser; ?>"
>

<input
type="hidden"
id="car_id"
value="<?php echo $carId; ?>"
>

<div class="input-group">

<input
type="text"
id="message"
class="form-control"
placeholder="Type message..."
required
>

<button
type="submit"
class="btn btn-primary"
>

Send

</button>

</div>

</form>

</div>

</div>

</div>

</div>

</div>

<script>

function loadMessages(){

let receiver =
document.getElementById('receiver').value;

let carId =
document.getElementById('car_id').value;

fetch(
'fetch_messages.php?receiver='
+ receiver +
'&car=' +
carId
)

.then(response => response.text())

.then(data => {

document.getElementById(
'chat-box'
).innerHTML = data;

});
}

setInterval(loadMessages,2000);

loadMessages();

document
.getElementById('chatForm')

.addEventListener('submit',

function(e){

e.preventDefault();

let formData =
new FormData();

formData.append(
'receiver',
document.getElementById(
'receiver'
).value
);

formData.append(
'car_id',
document.getElementById(
'car_id'
).value
);

formData.append(
'message',
document.getElementById(
'message'
).value
);

fetch(
'send_message.php',
{
method:'POST',
body:formData
}
)

.then(() => {

document.getElementById(
'message'
).value='';

loadMessages();

});

});

</script>

<?php include '../includes/footer.php'; ?>