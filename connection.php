
<?php

$database = new mysqli("localhost", "root", "", "doctor-db");
if ($database->connect_error) {
    die("Connection failed: " . $database->connect_error);
}

?>