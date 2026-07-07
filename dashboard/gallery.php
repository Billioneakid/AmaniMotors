<?php

include '../includes/db.php';
include '../includes/header.php';

if(!isset($_SESSION['user_id'])){

    header("Location: ../auth/login.php");
    exit();
}

$carId = (int)$_GET['car_id'];

if(isset($_POST['upload'])){

    $extension = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

$fileName = 'car_' . time() . '_' . mt_rand(1000,9999) . '.' . $extension; 
    move_uploaded_file(

        $_FILES['photo']['tmp_name'],

        "../uploads/cars/".
        $fileName

    );

    $stmt =
    $conn->prepare(
    "
    INSERT INTO car_images
    (
        car_id,
        image
    )
    VALUES
    (?,?)
    "
    );

    $stmt->bind_param(
    "is",
    $carId,
    $fileName
    );

    $stmt->execute();

    $imageId = $conn->insert_id;

$countResult = $conn->query(
"
SELECT COUNT(*) total
FROM car_images
WHERE car_id=$carId
"
);

$count =
$countResult->fetch_assoc()['total'];

if($count == 1){

    $conn->query(
    "
    UPDATE car_images
    SET is_cover=1
    WHERE id=$imageId
    "
    );
}
}

?>

<div class="container py-4">

<h2>

Manage Car Photos

</h2>

<form
method="POST"
enctype="multipart/form-data"
>

<input
type="file"
name="photo"
class="form-control mb-3"
required
>

<button
name="upload"
class="btn btn-primary"
>

Upload Photo

</button>

</form>

<hr>


<div class="row">

<?php

$images =
$conn->query(
"
SELECT *
FROM car_images
WHERE car_id=$carId
ORDER BY is_cover DESC
"
);

while(
$image =
$images->fetch_assoc()
){

?>

<div class="col-md-3 mb-4">

<div class="card">

<img
src="../uploads/cars/<?php
echo $image['image'];
?>"
class="card-img-top"
style="
height:250px;
object-fit:contain;
background:#f8f9fa;
"
>

<div class="card-body">

<?php
if($image['is_cover']){
?>

<span
class="badge bg-success"
>

Cover Photo

</span>

<?php } ?>

<br><br>

<a
href="set_cover.php?id=<?php
echo $image['id'];
?>&car_id=<?php
echo $carId;
?>"
class="btn btn-sm btn-warning"
>

Set Cover

</a>

<a
href="delete_photo.php?id=<?php
echo $image['id'];
?>&car_id=<?php
echo $carId;
?>"
class="btn btn-sm btn-danger"
onclick="
return confirm(
'Delete photo?'
);
"
>

Delete

</a>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

<?php include '../includes/footer.php'; ?>