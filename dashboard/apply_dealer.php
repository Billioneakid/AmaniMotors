<?php

include '../includes/db.php';

if(!isset($_SESSION['user_id'])){

    header("Location: ../auth/login.php");

    exit();
}

$message = "";

if(isset($_POST['apply'])){

    $user_id =
    $_SESSION['user_id'];

    $business_name =
    trim($_POST['business_name']);

    $business_email =
    trim($_POST['business_email']);

    $business_phone =
    trim($_POST['business_phone']);

    $location =
    trim($_POST['location']);

    $description =
    trim($_POST['description']);

    $document = "";

    if(isset($_FILES['document'])
    &&
    $_FILES['document']['name'] != ""){

        $document =
        time().'_'.$_FILES['document']['name'];

        move_uploaded_file(

            $_FILES['document']['tmp_name'],

            "../uploads/".$document
        );
    }

    $check = $conn->prepare("
    SELECT id
    FROM dealer_applications
    WHERE user_id=?
    ");

    $check->bind_param("i",$user_id);

    $check->execute();

    if($check->get_result()->num_rows > 0){

        $message =
        "You already submitted an application";

    }else{

        $stmt = $conn->prepare("

        INSERT INTO dealer_applications

        (
        user_id,
        business_name,
        business_email,
        business_phone,
        location,
        description,
        document
        )

        VALUES(?,?,?,?,?,?,?)

        ");

        $stmt->bind_param(

            "issssss",

            $user_id,
            $business_name,
            $business_email,
            $business_phone,
            $location,
            $description,
            $document
        );

        if($stmt->execute()){

            $message =
            "Application submitted successfully";

        }else{

            $message =
            "Application failed";
        }
    }
}

?>

<?php include '../includes/header.php'; ?>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="card shadow border-0 rounded-4">

<div class="card-body p-4">

<h2 class="fw-bold mb-4">

Dealer Verification ✓

</h2>

<?php if($message != "") { ?>

<div class="alert alert-info">

<?php echo $message; ?>

</div>

<?php } ?>

<form
method="POST"
enctype="multipart/form-data"
>

<div class="mb-3">

<label class="form-label">

Business Name

</label>

<input
type="text"
name="business_name"
class="form-control"
required
>

</div>

<div class="mb-3">

<label class="form-label">

Business Email

</label>

<input
type="email"
name="business_email"
class="form-control"
required
>

</div>

<div class="mb-3">

<label class="form-label">

Business Phone

</label>

<input
type="text"
name="business_phone"
class="form-control"
required
>

</div>

<div class="mb-3">

<label class="form-label">

Location

</label>

<input
type="text"
name="location"
class="form-control"
required
>

</div>

<div class="mb-3">

<label class="form-label">

Business Description

</label>

<textarea
name="description"
class="form-control"
rows="5"
required
></textarea>

</div>

<div class="mb-4">

<label class="form-label">

Business Document

</label>

<input
type="file"
name="document"
class="form-control"
required
>

</div>

<button
name="apply"
class="btn btn-dark w-100 py-2"
>

Submit Application

</button>

</form>

</div>

</div>

</div>

</div>

</div>

<?php include '../includes/footer.php'; ?>