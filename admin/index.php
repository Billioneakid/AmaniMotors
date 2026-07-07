<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();



include '../includes/db.php';

$result = $conn->query(
    "SELECT * FROM cars WHERE status='pending'"
);

while($car = $result->fetch_assoc()){

    echo $car['make']." ".$car['model'];

    ?>

    <a href="approve.php?id=<?php echo $car['id']; ?>">
        Approve
    </a>

    <a
href="feature.php?id=<?php echo $car['id']; ?>"
class="btn btn-warning"
>

Feature Listing

</a>

    <br><br>

<?php } ?>