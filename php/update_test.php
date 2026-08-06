<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa thông tin cá nhân</title>
</head>
<body>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRODUCS</title>
    <link rel="stylesheet" href="../css/all_pro.css">
    <link rel="stylesheet" href="../css/pro_detail.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.4.2/css/all.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Borel&family=Croissant+One&family=Dancing+Script&family=Inconsolata:wght@300;500&family=Lato:wght@300&family=Martian+Mono:wght@300&family=Mooli&family=Pacifico&family=Playball&family=Roboto+Condensed&family=Roboto+Mono:ital@1&family=Roboto:ital@1&display=swap"
        rel="stylesheet">
         <?php 
            require 'connect.php';
            session_start();
        ?> 
        <style>
            .nav__list ul.item-c2 {
                position: absolute;
                list-style: none;
                border: 1px solid #fff;
                border-radius: 5px;
                width: 13%;
                height: auto;
                margin-top: 10px;
                margin-left: -4%;
                padding: 0px;
                background-color: #fff;
                display: none;
                padding: 0;
            }
            .nav__list ul.item-c2 li a {
                color: #333;

            }
            .nav__list li:hover ul.item-c2 {
                display: block;
                color: #cd9b32;
                /* khi nhay chuot thanh menu hien ra*/
            }
            .nav__list ul.item-c2 a {
                padding: 20px 10px;
            }

            .item-c2 li {
                margin-top: 10px;
            }

            .nav__list li ul.item-c2 a:hover {
                color: #cd9b32;
            }

            .introduce {
                margin-top: 30px;
                display: flex;
                justify-content: space-evenly;
                flex-wrap: wrap;
            }

            .int--img {
                position: relative;
                width: 320;
                height: 400;
                overflow: hidden;
                /*khi di chuot vao anh khong bi tran ra ngoai */
            }

            .int--img img {
                display: block;
                /* de khi di chuot anh khong bi so le */
                transition: all 0.9s ease-in-out;
                /* lam cham qtrinh phong to */
            }

            .int--img img:hover {
                transform: scale(1.1);
                /* khi nháy chuột vào ảnh sẽ zoom lên */
                opacity: 0.8;
            }

            .int--img h3 {
                position: absolute;
                text-align: center;
                padding: 7px 10px;
                font-weight: 800;
                font-size: 30px;
                margin-top: -15px;
                top: 85%;
                height: 18.7%;
                width: 100%;
                font-family: "Playball", cursive;
                font-style: normal;
                background: rgba(225, 225, 225, 0.68);
            }

            .int--font-s {
                position: absolute;
                top: 93%;
                left: 40%;
                font-family: "Playball", cursive;
                font-style: normal;
            }

            .int--font-s a {
                text-decoration: none;
                color: black;
            }

            .int--font-s a:hover {
                color: #cd9b32;
            }

            .container {
                width: 300px;
                margin-top: 70px;
                margin-left: 40%;
                padding: 20px;
                border: 1px solid #ccc;
                border-radius: 5px;
                border-top: 5px solid #f1b05b;
            }

            .container h1 {
                text-align: center;
                margin-bottom: 20px;
            }

            .container input[type="text"],
            .container input[type="password"] {
                width: 100%;
                padding: 12px 20px;
                margin: 8px 0;
                display: inline-block;
                border: 1px solid #ccc;
                box-sizing: border-box;
            }
            .submit {
                background-color: #e79f33;
                padding: 14px 20px;
                margin: 8px 0;
                border: none;
                cursor: pointer;
                width: 100%;
            }

            .sdt {
                width: 100%;
                padding: 12px 20px;
                margin: 8px 0;
                display: inline-block;
                border: 1px solid #ccc;
                box-sizing: border-box;
            }
            .notice{
                color: red
            }

            .login{
                color: red;
                font-size: 19px;
                border: 1px solid pink;
                background-color: rgb(251, 206, 213);
                border-radius: 5px;
                padding: 5px 10px;
            }
    </style>
</head>

