<?php

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "car_marketplace"
);

if ($conn->connect_error) {
    die("Connection failed");
}

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' =>0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();


  $timeout = 1800;

 if (isset($_SESSION['LAST_ACTIVITY']) > $timeout){

    session_unset();

    session_destroy();

    header("Location: /car_marketplace/auth/login.php");

    exit();
 }

}

    $_SESSION['LAST_ACTIVITY'] = time();



?>