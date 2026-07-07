<?php

include '../includes/db.php';
include '../includes/csrf.php';

date_default_timezone_set('Africa/Nairobi');

$message = '';

if(isset($_POST['reset'])){

    verify_csrf();
    $email = trim($_POST['email']);

    $stmt = $conn->prepare(
        "SELECT id FROM users WHERE email=?"
    );

    $stmt->bind_param("s",$email);

    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows > 0){

        $token = bin2hex(random_bytes(32));

        $expires =
        date(
            "Y-m-d H:i:s",
            strtotime("+1 hour")
        );

        $update = $conn->prepare(
        "UPDATE users
         SET reset_token=?,
             reset_expires=?
         WHERE email=?"
        );

        $update->bind_param(
            "sss",
            $token,
            $expires,
            $email
        );

        $update->execute();

        $resetLink =
        "http://localhost/car_marketplace/auth/reset_password.php?token=".$token;

        $message =
        "Reset link generated:<br><a href='$resetLink'>$resetLink</a>";

    }else{

        $message =
        "No account found with that email";
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="auth-page">

<div class="auth-card">

<h2 class="auth-title">

Forgot Password

</h2>

<p class="auth-subtitle">

Enter your email to reset password

</p>

<?php if($message!=''){ ?>

<div class="alert alert-info">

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
type="email"
name="email"
class="form-control mb-3"
placeholder="Email Address"
required
>

<button
name="reset"
class="btn btn-primary auth-btn w-100"
>

Send Reset Link

</button>

</form>

</div>

</div>

<?php include '../includes/footer.php'; ?>