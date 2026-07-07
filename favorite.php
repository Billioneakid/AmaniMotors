<?php

include 'includes/db.php';

if(!isset($_SESSION['user_id'])){

    echo "login_required";

    exit();
}

$user_id = $_SESSION['user_id'];

$car_id = $_POST['car_id'];

$check = $conn->prepare("
SELECT * FROM favorites
WHERE user_id=?
AND car_id=?
");

$check->bind_param(
    "ii",
    $user_id,
    $car_id
);

$check->execute();

$result = $check->get_result();

if($result->num_rows > 0){

    $delete = $conn->prepare("
    DELETE FROM favorites
    WHERE user_id=?
    AND car_id=?
    ");

    $delete->bind_param(
        "ii",
        $user_id,
        $car_id
    );

    $delete->execute();

    echo "removed";

}else{

    $insert = $conn->prepare("
    INSERT INTO favorites(user_id,car_id)
    VALUES(?,?)
    ");

    $insert->bind_param(
        "ii",
        $user_id,
        $car_id
    );

    $insert->execute();

    echo "added";
}
?>