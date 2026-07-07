<?php

include '../includes/db.php';

if(
!isset($_SESSION['user_id'])
||
$_SESSION['role'] != 'admin'
){

    header("Location: ../auth/login.php");

    exit();
}

/* APPROVE DEALER */

if(isset($_GET['approve'])){

    $id = (int) $_GET['approve'];

    $application =
    $conn->query("

    SELECT *
    FROM dealer_applications
    WHERE id='$id'

    ")->fetch_assoc();

    if($application){

        $user_id =
        $application['user_id'];

        $conn->query("

        UPDATE dealer_applications

        SET status='approved'

        WHERE id='$id'

        ");

        $conn->query("

        UPDATE users

        SET
        is_dealer=1,
        verified_dealer=1

        WHERE id='$user_id'

        ");
    }

    header("Location: dealers.php");

    exit();
}

/* REJECT DEALER */

if(isset($_GET['reject'])){

    $id = (int) $_GET['reject'];

    $conn->query("

    UPDATE dealer_applications

    SET status='rejected'

    WHERE id='$id'

    ");

    header("Location: dealers.php");

    exit();
}

$applications = $conn->query("

SELECT
dealer_applications.*,
users.fullname,
users.email

FROM dealer_applications

JOIN users
ON dealer_applications.user_id = users.id

ORDER BY dealer_applications.id DESC

");

?>

<?php include '../includes/header.php'; ?>

<div class="container-fluid">

<div class="row">

<div class="col-md-2 bg-dark text-white min-vh-100 p-3">

<h3 class="fw-bold mb-4">

Admin Panel

</h3>

<ul class="nav flex-column">

<li class="nav-item mb-3">

<a
href="dashboard.php"
class="nav-link text-white"
>

Dashboard

</a>

</li>

<li class="nav-item mb-3">

<a
href="dealers.php"
class="nav-link text-warning"
>

Dealers

</a>

</li>

</ul>

</div>

<div class="col-md-10 p-4">

<h2 class="fw-bold mb-4">

Dealer Verification Requests ✓

</h2>

<div class="card shadow border-0">

<div class="card-body">

<div class="table-responsive">

<table class="table table-hover">

<thead>

<tr>

<th>User</th>
<th>Business</th>
<th>Phone</th>
<th>Location</th>
<th>Status</th>
<th>Document</th>
<th>Actions</th>

</tr>

</thead>

<tbody>

<?php while($app = $applications->fetch_assoc()) { ?>

<tr>

<td>

<?php echo $app['fullname']; ?>

<br>

<small class="text-muted">

<?php echo $app['email']; ?>

</small>

</td>

<td>

<?php echo $app['business_name']; ?>

</td>

<td>

<?php echo $app['business_phone']; ?>

</td>

<td>

<?php echo $app['location']; ?>

</td>

<td>

<?php if($app['status'] == 'approved') { ?>

<span class="badge bg-success">

Approved

</span>

<?php } elseif($app['status'] == 'rejected') { ?>

<span class="badge bg-danger">

Rejected

</span>

<?php } else { ?>

<span class="badge bg-warning">

Pending

</span>

<?php } ?>

</td>

<td>

<?php if($app['document'] != "") { ?>

<a
href="../uploads/<?php echo $app['document']; ?>"
target="_blank"
class="btn btn-sm btn-dark"
>

View File

</a>

<?php } ?>

</td>

<td>

<?php if($app['status'] == 'pending') { ?>

<a
href="?approve=<?php echo $app['id']; ?>"
class="btn btn-success btn-sm"
>

Approve

</a>

<a
href="?reject=<?php echo $app['id']; ?>"
class="btn btn-danger btn-sm"
>

Reject

</a>

<?php } ?>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

</div>

</div>

<?php include '../includes/footer.php'; ?>