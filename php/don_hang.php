<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ĐẶT HÀNG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.4.2/css/all.css">
    <title>Document</title>
    <link rel="stylesheet" href="../css/don_hang.css">
    <link rel="stylesheet" href="../css/all_pro.css">
    <link rel="stylesheet" href="../css/pro_detail.css">
    <link rel="stylesheet" href="../css/danh_gia_san_pham.css">
    <?php  session_start();?>
    <style>
        .dat_lich{
            margin-left: 20%;
        }
        .login{
            color: red;
            font-size: 19px;
            border: 1px solid pink;
            background-color: rgb(251, 206, 213);
            border-radius: 5px;
            padding: 5px 10px;
        }
        .submit {
        background-color: #dbaf51;
        border: 1px solid #cd9b33;
        border-bottom: 2px solid #cd9b33;
        border-right: 2px solid #cd9b33;
        color: #5d4206;
        font-size: 17px;
        font-family: Arial, Helvetica, sans-serif;
        border-radius: 5px;
        padding: 10px 30px;
        margin-left: 110px;
        width: 10%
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
    </header>
        <div class="datlich">
            <h2>Hãy để chúng tôi được phục vụ bạn.</h2>
        </div>
        <div class="phu_de1">
            Vui lòng nhập đủ thông tin, nhân viên của chúng tôi sẽ điện lại tư vấn sau ít phút!
        </div>
    
        <form action="" id="form" method="POST">
            <div class="input-group mb-3">
                <span class="input-group-text">Số điện thoại</span>
                <input type="text" id="sdt" name="sdt" class="form-control"
                    placeholder="Nhập số điện thoại của bạn " aria-label="Username">
                
            </div>

            <div class="input-group mb-3">
                <span class="input-group-text">Địa chỉ</span>
                <input type="text" id="dia_chi" name="dia_chi" class="form-control"
                    placeholder="Nhập địa chỉ " aria-label="Username">
                
            </div>
    
            <label for="basic-url" class="form-label"><b id="hen_kham">Bạn có thể đặt bánh tại Splendid bất cứ khi nào
                    ^^</b></label>
            <p></p>
    
            <div class="input-group">
                <span class="input-group-text">Nội dung</span>
                <textarea class="form-control" aria-label="With textarea"></textarea>
            </div>
            <div style="text-align: center;">
                <input class="submit" id="submit" name="submit" type="submit" value="Gửi">
            </div>
        </form>

        <?php
            require 'connect.php';
            mysqli_set_charset($conn, 'UTF8');
            if(isset($_POST["submit"])){
                $sdt = $_POST["sdt"];
                $dia_chi = $_POST["dia_chi"];
                $tai_khoan_khach_hang = $_SESSION['tai_khoan_khach_hang'];
                $sql1 = "INSERT INTO `don_hang`(`tai_khoan_khach_hang`,`sdt`,`dia_chi`) 
                            VALUES ('$tai_khoan_khach_hang','$sdt','$dia_chi')";
                if ($conn->query($sql1)){
                    echo 'Đặt hàng thành công! Mời quý khách quay lại <a class="login" href="trang_chu.html">Trang chủ</a> ';
                } 
                else {
                    echo 'Đặt hàng không thành công';
                }
            }       
        ?>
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