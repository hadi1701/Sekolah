<?php

$conn = mysqli_connect("localhost", "ppkpipos1", "ppkpipos1", "regis");

function query($query) {
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

function search($keyword) {
    $query = "SELECT * FROM registrasi
              WHERE Nama LIKE '%$keyword%' 
              OR AsalSekolah LIKE '%$keyword%'";
    return query($query);
}