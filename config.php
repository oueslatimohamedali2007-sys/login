<?php
session_start();

$conn = new mysqli("localhost", "root", "", "auth_db");

if ($conn->connect_error) {
    die("Erreur DB");
}
?>