<?php
    session_start();
    require "connect.php";
    $id_sp = $_GET["id_sp"];
    $results = $conn->query("SELECT * FROM `san_pham` WHERE  id_san_pham =". $id_sp ."");
    $row = $results->fetch_assoc();
    $ten_sp = $row['ten_san_pham'];
    $loai_banh = $row['loai_banh'];
    $tinh_trang = $row['tinh_trang'];
    $gia = number_format($row["gia"], 0, '', '.');
    $image = $row['image'];

    $_SESSION["image_ss"] = $image;
    $_SESSION["ten_sp_ss"] = $ten_sp;
    $_SESSION["loai_banh_ss"] = $loai_banh;
    $_SESSION["tinh_trang_ss"] = $tinh_trang;
    $_SESSION["gia_ss"] = $gia;
    $_SESSION["id_sp_ss"] = $id_sp;
?>