<?php
    session_start();
    require 'connect.php';
    $id_don_hang = $_GET['id_don_hang'];
    $tai_khoan_nhan_vien = $_SESSION['tai_khoan_nhan_vien'];
    $don_hang_xac_nhan = $_SESSION['don_hang_xac_nhan'];

    $conn->query("UPDATE don_hang SET `tai_khoan_nhan_vien`='$tai_khoan_nhan_vien',`trang_thai`='1', `don_hang_xac_nhan`='$don_hang_xac_nhan' WHERE id_don_hang = '$id_don_hang'");
?>