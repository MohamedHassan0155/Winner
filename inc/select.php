<?php

$select = "SELECT * FROM users ORDER BY RAND() LIMIT 1";
$rows = mysqli_query($conn, $select);
$users = mysqli_fetch_all($rows, MYSQLI_ASSOC);

