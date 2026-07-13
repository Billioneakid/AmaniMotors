<?php
include 'includes/db.php';

$id = $_GET['id'];

$stmt = $conn->prepare("
SELECT cars.*, users.fullname,users.phone, users.verified_dealer
FROM cars
JOIN users ON cars.user_id = users.id
WHERE cars.id=?
");

$stmt->bind_param("i", $id);

$stmt->execute();

$car = $stmt->get_result()->fetch_assoc();

$carId = (int)$car['id'];

$ip = $_SERVER['REMOTE_ADDR'];

$stmt = $conn->prepare("
INSERT INTO car_views (
car_id,
ip_address
)
VALUES (?,?)
");

$stmt->bind_param(
"is",
$carId,
$ip
);

$stmt->execute();

$image_stmt = $conn->prepare("
SELECT * FROM car_images
WHERE car_id=?
ORDER BY is_cover DESC,id ASC
");

$image_stmt->bind_param("i", $id);

$image_stmt->execute();

$images = $image_stmt->get_result();

$similar = $conn->prepare("
SELECT * FROM cars
WHERE make=?
AND id != ?
AND status='approved'
LIMIT 3
");

$similar->bind_param(
    "si",
    $car['make'],
    $id
);

$similar->execute();

$similarCars = $similar->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?php echo $car['make']; ?>
        <?php echo $car['model']; ?>
    </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="icon" type="image/png" href="assets/images/favicon.png">

</head>

<body>

    <!-- NAVBAR -->

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">

        <div class="container">

            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img 
                src="assets/images/logo.png" 
                alt="Amani Motors Logo"
                height="50"
                class="me-2"
                >

                <span class="fw-bold fs-4">
                    AmaniMotors
                </span>
            </a>

        </div>

    </nav>

    <!-- MAIN -->

    <div class="container mt-4">

        <div class="row">

            <!-- LEFT SIDE -->

            <div class="col-lg-8">

                <!-- IMAGE SLIDER -->

                <div id="carSlider" class="carousel slide shadow rounded overflow-hidden">

                    <div class="carousel-inner">

                        <?php
                        $count = 0;

                        while ($img = $images->fetch_assoc()) {

                            ?>

                            <div class="carousel-item <?php if ($count == 0) {
                                echo 'active';
                            } ?>">

                                <img src="uploads/<?php echo htmlspecialchars($img['image']); ?>"
                                 class="slider-image"
                                 alt="Car Image"
                                 
                                 >
                                 

                            </div>

                            <?php
                            $count++;
                        }
                        ?>

                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#carSlider"
                        data-bs-slide="prev">

                        <span class="carousel-control-prev-icon"></span>

                    </button>

                    <button class="carousel-control-next" type="button" data-bs-target="#carSlider"
                        data-bs-slide="next">

                        <span class="carousel-control-next-icon"></span>

                    </button>

                </div>

                <!-- CAR INFO -->

                <div class="card shadow-sm mt-4 p-4">

                    <div class="d-flex
justify-content-between
align-items-center
flex-wrap">

                        <div>

                            <h2 class="fw-bold">

                                <?php echo $car['make']; ?>
                                <?php echo $car['model']; ?>

                            </h2>

                            <p class="text-muted">

                                📍 <?php echo $car['location']; ?>

                            </p>

                        </div>

                        <div>

                            <h2 class="text-success fw-bold">

                                KES <?php echo number_format($car['price']); ?>

                            </h2>

                        </div>

                    </div>

                    <hr>

                    <!-- SPECIFICATIONS -->

                    <div class="row text-center">

                        <div class="col-md-3 mb-3">

                            <h6 class="text-muted">
                                Year
                            </h6>

                            <h5>
                                <?php echo $car['year']; ?>
                            </h5>

                        </div>

                        <div class="col-md-3 mb-3">

                            <h6 class="text-muted">
                                Fuel
                            </h6>

                            <h5>
                                <?php echo $car['fuel_type']; ?>
                            </h5>

                        </div>

                        <div class="col-md-3 mb-3">

                            <h6 class="text-muted">
                                Mileage
                            </h6>

                            <h5>
                                <?php echo $car['mileage']; ?>
                            </h5>

                        </div>

                        <div class="col-md-3 mb-3">

                            <h6 class="text-muted">
                                Location
                            </h6>

                            <h5>
                                <?php echo $car['location']; ?>
                            </h5>

                        </div>

                    </div>

                </div>

                <!-- DESCRIPTION -->

                <div class="card shadow-sm mt-4 p-4">

                    <h4 class="fw-bold mb-3">

                        Description

                    </h4>

                    <p>

                        <?php echo nl2br($car['description']); ?>

                    </p>

                </div>

                <!-- SIMILAR CARS -->

                <div class="mt-5">

                    <h3 class="fw-bold mb-4">

                        Similar Cars

                    </h3>

                    <div class="row">

                        <?php while ($s = $similarCars->fetch_assoc()) { ?>

                            <div class="col-md-4 mb-4">

                                <div class="card shadow-sm car-card">

                                    <?php

                                    $imgQuery = $conn->query("
                                      SELECT * FROM car_images
                                       WHERE car_id=" . $s['id'] . "
                                       ORDER BY is_coverDESC,id ASC
                                         LIMIT 1
                                           ");

                                    $img = $imgQuery->fetch_assoc();

                                    ?>

                                    <img src="uploads/<?php echo $img['image']; ?>"
                                     class="card-img-top similar-img"
                                     alt="<?php echo htmlspecialchars($s['make'].''.$s['model']); ?>"
                                     >

                                    <div class="card-body">

                                        <h5>

                                            <?php echo $s['make']; ?>
                                            <?php echo $s['model']; ?>

                                        </h5>

                                        <p class="text-success fw-bold">

                                            KES <?php echo number_format($s['price']); ?>

                                        </p>

                                        <a href="car.php?id=<?php echo $s['id']; ?>" class="btn btn-dark w-100">

                                            View Car

                                        </a>

                                    </div>

                                </div>

                            </div>

                        <?php } ?>

                    </div>

                </div>

            </div>

            <!-- RIGHT SIDE -->

            <div class="col-lg-4">

                <!-- SELLER CARD -->

                <div class="card shadow-sm p-4 sticky-top">

                    <h4 class="fw-bold mb-3">
                        Seller Information
                    </h4>

                    <div class="d-flex align-items-center mb-3">

                        <div class="seller-avatar">
                            <?php echo strtoupper(substr($car['fullname'], 0, 1)); ?>
                        </div>

                        <div class="ms-3">

                            <h5 class="mb-0">
                                <?php echo $car['fullname']; ?>
                            </h5>

                            <p class="text-muted mb-0">
                                <?php if (
                                    isset($car['verified_dealer']) &&
                                    $car['verified_dealer'] == 1
                                ) { ?>
                                    Verified Seller
                                <?php } else { ?>
                                    Seller
                                <?php } ?>
                            </p>

                        </div>

                    </div>

                    <hr>

                    <?php
                    $phoneDigits = preg_replace('/\D+/', '', $car['phone']);
                    ?>

                    <a target="_blank" href="https://wa.me/<?php echo $phoneDigits; ?>"
                        class="btn btn-success w-100 mb-3">
                        <i class="fab fa-whatsapp"></i> Chat on WhatsApp
                    </a>

                    <a href="messages/chat.php?user=<?php echo (int) $car['user_id']; ?>&car=<?php echo (int) $car['id']; ?>"
                        class="btn btn-primary w-100 mb-3">
                        <i class="fa fa-comments"></i> Chat with Seller
                    </a>

                    <a href="tel:<?php echo $car['phone']; ?>" class="btn btn-dark w-100 mb-3">
                        <i class="fa fa-phone"></i> Call Seller
                    </a>

                    <a href="boost_listing.php?car_id=<?php echo (int) $car['id']; ?>"
                        class="btn btn-warning w-100 mb-3">
                        <i class="fa fa-bolt"></i> Boost Listing
                    </a>

                    <button class="btn btn-outline-dark w-100">
                        <i class="fa fa-heart"></i> Save Car
                    </button>

                </div>

                <!-- LOAN CALCULATOR -->

                <div class="card shadow-sm p-4 mt-4">

                    <h4 class="fw-bold mb-3">

                        Loan Calculator

                    </h4>

                    <input type="number" id="deposit" class="form-control mb-3" placeholder="Deposit Amount">

                    <input type="number" id="months" class="form-control mb-3" placeholder="Repayment Months">

                    <button onclick="calculateLoan()" class="btn btn-warning w-100">

                        Calculate

                    </button>

                    <div id="loanResult" class="mt-3 fw-bold">

                    </div>

                </div>

                <!-- SHARE -->

                <div class="card shadow-sm p-4 mt-4">

                    <h5 class="fw-bold mb-3">

                        Share Listing

                    </h5>

                    <div class="d-flex gap-2">

                        <button class="btn btn-primary flex-fill">

                            Facebook

                        </button>

                        <button class="btn btn-info flex-fill text-white">

                            Twitter

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- FOOTER -->

    <footer class="bg-dark text-white mt-5 py-4">

        <div class="container text-center">

            <p class="mb-0">

                © <?php echo date('Y'); ?>
                AmaniMotors Kenya

            </p>

        </div>

    </footer>

    <!-- JS -->

    <script>

        function calculateLoan() {

            let price = <?php echo $car['price']; ?>;

            let deposit =
                document.getElementById('deposit').value;

            let months =
                document.getElementById('months').value;

            let balance = price - deposit;

            let monthly = balance / months;

            document.getElementById('loanResult').innerHTML =

                "Estimated Monthly Payment: KES " +

                monthly.toFixed(0);

        }

    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>