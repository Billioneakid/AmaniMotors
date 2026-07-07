<?php

include '../includes/db.php';

$id = $_GET['id'];

$days = 30;

$conn->query("

UPDATE cars

SET

featured=1,

featured_until =
DATE_ADD(NOW(), INTERVAL $days DAY)

WHERE id='$id'

");

header("Location:index.php");