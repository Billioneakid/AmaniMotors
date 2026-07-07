<?php
include '../includes/db.php';

$id = $_GET['id'];

$conn->query("
UPDATE cars
SET status='approved'
WHERE id='$id'
");

header("Location:index.php");