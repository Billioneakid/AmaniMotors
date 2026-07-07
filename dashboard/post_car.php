<?php
include '../includes/db.php';
include '../includes/csrf.php';
include '../includes/auth.php';

if(isset($_POST['submit'])){


    verify_csrf();
    $make = $_POST['make'];
    $model = $_POST['model'];
    $year = $_POST['year'];
    $price = $_POST['price'];
    $mileage = $_POST['mileage'];
    $location = $_POST['location'];
    $fuel = $_POST['fuel'];
    $description = $_POST['description'];

    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("
    INSERT INTO cars
    (user_id,make,model,year,price,mileage,location,fuel_type,description)

    VALUES

    (?,?,?,?,?,?,?,?,?)
    ");

    $stmt->bind_param(
        "issidssss",
        $user_id,
        $make,
        $model,
        $year,
        $price,
        $mileage,
        $location,
        $fuel,
        $description
    );

    $stmt->execute();

    $car_id = $conn->insert_id;

    foreach($_FILES['images']['tmp_name'] as $key => $tmp){

        $image = time().$_FILES['images']['name'][$key];

        move_uploaded_file(
            $tmp,
            "../uploads/".$image
        );

        $img_stmt = $conn->prepare("
        INSERT INTO car_images(car_id,image)
        VALUES(?,?)
        ");

        $img_stmt->bind_param(
            "is",
            $car_id,
            $image
        );

        $img_stmt->execute();
    }

    echo "Car submitted for approval";
}
?>

<form method="POST" enctype="multipart/form-data">

<input
type="hidden"
name="csrf_token"
value="<?php echo csrf_token(); ?>" 
>

<input type="text" name="make" placeholder="Toyota">

<input type="text" name="model" placeholder="Premio">

<input type="number" name="year" placeholder="2018">

<input type="number" name="price" placeholder="2500000">

<input type="text" name="mileage" placeholder="50000 KM">

<input type="text" name="location" placeholder="Nairobi">

<select name="fuel">
<option>Petrol</option>
<option>Diesel</option>
<option>Hybrid</option>
</select>

<textarea name="description"></textarea>

<input type="file" name="images[]" multiple>

<button name="submit">
Post Car
</button>

</form>