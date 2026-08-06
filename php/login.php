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
    <script src = "../js/login.js"></script>
    
    <style>
        .container {
            width: 300px;
            margin-top: 70px;
            margin-left: 40%;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            border-top: 5px solid #cd9b32;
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

        .container input[type="submit"] {
            background-color: #cd9b32;
            padding: 14px 20px;
            margin: 8px 0;
            border: none;
            cursor: pointer;
            width: 100%;
        }
    </style>
</head>

<body>
<?php
    session_start();
        if(isset($_SESSION['tai_khoan_khach_hang']) || isset($_SESSION['tai_khoan_nhan_vien'])){
            echo "<script type='text/javascript'>document.location.href='../html/trang_chu.html';</script>";
        }
    ?>
     <header>
        <div class="header">
            <nav>
                <div class="nav">
                    <div class="nav__img">
                        <img src="../img/logo2.png" width="30%"  alt="">
                    </div>
                    <ul class="nav__list">
                        <li class="nav__item"><a href="trang_chu.html">Trang chủ</a></li>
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
                                            <li><a href="update_lh_kh.php">Sửa Lịch Hẹn</a></li>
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
                                        <li><a href="lich_hen.php">Duyệt lịch hẹn</a></li>
                                        <li><a href="delete_dat_lich.php">Xóa lịch hẹn</a></li>
                                        <li><a href="search_dat_lich.php">Tìm kiếm lịch hẹn</a></li>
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
            <h2>Đăng nhập </h2>
        </div>
    </header>
    <p></p>

    <p></p>

    <div class="container">
        <h1>Đăng nhập</h1>
        <form id="form">
            <p>Tên tài khoản</p>
            <input type="text" id="ten_tai_khoan" name="ten_tai_khoan" placeholder="Nhập tên tài khoản của bạn">
       
            <p>Mật khẩu</p>
            <input type="password" id="mat_khau" name="mat_khau" placeholder="Nhập mật khẩu của bạn">
            <input type="submit" value="Đăng nhập" id="dang_nhap" name="dang_nhap">
        </form>
    </div>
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
                        <!-- <img src="../img/payment_1.jpg" alt="">
                    <img src="../img/payment_2.jpg" alt="">
                    <img src="../img/payment_3.jpg" alt=""> -->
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


