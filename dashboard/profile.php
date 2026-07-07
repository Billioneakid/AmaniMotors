<?php

include '../includes/db.php';
include '../includes/csrf.php';
include '../includes/header.php';

if(!isset($_SESSION['user_id'])){

     verify_csrf();
    header("Location: ../auth/login.php");
    exit();
}

$userId = $_SESSION['user_id'];

$stmt = $conn->prepare(
"SELECT * FROM users WHERE id=?"
);

$stmt->bind_param("i",$userId);
$stmt->execute();

$user =
$stmt->get_result()->fetch_assoc();

$message = "";

if(isset($_POST['update'])){

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    if(
!empty($_FILES['photo']['name'])
){

    $fileName =
    time().
    "_".
    $_FILES['photo']['name'];

    move_uploaded_file(

        $_FILES['photo']['tmp_name'],

        "../uploads/profiles/".
        $fileName

    );

    $conn->query(
    "
    UPDATE users
    SET profile_photo='$fileName'
    WHERE id=$userId
    "
    );
}

    $update = $conn->prepare(
    "
    UPDATE users
    SET fullname=?,
        email=?,
        phone=?
    WHERE id=?
    "
    );

    $update->bind_param(
    "sssi",
    $fullname,
    $email,
    $phone,
    $userId
    );

    $update->execute();

    $message =
    "Profile updated successfully.";
}
?>

<div class="container py-4">

<h2>My Profile</h2>

<?php if($message!=""){ ?>

<div class="alert alert-success">

<?php echo $message; ?>

</div>

<?php } ?>

<form method="POST" enctype="multipart/form-data">

<input
type="hidden"
name="csrf_token"
value="<?php echo csrf_token(); ?>"
>

<div class="mb-3">

<label>Full Name</label>

<input
type="text"
name="fullname"
class="form-control"
value="<?php echo $user['fullname']; ?>"
>

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
value="<?php echo $user['email']; ?>"
>

</div>

<div class="mb-3">

<label>Phone</label>

<input
type="text"
name="phone"
class="form-control"
value="<?php echo $user['phone']; ?>"
>

</div>

<div class="mb-3">

<label>

Profile Photo

</label>

<input
type="file"
name="photo"
class="form-control"
>

</div>

<button
class="btn btn-primary"
name="update"
>

Save Changes

</button>

</form>

</div>

<?php include '../includes/footer.php'; ?>