<body>
<header>
        <div class="header">
            <nav>
                <div class="nav">
                    <div class="nav__img">
                        <img src="../img/logo2.png" width="30%"  alt="">
                    </div>
                    <ul class="nav__list">
                        <li class="nav__item"><a href="">Trang chủ</a></li>
                        <li class="nav__item"><a href="">Giới thiệu</a></li>
                        <li class="nav__item"><a href="home.php">Sản phẩm</a>
                            <ul class="item--c2">
                                <div>
                                    <li><a id="item--c2-center" href="banh_kem.php">Bánh kem</a></li>
                                    <li><a href="banh_sinh_nhat.php">Bánh sinh nhật</a></li>
                                    <li><a href="banh_su_kien.php">Bánh sự kiện</a></li>
                                    <li><a href="banh_cho_tre_em.php">Bánh cho trẻ em</a></li>
                                </div>
                                <div>

                                    <li><a id="item--c2-center" href="banh_mi.php">Bánh mì</a></li>
                                    <li><a href="banh_mi_kep.php">Bánh mì kẹp</a></li>
                                    <li><a href="banh_can_lop.php">Bánh cán lớp</a></li>
                                    <li><a href="banh_goi.php">Bánh gối</a></li>
                                    <li><a href="banh_mi_ngot.php">Bánh mì ngọt</a></li>

                                </div>
                                <div>
                                    <li><a id="item--c2-center" href="banh_ngot.php">Bánh ngọt</a></li>
                                    <li><a href="banh_bong_lan.php">Bánh bông lan</a></li>
                                    <li><a href="banh_chiffon.php">Bánh Chiffon</a></li>
                                    <li><a href="banh_cuon.php">Bánh cuộn</a></li>
                                    <li><a href="banh_su_kem.php">Bánh su kem</a></li>

                                </div>
                                <div>
                                    <li><a id="item--c2-center" href="banh_trang_mieng.php">Bánh tráng miệng</a></li>
                                    <li><a href="banh_mieng.php">Bánh miếng</a></li>
                                    <li><a href="banh_mousse.php">Bánh mousse</a></li>
                                    <li><a href="tiramisu.php">Tiramisu/ Caramen</a></li>
                                    <li><a href="sua_chua.php">Sữa chua</a></li>
                                    <li><a href="pana.php">Panna cotta & Pudding</a></li>
                                </div>
                            </ul>
                        </li>
                        <li class="nav__item"><a href="">Tin tức</a></li>
                        <li class="nav__item"><a href="">Liên hệ</a></li>
                        <li class="nav__item"><a href="">Hệ thống cửa hàng</a></li>
                    </ul>

                    <ul class="nav__list">
                        <li class="nav__item"><a href=""><i class="fa-solid fa-magnifying-glass"></i></a></li>
                        <li class="nav__item"><a href=""><i class="fa-solid fa-user"></i></a>
                            <ul class="item-c2">
                            <?php
                                    if(isset($_SESSION['tai_khoan_khach_hang'])){
                                        echo '<li><a href="update_khach_hang.php">Sửa Thông Tin Cá Nhân</a></li>
                                            <li><a href="update_lh_kh.php">Sửa đơn hàng</a></li>
                                            <li><a href="logout.php">Đăng Xuất</a></li>';
                                    }
                                
                                    if (isset($_SESSION['tai_khoan_nhan_vien'])) 
                                    {
                                    // Lấy id_nhiem_vu của nhân viên từ cơ sở dữ liệu
                                        $tai_khoan_nhan_vien = $_SESSION['tai_khoan_nhan_vien'];
                                        $sql = "SELECT id_nhiem_vu FROM `nhan_vien` WHERE tai_khoan_nhan_vien = '$tai_khoan_nhan_vien'";
                                        $result = $conn->query($sql);
                                        if ($result->num_rows > 0) 
                                        {
                                            $row = $result->fetch_assoc();
                                            $_SESSION['id_nhiem_vu'] = $row['id_nhiem_vu'];
                                        }
                                    } 

                                    if (isset($_SESSION['tai_khoan_nhan_vien']) && $_SESSION['id_nhiem_vu'] == 1)
                                    {
                                        echo '<li><a href="phan_nhiem_vu.php">Phân Nhiệm Vụ</a></li>';
                                        echo '<li><a href="delete_nhan_vien.php">Xóa nhân viên</a></li>';
                                        echo '<li><a href="insert_dich_vu.php">Thêm dịch vụ</a></li>';
                                        echo '<li><a href="update_dich_vu.php">Sửa dịch vụ</a></li>';
                                        echo '<li><a href="delete_dich_vu.php">Xóa dịch vụ</a></li>';
                                        echo '<li><a href="search_dich_vu.php">Tìm kiếm dịch vụ</a></li>';
                                        echo '<li><a href="delete_khach_hang1.php">Xóa khách hàng</a></li>';
                                    }

                                    if (isset($_SESSION['tai_khoan_nhan_vien']))
                                    {
                                        echo '<li><a href="update_nhan_vien.php">Sửa Thông Tin</a></li>
                                        <li><a href="lich_hen.php">Duyệt đơn hàng</a></li>
                                        <li><a href="delete_don_hang.php">Xóa đơn hàng</a></li>
                                        <li><a href="search_don_hang.php">Tìm kiếm đơn hàng</a></li>
                                        <li><a href="search_khach_hang.php">Tìm kiếm khách hàng</a></li>
                                        <li><a href="logout.php">Đăng Xuất</a></li>';
                                    }
                                
                                    // nếu khi đăng xuất thì sẽ trở về trang chủ với 2 chức năng
                                    if(!isset($_SESSION['tai_khoan_khach_hang']) && !isset($_SESSION['tai_khoan_nhan_vien'])){
                                        echo '<li><a href="login.php">Đăng Nhập</a></li>
                                            <li><a href="sign_up.html">Đăng Kí</a></li>';
                                    }   
                                ?>

                            </ul>
                        </li>
                        <li class="nav__item"><a href=""><i class="fa-solid fa-cart-shopping"></i></a></li>
                    </ul>
                </div>
            </nav>
        </div>
        <div class="allpro">
            <h2> Sửa thông tin cá nhân </h2>
        </div>
    </header>
    <p></p>
    <?php
        mysqli_set_charset($conn, 'UTF8');
        if(!isset($_SESSION['tai_khoan_khach_hang'])){
            die('<span Vui lòng <a class="login" href="login.php">Đăng nhập</a> thì bạn mới có thể sửa thông tin cá nhân !</span>');
        }
    ?>
    <div class="container">
        <h1>Sửa tài khoản</h1>
        <hr>
        <form method="post" id="form">
            <div>
                <p>Tên tài khoản</p>
                <input type="text" id="tai_khoan_khach_hang" name="tai_khoan_khach_hang" placeholder="Nhập tên tài khoản của bạn" value="<?php echo $_SESSION['tai_khoan_khach_hang']; ?>"><br>
                <span class='notice' id="tai_khoan"></span>
            </div>

            <div>
                <p>Mật khẩu</p>
                <input type="password" id="mat_khau" name="mat_khau" placeholder="Nhập mật khẩu của bạn" value="<?php echo $_SESSION['mat_khau']; ?>"><br>
                <span class='notice' id="password"></span>
            </div>

            <div>
                <p>Tên khách hàng</p>
                <input type="text" id="ten_khach_hang" name="ten_khach_hang" placeholder="Nhập tên của bạn" value="<?php echo $_SESSION['ten_khach_hang']; ?>"><br>
                <span class='notice' id="khach_hang"></span>
            </div>

            <div>
                <input type="submit" class="submit" value="Sửa" id='update' name='update'>
            </div>
        </form>
    </div>
    <?php
        if(isset($_POST['update'])){ 
            // Các dòng lấy dữ liệu từ form
            $tai_khoan_khach_hang = $_SESSION['tai_khoan_khach_hang'];
            $mat_khau = $_POST['mat_khau'];
            $ten_khach_hang = $_POST['ten_khach_hang'];
            $sql = "UPDATE `khach_hang` SET `mat_khau`='$mat_khau',`ho_ten`='$ten_khach_hang' WHERE `tai_khoan_khach_hang` = '$tai_khoan_khach_hang'";
        
            if ($conn->query($sql) === TRUE) {
                echo 'Bạn đã sửa thành công! Vui lòng quay lại <a class="login" href="home.php">Trang sản phẩm</a> ';
            } else {
            echo 'Lỗi khi cập nhật: ' . $conn->error;
            }
        }   
        
    ?>  
    <p></p>

    <footer>
        <div class="footer">
            <div id="footer">
                <div class="ft_pay">
                    <div><img src="../img/logo.png" width="30%"  alt=""></div>
                    <div>Hãy đến với Dola Bakery và hãy để những món bánh tuyệt vời của chúng tôi làm cho cuộc sống bạn
                        thêm ngọt ngào</div>
                    <div class="yellow">HÌNH THỨC THANH TOÁN</div>
                    <div>
                        <!-- <img src="/img/payment_1.jpg" alt="">
                    <img src="/img/payment_2.jpg" alt="">
                    <img src="/img/payment_3.jpg" alt=""> -->
                    </div>
                </div>

                <div class="ft_policy">
                    <div class="yellow">CHÍNH SÁCH</div>
                    <div class="policy">Chính sách thành viên</div>
                    <div class="policy">Chính sách thanh toán</div>
                    <div class="policy">Hướng dẫn mua hàng</div>
                    <div class="policy">Quà tặng tri ân</div>
                    <div class="policy">Bảo mật thông tin cá nhân</div>
                </div>

                <div class="ft_inf">
                    <div class="yellow">THÔNG TIN CHUNG</div>
                    <div class="inf"><span id="yellow">Địa chỉ: </span>70 Lữ Gia, Phường 15, Quận 11, TP.HCM</div>
                    <div class="inf"><span id="yellow">Điện thoại:</span>1900 6750</div>
                    <div class="inf"><span id="yellow">Email: </span>lyt10273@gmail.com</div>
                    <div class="yellow">LIÊN KẾT SÀN</div>
                    <div>

                    </div>
                </div>

                <div class="ft_sp">
                    <div class="yellow">HỖ TRỢ</div>
                    <div class="sp" style="font-weight: bold;">MUA ONLINE (08:00 - 21:00 mỗi ngày)</div>
                    <div class="yellow">19006750</div>
                    <div class="sp">Tất cả các ngày trong tuần (Trừ tết Âm Lịch)</div>
                    <div class="sp" style="font-weight: bold;">GÓP Ý & KHIẾU NẠI (08:30 - 20:30)</div>
                    <div class="yellow">19006750</div>
                    <div class="sp">Tất cả các ngày trong tuần (Trừ tết Âm Lịch)</div>
                    <div class="yellow">MẠNG XÃ HỘI</div>
                    <div>

                    </div>
                </div>
            </div>
        </div>
    </footer>

</body>

</html>
</body>
</html>