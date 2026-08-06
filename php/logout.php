
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Đăng xuất</title>  
</head>
<body>
    <?php
        session_start();
        // nếu không đăng nhập 1 trong 2 tài khoản của khách và nhân viên thì sẽ đăng xuất 
        if(!isset($_SESSION['tai_khoan_khach_hang']) && !isset($_SESSION['tai_khoan_nhan_vien'])){
           die('Bạn chưa đăng nhập! Vui lòng <a class="login" href="login.php">đăng nhập</a> để truy cập vào Website');
        }   
        else{
            unset($_SESSION['tai_khoan_khach_hang']);
            unset($_SESSION['tai_khoan_nhan_vien']);
            unset($_SESSION['mat_khau']);
            unset($_SESSION['so_dien_thoai']);
            unset($_SESSION['ten_khach_hang']);
            unset($_SESSION['email']);
            header("location: home.php");
        }     
    ?>
</body>
</html>
</html>