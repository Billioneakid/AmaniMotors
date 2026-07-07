<?php

include '../includes/db.php';

if(!isset($_SESSION['user_id'])){

    header("Location: ../auth/login.php");
    exit();
}

$userId = $_SESSION['user_id'];

$sql = "

SELECT

m1.*,

u.fullname,

c.make,

c.model,

(

SELECT COUNT(*)

FROM messages m2

WHERE

m2.receiver_id = ?

AND

m2.sender_id =
CASE
WHEN m1.sender_id = ?
THEN m1.receiver_id
ELSE m1.sender_id
END

AND

m2.is_read = 0

) as unread_count

FROM messages m1

JOIN users u
ON u.id =
CASE
WHEN m1.sender_id = ?
THEN m1.receiver_id
ELSE m1.sender_id
END

JOIN cars c
ON c.id = m1.car_id

WHERE

m1.id IN (

SELECT MAX(id)

FROM messages

WHERE sender_id = ?
OR receiver_id = ?

GROUP BY

LEAST(sender_id,receiver_id),

GREATEST(sender_id,receiver_id),

car_id

)

ORDER BY m1.created_at DESC

";

$stmt = $conn->prepare($sql);

$stmt->bind_param(

"iiiii",

$userId,
$userId,
$userId,
$userId,
$userId

);

$stmt->execute();

$result = $stmt->get_result();

?>

<?php include '../includes/header.php'; ?>

<div class="container py-4">

<h2 class="fw-bold mb-4">

Messages

</h2>

<div class="card shadow">

<div class="card-body">

<?php if($result->num_rows > 0){ ?>

<?php while($row = $result->fetch_assoc()){ ?>

<a
href="chat.php?user=<?php echo ($row['sender_id']==$userId)?$row['receiver_id']:$row['sender_id']; ?>&car=<?php echo $row['car_id']; ?>"
class="text-decoration-none text-dark"
>

<div class="conversation-item border-bottom p-3">

<div class="d-flex justify-content-between">

<div>

<h6 class="fw-bold mb-1">

<?php echo htmlspecialchars($row['fullname']); ?>

</h6>

<small class="text-muted">

<?php echo htmlspecialchars($row['make']); ?>

<?php echo htmlspecialchars($row['model']); ?>

</small>

</div>

<?php if($row['unread_count'] > 0){ ?>

<span class="badge bg-danger">

<?php echo $row['unread_count']; ?>

</span>

<?php } ?>

</div>

<p class="mb-0 mt-2 text-secondary">

<?php echo htmlspecialchars(substr($row['message'],0,70)); ?>

</p>

</div>

</a>

<?php } ?>

<?php } else { ?>

<div class="text-center py-5">

No conversations yet

</div>

<?php } ?>

</div>

</div>

</div>

<?php include '../includes/footer.php'; ?>