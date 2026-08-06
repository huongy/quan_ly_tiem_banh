<?php
    session_start();
    echo $_SESSION['so_luong_ss']
?>

<!-- <?php
    session_start();
    require 'connect.php';
    mysqli_set_charset($conn, 'UTF8'); 
    $ten_tai_khoan = $_GET["ten_tai_khoan"];
    $mat_khau = $_GET["mat_khau"];
    $sql = "SELECT * FROM `khach_hang` WHERE tai_khoan_khach_hang ='$ten_tai_khoan' AND mat_khau = '$mat_khau'";
    $result = $conn->query($sql);
    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
        $_SESSION['tai_khoan_khach_hang'] =  $ten_tai_khoan;
        $_SESSION['mat_khau'] = $mat_khau;
        $_SESSION['ten_khach_hang'] = $row['ho_ten'];
    }

    $sql1 = "SELECT * FROM `nhan_vien` WHERE tai_khoan_nhan_vien ='$ten_tai_khoan' AND mat_khau = '$mat_khau'";
    $result1 = $conn->query($sql1);
    if($result1->num_rows > 0){
        $row1 = $result1->fetch_assoc();
        $_SESSION['tai_khoan_nhan_vien'] =  $ten_tai_khoan;
        $_SESSION['mat_khau'] = $mat_khau;
    }
    
    if($result->num_rows == 0 || $result1->num_rows == 0){
        echo 'tên tài khoản hoặc mật khẩu không chính xác, vui lòng thử lại';
    }
    else{
        echo 'đăng nhập thành công';
    }
?> -->