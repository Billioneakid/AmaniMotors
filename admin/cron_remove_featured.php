<?php

include 'includes/db.php';

$conn->query("

UPDATE cars

SET featured=0

WHERE featured_until < NOW()

");