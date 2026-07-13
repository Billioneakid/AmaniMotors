<?php
include '../includes/db.php';
include '../includes/csrf.php';
include '../includes/header.php';

if(isset($_POST['login'])){
     
    verify_csrf();

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT * FROM users WHERE email=?"
    );

    $stmt->bind_param("s",$email);

    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows > 0){

        $user = $result->fetch_assoc();

        if(
isset($user['status'])
&&
$user['status'] == 'suspended'
){

    $message =
    "Your account is suspended";

}else

        if(password_verify($password,$user['password'])){

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];

            $_SESSION['role'] = $user['role'];

            header("Location: ../dashboard");

        }else{
            echo "Wrong password";
        }

    }else{
        echo "No account found";
    }
}
?>

<div class="auth-page">

<div class="auth-card">

<div class="auth-logo">
<img 
     src="../assets/images/logo-dark.png"
     alt="AmaniMotors"
     class="login-logo">
</div>

<h2 class="auth-title">
Welcome Back
</h2>

<p class="auth-subtitle">
Login to manage your listings
</p>

<?php if(isset($message) && $message != ""){ ?>

<div class="alert alert-danger">

<?php echo $message; ?>

</div>

<?php } ?>

<form method="POST">

<input
type="hidden"
name="csrf_token"
value="<?php echo csrf_token(); ?>"

>

<div class="input-icon mb-3">

<i class="fa fa-envelope"></i>

<input
type="email"
name="email"
class="form-control"
placeholder="Email Address"
required
>

</div>

<div class="input-icon mb-3">

<i class="fa fa-lock"></i>

<input
type="password"
name="password"
class="form-control"
placeholder="Password"
required
>

</div>

<div class="text-end mb-3">

<a
href="forgot_password.php"
class="text-decoration-none"
>

Forgot Password?

</a>

</div>

<button
type="submit"
name="login"
class="btn btn-primary auth-btn w-100"
>

Login

</button>

<div class="auth-footer">

New to AmaniMotors?

<a href="register.php">

Create an Account

</a>

</div>

</form>

</div>

</div>