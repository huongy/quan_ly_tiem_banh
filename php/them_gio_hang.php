<?php
    session_start();
    require "connect.php";
    mysqli_set_charset($conn, 'UTF8');

    $id_sp = $_GET["id_sp"];
    $so_luong = $_GET['so_luong'];
    $tai_khoan_khach_hang = $_SESSION['tai_khoan_khach_hang'];
    echo $tai_khoan_khach_hang;

    $sql = "INSERT INTO `san_pham_gio_hang`(`tai_khoan_khach_hang`, `id_san_pham`, `so_luong`) VALUES ('$tai_khoan_khach_hang','$id_sp','$so_luong')";  
    $conn->query($sql);
?>