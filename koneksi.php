<?php
$mysqli = new mysqli("localhost", "root", "", "bookonline");

// Periksa koneksi
if ($mysqli->connect_error) {
    die("Koneksi gagal: " . $mysqli->connect_error);
}
