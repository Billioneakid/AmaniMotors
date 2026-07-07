<?php

include '../includes/db.php';
include '../includes/header.php';

if(!isset($_SESSION['user_id'])){

    header("Location: ../auth/login.php");
    exit();
}

$userId = $_SESSION['user_id'];

$message = "";

if(
isset(
$_POST['delete_account']
)
){

    $deletePassword =
$_POST['delete_password'];

$stmt =
$conn->prepare(
"
SELECT password
FROM users
WHERE id=?
"
);

$stmt->bind_param(
"i",
$userId
);

$stmt->execute();

$userData =
$stmt
->get_result()
->fetch_assoc();

if(
!password_verify(
$deletePassword,
$userData['password']
)
){

    $message =
    "Incorrect password.";

}
else{

    $userId =
    $_SESSION['user_id'];

    /*
    GET PROFILE PHOTO
    */

    $stmt =
    $conn->prepare(
    "
    SELECT profile_photo
    FROM users
    WHERE id=?
    "
    );

    $stmt->bind_param(
    "i",
    $userId
    );

    $stmt->execute();

    $user =
    $stmt
    ->get_result()
    ->fetch_assoc();

    /*
    DELETE PHOTO FILE
    */

    if(
    !empty(
    $user['profile_photo']
    )
    ){

        $photoPath =
        "../uploads/profiles/".
        $user['profile_photo'];

        if(
        file_exists(
        $photoPath
        )
        ){

            unlink(
            $photoPath
            );
        }
    }

    /*
    DELETE FAVORITES
    */

    $stmt =
    $conn->prepare(
    "
    DELETE FROM favorites
    WHERE user_id=?
    "
    );

    $stmt->bind_param(
    "i",
    $userId
    );

    $stmt->execute();

    /*
    DELETE MESSAGES
    */

    $stmt =
    $conn->prepare(
    "
    DELETE FROM messages
    WHERE sender_id=?
    OR receiver_id=?
    "
    );

    $stmt->bind_param(
    "ii",
    $userId,
    $userId
    );

    $stmt->execute();

    /*
    DELETE USER CARS
    */

    $stmt =
    $conn->prepare(
    "
    DELETE FROM cars
    WHERE user_id=?
    "
    );

    $stmt->bind_param(
    "i",
    $userId
    );

    $stmt->execute();

    /*
    DELETE USER
    */

    $stmt =
    $conn->prepare(
    "
    DELETE FROM users
    WHERE id=?
    "
    );

    $stmt->bind_param(
    "i",
    $userId
    );

    $stmt->execute();

    session_destroy();

    header(
    "Location: ../index.php"
    );

    exit();

}

}

if(isset($_POST['change_password'])){

    $currentPassword =
    $_POST['current_password'];

    $newPassword =
    $_POST['new_password'];

    $confirmPassword =
    $_POST['confirm_password'];

    $stmt = $conn->prepare(
    "
    SELECT password
    FROM users
    WHERE id=?
    "
    );

    $stmt->bind_param(
    "i",
    $userId
    );

    $stmt->execute();

    $user =
    $stmt
    ->get_result()
    ->fetch_assoc();

    if(
    !password_verify(
        $currentPassword,
        $user['password']
    )
    ){

        $message =
        "Current password is incorrect.";

    }

    elseif(
    $newPassword !==
    $confirmPassword
    ){

        $message =
        "Passwords do not match.";

    }

    elseif(
    strlen($newPassword) < 8
    ){

        $message =
        "Password must be at least 8 characters.";

    }

    else{

        $hash =
        password_hash(
        $newPassword,
        PASSWORD_DEFAULT
        );

        $update =
        $conn->prepare(
        "
        UPDATE users
        SET password=?
        WHERE id=?
        "
        );

        $update->bind_param(
        "si",
        $hash,
        $userId
        );

        $update->execute();

        $message =
        "Password updated successfully.";
    }
}

?>

<div class="container py-4">

<h2>

Account Settings

</h2>

<?php if($message!=""){ ?>

<div class="alert <?php
echo strpos(
$message,
"successfully"
)!==false
?
"alert-success"
:
"alert-danger";
?>">

<?php echo $message; ?>

</div>

<?php } ?>

<div class="card shadow">

<div class="card-body">

<h4>

Change Password

</h4>

<form method="POST">

<input
type="password"
name="current_password"
class="form-control mb-3"
placeholder="Current Password"
required
>

<input
type="password"
name="new_password"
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
class="btn btn-primary"
name="change_password"
>

Update Password

</button>

</form>

<hr>

<h4 class="mt-4 text-danger">

Danger Zone

</h4>

<p>

Enter your password to
delete your account.

</p>

<form
method="POST"
onsubmit="
return confirm(
'Delete account permanently?'
);
"
>

<input
type="password"
name="delete_password"
class="form-control mb-3"
placeholder="Confirm Password"
required
>

<button
name="delete_account"
class="btn btn-danger"
>

Delete Account

</button>

</form>

</div>

</div>