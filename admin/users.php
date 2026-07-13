<?php

include '../includes/db.php';

if(
!isset($_SESSION['user_id'])
||
!isset($_SESSION['role'])
||
$_SESSION['role'] != 'admin'
){

    header("Location: ../auth/login.php");

    exit();
}

/* DELETE USER */

if(isset($_GET['delete'])){

    $id = (int) $_GET['delete'];

    $delete = $conn->prepare("
    DELETE FROM users
    WHERE id=?
    ");

    $delete->bind_param("i",$id);

    $delete->execute();

    header("Location: users.php");

    exit();
}

/* SUSPEND USER */

if(isset($_GET['suspend'])){

    $id = (int) $_GET['suspend'];

    $update = $conn->prepare("
    UPDATE users
    SET status='suspended'
    WHERE id=?
    ");

    $update->bind_param("i",$id);

    $update->execute();

    header("Location: users.php");

    exit();
}

/* ACTIVATE USER */

if(isset($_GET['activate'])){

    $id = (int) $_GET['activate'];

    $update = $conn->prepare("
    UPDATE users
    SET status='active'
    WHERE id=?
    ");

    $update->bind_param("i",$id);

    $update->execute();

    header("Location: users.php");

    exit();
}

/* SEARCH */

$search = $_GET['search'] ?? '';

$sql = "

SELECT *

FROM users

WHERE
fullname LIKE ?
OR email LIKE ?
OR phone LIKE ?

ORDER BY id DESC

";

$term = "%$search%";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
"sss",
$term,
$term,
$term
);

$stmt->execute();

$users = $stmt->get_result();

?>

<!DOCTYPE html>
<html>
<head>

<title>User Management</title>

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="../style.css">
<link rel="icon" type="image/png" href="../assets/images/favicon.png">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body class="bg-light">

<div class="container-fluid">

<div class="row">

<!-- SIDEBAR -->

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
href="users.php"
class="nav-link text-warning"
>

Users

</a>

</li>

<li class="nav-item mb-3">

<a
href="../auth/logout.php"
class="nav-link text-danger"
>

Logout

</a>

</li>

</ul>

</div>

<!-- MAIN -->

<div class="col-md-10 p-4">

<div class="d-flex
justify-content-between
align-items-center
mb-4">

<h2 class="fw-bold">

User Management 👥

</h2>

<form method="GET" class="d-flex">

<input
type="text"
name="search"
class="form-control me-2"
placeholder="Search users..."
value="<?php echo $search; ?>"
>

<button class="btn btn-dark">

Search

</button>

</form>

</div>

<div class="card shadow border-0">

<div class="card-body">

<div class="table-responsive">

<table class="table table-hover">

<thead>

<tr>

<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Role</th>
<th>Status</th>
<th>Actions</th>

</tr>

</thead>

<tbody>

<?php while($user = $users->fetch_assoc()) { ?>

<tr>

<td>

<?php echo $user['id']; ?>

</td>

<td>

<?php echo $user['fullname']; ?>

</td>

<td>

<?php echo $user['email']; ?>

</td>

<td>

<?php echo $user['phone']; ?>

</td>

<td>

<span class="badge bg-primary">

<?php echo $user['role']; ?>

</span>

</td>

<td>

<?php if(
isset($user['status'])
&&
$user['status'] == 'suspended'
) { ?>

<span class="badge bg-danger">

Suspended

</span>

<?php } else { ?>

<span class="badge bg-success">

Active

</span>

<?php } ?>

</td>

<td>

<?php if(
isset($user['status'])
&&
$user['status'] == 'suspended'
) { ?>

<a
href="?activate=<?php echo $user['id']; ?>"
class="btn btn-success btn-sm"
>

Activate

</a>

<?php } else { ?>

<a
href="?suspend=<?php echo $user['id']; ?>"
class="btn btn-warning btn-sm"
>

Suspend

</a>

<?php } ?>

<a
href="?delete=<?php echo $user['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this user?')"
>

Delete

</a>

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

</body>
</html>