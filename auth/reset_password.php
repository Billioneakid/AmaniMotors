<?php

include '../includes/db.php';
include '../includes/csrf.php';

date_default_timezone_set('Africa/Nairobi');

$message = '';

if(!isset($_GET['token'])){

    verify_csrf();
    die("Invalid token");
}

$token = $_GET['token'];

echo "<pre>";
echo "Token Length: ".strlen($token);
echo "<br>";
echo "Token: ".$token;
echo "</pre>";

echo "<pre>";
echo "Token from URL: ".$token;
echo "</pre>";

$stmt = $conn->prepare(
"
SELECT id,
reset_expires
FROM users
WHERE reset_token=?
"
);

$stmt->bind_param(
"s",
$token
);

$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows == 0){

    die("Token expired or invalid");
}

$user = $result->fetch_assoc();

if(
strtotime($user['reset_expires'])
<
time()
){
    die("Token expired");
}

if(isset($_POST['update'])){

    $newPassword = $_POST['password'];

$confirmPassword =
$_POST['confirm_password'];

if(strlen($newPassword) < 8){

    $message =
    "Password must be at least 8 characters.";

}

elseif(
$newPassword !== $confirmPassword
){

    $message =
    "Passwords do not match.";

}

else{

    $password =
    password_hash(
        $newPassword,
        PASSWORD_DEFAULT
    );

    $update = $conn->prepare(
    "
    UPDATE users

    SET
    password=?,
    reset_token=NULL,
    reset_expires=NULL

    WHERE id=?
    "
    );

    $update->bind_param(
    "si",
    $password,
    $user['id']
    );

    $update->execute();

    $message =
    "Password updated successfully";

    header(
"refresh:3;url=login.php"
);
}
}
?>

<?php include '../includes/header.php'; ?>

<div class="auth-page">

<div class="auth-card">

<h2 class="auth-title">

Reset Password

</h2>

<?php if($message!=''){ ?>

<div class="alert <?php
echo (
strpos(
$message,
'successfully'
)!==false
)
?
'alert-success'
:
'alert-danger';
?>">

<?php echo $message; ?>

</div>

<?php } ?>

<form method="POST">

<input
type="hidden"
name="csrf_token"
value="<?php echo csrf_token(); ?>"
>

<input
type="password"
name="password"
class="form-control mb-3"
placeholder="New Password"
required
>

<input
type="password"
name="confirm_password"
class="form-control mb-3"
placeholder="Confirm Password"
required
>

<button
name="update"
class="btn btn-success auth-btn w-100"
>

Update Password

</button>

</form>

</div>

</div>

<script>

document
.querySelectorAll(
'input[type=password]'
)

.forEach(function(input){

    let btn =
    document.createElement('button');

    btn.type = 'button';

    btn.innerHTML = '👁';

    btn.className =
    'btn btn-sm btn-secondary ms-2';

    btn.onclick = function(){

        input.type =
        input.type === 'password'
        ? 'text'
        : 'password';
    };

    input.parentNode.insertBefore(
        btn,
        input.nextSibling
    );

});

</script> 

<?php include '../includes/footer.php'; ?>