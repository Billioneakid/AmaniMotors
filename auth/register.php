<?php

include '../includes/db.php';
include '../includes/csrf.php';

$message = '';

if(isset($_POST['register'])){

     verify_csrf();
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $accountType = $_POST['account_type'];

    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    if(strlen($password) < 8){

        $message =
        "Password must be at least 8 characters.";

    }
    elseif($password !== $confirmPassword){

        $message =
        "Passwords do not match.";

    }
    else{

        $check = $conn->prepare(
        "SELECT id FROM users WHERE email=?"
        );

        $check->bind_param("s",$email);

        $check->execute();

        $exists = $check->get_result();

        if($exists->num_rows > 0){

            $message =
            "Email already registered.";

        }else{

            $hashedPassword =
            password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = $conn->prepare("
            INSERT INTO users
            (
                fullname,
                email,
                phone,
                password,
                account_type
            )
            VALUES
            (?,?,?,?,?)
            ");

            $stmt->bind_param(
                "sssss",
                $fullname,
                $email,
                $phone,
                $hashedPassword,
                $accountType
            );

            if($stmt->execute()){

                $message =
                "Registration successful. You can now login.";

            }else{

                $message =
                "Registration failed.";
            }
        }
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="auth-page">

<div class="auth-card">

<div class="auth-logo">
    <img src="../assets/images/logo-dark.png"
     alt="AmaniMotors"
     class="login-logo"
     >
</div>

<h2 class="auth-title">

Create Account

</h2>

<p class="auth-subtitle">

Join Kenya's Car Marketplace

</p>

<?php if($message!=''){ ?>

<div class="alert <?php
echo strpos($message,'successful')!==false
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

<div class="mb-3">

<input
type="text"
name="fullname"
class="form-control"
placeholder="Full Name"
required
>

</div>

<div class="mb-3">

<input
type="email"
name="email"
class="form-control"
placeholder="Email Address"
required
>

</div>

<div class="mb-3">

<input
type="text"
name="phone"
class="form-control"
placeholder="Phone Number"
required
>

</div>

<div class="mb-3">

<select
name="account_type"
class="form-control"
required
>

<option value="individual">

Individual Seller

</option>

<option value="dealer">

Dealer

</option>

</select>

</div>

<div class="mb-3">

<input
type="password"
id="password"
name="password"
class="form-control"
placeholder="Password"
required
>

</div>

<div class="mb-3">

<input
type="password"
id="confirm_password"
name="confirm_password"
class="form-control"
placeholder="Confirm Password"
required
>

</div>

<button
type="submit"
name="register"
class="btn btn-primary auth-btn w-100"
>

Create Account

</button>

<div class="auth-footer">

Already have an account?

<a href="login.php">

Login

</a>

</div>

</form>

</div>

</div>

<script>

document.addEventListener(
'DOMContentLoaded',
function(){

let password =
document.getElementById(
'password'
);

let confirm =
document.getElementById(
'confirm_password'
);

password.addEventListener(
'dblclick',
function(){

password.type =
password.type === 'password'
?
'text'
:
'password';

});

confirm.addEventListener(
'dblclick',
function(){

confirm.type =
confirm.type === 'password'
?
'text'
:
'password';

});

});

</script>

<?php include '../includes/footer.php'; ?>