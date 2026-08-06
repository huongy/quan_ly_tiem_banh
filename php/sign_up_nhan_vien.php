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
                        <img src="" alt="">
                    </div>
                    <ul class="nav__list">
                        <li class="nav__item"><a href="">Trang chủ</a></li>
                        <li class="nav__item"><a href="">Giới thiệu</a></li>
                        <li class="nav__item"><a href="home.php">Sản phẩm</a>
                            <ul class="item--c2">
                                <div>
                                    <li><a id="item--c2-center" href="">Bánh kem</a></li>
                                    <li><a href="">Bánh sinh nhật</a></li>
                                    <li><a href="">Bánh sự kiện</a></li>
                                    <li><a href="">Bánh cho trẻ em</a></li>
                                </div>
                                <div>

                                    <li><a id="item--c2-center" href="">Bánh mì</a></li>
                                    <li><a href="">Bánh mì kẹp</a></li>
                                    <li><a href="">Bánh cán lớp</a></li>
                                    <li><a href="">Bánh gối</a></li>
                                    <li><a href="">Bánh mì ngọt</a></li>

                                </div>
                                <div>
                                    <li><a id="item--c2-center" href="">Bánh ngọt</a></li>
                                    <li><a href="">Bánh bông lan</a></li>
                                    <li><a href="">Bánh Chiffon</a></li>
                                    <li><a href="">Bánh cuộn</a></li>
                                    <li><a href="">Bánh su kem</a></li>

                                </div>
                                <div>
                                    <li><a id="item--c2-center" href="">Bánh tráng miệng</a></li>
                                    <li><a href="">Bánh miếng</a></li>
                                    <li><a href="">Bánh mousse</a></li>
                                    <li><a href="">Tiramisu/ Caramen</a></li>
                                    <li><a href="">Sữa chua</a></li>
                                    <li><a href="">Panna cotta & Pudding</a></li>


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
                                <div>
                                    <li><a href="">Đăng kí</a></li>
                                    <li><a href="">Đăng nhập</a></li>
                                </div>

                            </ul>
                        </li>
                        <li class="nav__item"><a href=""><i class="fa-solid fa-cart-shopping"></i></a></li>
                    </ul>
                </div>
            </nav>
        </div>
        <div class="allpro">
            <h2> Đăng Ký </h2>
        </div>
    </header>
    <!-- section -->
    <p></p>
    <div class="container">
        <h1>Đăng ký tài khoản</h1>
        <hr>
        <form action="" method="get" id='form'>
            <div>
                <p>Tên tài khoản</p>
                <input type="text" id="ten_tai_khoan" name="ten_tai_khoan" placeholder="Nhập tên tài khoản của bạn"><br>
                <span class='notice' id="tai_khoan"></span>
            </div>

            <div>
                <p>Mật khẩu</p>
                <input type="password" id="mat_khau" name="mat_khau" placeholder="Nhập mật khẩu của bạn"><br>
                <span class='notice' id="password"></span>
            </div>

            <div>
                <p>Nhập lại mật khẩu</p>
                <input type="password" id="nhap_lai_mat_khau" name="nhap_lai_mat_khau"
                placeholder="Nhập lại mật khẩu của bạn"><br>
                <span class='notice' id="return_pass"></span>
            </div>

            <div>
                <p>Tên nhân viên</p>
                <input type="text" id="ten_nhan_vien" name="ten_nhan_vien" placeholder="Nhập tên của bạn"><br>
                <span class='notice' id="nhan_vien"></span>
            </div>

            <div>
            <p>Số điện thoại</p>
            <input type="number" class="sdt" id="so_dien_thoai" name="so_dien_thoai" placeholder="Nhập số điện thoại của bạn"><br>
            <span class='notice' id="phone_number"></span>
            </div>

            <div>
            <p>Email</p>
            <input type="text" id="email" name="email" placeholder="Nhập email của bạn"><br>
            <span class='notice' id="dia_chi_email"></span>
            </div>

            <div>
                <input type="submit" class="submit" value="Đăng kí" id='dang_ki' name='dang_ki'>
            </div>
        </form>
    </div>

    <?php
        if(isset($_GET['dang_ki'])){
        require 'connect.php';
        mysqli_set_charset($conn, 'UTF8');
            
            $ten_tai_khoan = $_GET["ten_tai_khoan"];
            $mat_khau = $_GET["mat_khau"];
            $ten_nhan_vien = $_GET["ten_nhan_vien"];
            $nhap_lai_mat_khau = $_GET["nhap_lai_mat_khau"];
            $so_dien_thoai = $_GET["so_dien_thoai"];
            $email = $_GET["email"];


            $sql = "INSERT INTO `nhan_vien`(`tai_khoan_nhan_vien`, `mat_khau`, `ho_ten`, `sdt`, `email`)
                 VALUES ('$ten_tai_khoan','$mat_khau','$ten_nhan_vien','$so_dien_thoai','$email')";
        
        if ($conn->query($sql))
        {
                echo "Bạn đã đăng kí thành công!";

        }
        else
        {
                echo "Đăng kí không thành công";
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


