<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "proyek"
);

if (!$conn) {
    die("Koneksi Gagal : " . mysqli_connect_error());
}
?>