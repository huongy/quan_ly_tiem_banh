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
            <h2> Bánh tráng miệng </h2>
        </div>
    </header>
    <p></p>

    <!-- <section> -->
    <div class="introduce">
        <div class="int--img">
            <img src="../img/img_top_1.jpg" alt="">
            <h3 class="int--font">Bánh kếp</h3>
            <div class="int--font-s"><a href="">Xem ngay</a></div>
        </div>
        <div class="int--img">
            <img src="../img/img_top_2.jpg" alt="">
            <h3 class="int--font">Bánh su kem</h3>
            <div class="int--font-s"><a href="">Xem ngay</a></div>
        </div>
        <div class="int--img">
            <img src="../img/img_top_3.jpg" alt="">
            <h3 class="int--font">Bánh mì nướng</h3>
            <div class="int--font-s"><a href="">Xem ngay</a></div>
        </div>
        <div class="int--img">
            <img src="../img/img_top_4.jpg" alt="">
            <h3 class="int--font">Bánh khác</h3>
            <div class="int--font-s"><a href="">Xem ngay</a></div>
        </div>
    </div>

    <div class="allpro">
        <h2 style="color: black;"> Bánh tráng miệng </h2>
    </div>

    <div class="img--title">
        <img src="../img/title.png" alt="">
    </div>

    <div class="container">
        <div class="pro--item">
            <div id="dir--pro">
                <div class="dir--pro">
                    <div id="title">DANH MỤC SẢN PHẨM</div>
                    <ul>
                        <li><a href="">Bánh mì</a></li>
                        <li><a href="">Bánh kem </a></li>
                        <li><a href="">Bánh khô</a></li>
                        <li><a href="">Bánh ngọt</li>
                        <li><a href="">Bánh tráng miệng</li>
                        <li><a href="">Bánh đông lạnh </li>
                        <li><a href="">Bánh theo mùa</a></li>
                    </ul>
                </div>
                <div class="san_pham">
                    <h2>Bộ Lọc sản phẩm</h2>
                    <p>Giúp bạn tìm sản phẩm nhanh hơn</p>
                </div>


                <div class="dir--pro">
                    <div id="title">MỨC GIÁ SẢN PHẨM</div>
                    <ul class="content">
                        <div>
                            <a href=""><input type="checkbox"> Từ 10.000đ - 50.000đ</a>
                        </div>
                        <div>
                            <a href=""><input type="checkbox"> Từ 50.000đ - 100.000đ</a>
                        </div>
                        <div>
                            <a href=""><input type="checkbox"> Từ 100.000đ - 200.</a>
                        </div>
                        <div>
                            <a href=""><input type="checkbox"> Từ 200.000đ - 300.000đ</a>
                        </div>
                        <div>
                            <a href=""><input type="checkbox"> Từ 300.000đ - 500.000đ</a>
                        </div>
                        <div>
                            <a href=""><input type="checkbox"> Từ 500.000đ - 1 triệu</a>
                        </div>
                    </ul>
                </div>

                <div class="dir--pro">
                    <div id="title">CÁC LOẠI BÁNH</div>
                    <ul class="content">
                        <div>
                            <a href=""><input type="checkbox"> Bánh mì</a>
                        </div>
                        <div>
                            <a href=""><input type="checkbox"> Bánh kem</a>
                        </div>
                        <div>
                            <a href=""><input type="checkbox"> Bánh miếng</a>
                        </div>
                        <div>
                            <a href=""><input type="checkbox"> Bánh ngọt</a>
                        </div>
                        <div>
                            <a href=""><input type="checkbox"> Bánh mousse</a>
                        </div>
                        <div>
                            <a href=""><input type="checkbox"> Bánh khô</a>
                        </div>
                        <div>
                            <a href=""><input type="checkbox"> Bánh tráng miệng</a>
                        </div>
                    </ul>
                </div>
            </div>

            <ul class="products">
                <li>
                    <div class="product-item">
                        <div class="product-top">
                            <a href="">
                                <img src="../img/banh 1_3.jpg" alt="">
                            </a>
                        </div>
                        <div class="product-info">
                            <h3><a href="">Bánh Pana Cotta</a></h3>
                            <div class="pro--cost">
                                <span class="cost">22.000đ</span>
                            </div>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="product-item">
                        <div class="product-top">
                            <a href="">
                                <img src="../img/banh 2_3.jpg" alt="">
                            </a>
                        </div>
                        <div class="product-info">
                            <h3><a href="">Sữa chua</a></h3>
                            <div class="pro--cost">
                                <span class="cost">13.000đ</span>
                            </div>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="product-item">
                        <div class="product-top">
                            <a href="">
                                <img src="../img/banh 3_3.jpg" alt="">
                            </a>
                            <h4>-28%</h4>
                        </div>
                        <div class="product-info">
                            <h3><a href="">Caramen</a></h3>
                            <div class="pro--cost">
                                <span class="cost">13.000đ</span>
                                <strike>18.000đ</strike>
                            </div>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="product-item">
                        <div class="product-top">
                            <a href="">
                                <img src="../img/banh 4_3.jpg" alt="">
                            </a>
                        </div>
                        <div class="product-info">
                            <h3><a href="">Mousse Trà Xanh</a></h3>
                            <div class="pro--cost">
                                <span class="cost">31.000đ</span>
                            </div>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="product-item">
                        <div class="product-top">
                            <a href="">
                                <img src="../img/banh 1_4.jpg" alt="">
                            </a>
                            <h4>-21%</h4>
                        </div>
                        <div class="product-info">
                            <h3><a href="">Mousee Chanh Leo</a></h3>
                            <div class="pro--cost">
                                <span class="cost">31.000đ</span>
                                <strike>39.000đ</strike>
                            </div>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="product-item">
                        <div class="product-top">
                            <a href="">
                                <img src="../img/banh 2_4.jpg" alt="">
                            </a>
                        </div>
                        <div class="product-info">
                            <h3><a href="">Bánh Red Velvet</a></h3>
                            <div class="pro--cost">
                                <span class="cost">58.000đ</span>
                            </div>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="product-item">
                        <div class="product-top">
                            <a href="">
                                <img src="../img/banh 3_4.jpg" alt="">
                            </a>
                        </div>
                        <div class="product-info">
                            <h3><a href="">Bánh Tiramisu</a></h3>
                            <div class="pro--cost">
                                <span class="cost">36.000đ</span>
                            </div>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="product-item">
                        <div class="product-top">
                            <a href="">
                                <img src="../img/banh 4_4.jpg" alt="">
                            </a>
                            <h4>-10%</h4>
                        </div>
                        <div class="product-info">
                            <h3><a href="">Bánh Opera 90g</a></h3>
                            <div class="pro--cost">
                                <span class="cost">36.000đ</span>
                                <strike>39.000đ</strike>
                            </div>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="product-item">
                        <div class="product-top">
                            <a href="">
                                <img src="../img/banh 1_5.webp" alt="">
                            </a>
                            <span class="new">New</span>
                        </div>
                        <div class="product-info">
                            <h3><a href="">Bánh Su Kem Vali</a></h3>
                            <div class="pro--cost">
                                <span class="cost">29.000đ</span>
                            </div>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="product-item">
                        <div class="product-top">
                            <a href="">
                                <img src="../img/banh 2_5.jpg" alt="">
                            </a>
                        </div>
                        <div class="product-info">
                            <h3><a href="">Bánh Su Kem Socola</a></h3>
                            <div class="pro--cost">
                                <span class="cost">30.000đ</span>
                            </div>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="product-item">
                        <div class="product-top">
                            <a href="">
                                <img src="../img/banh 3_5.jpg" alt="">
                            </a>
                        </div>
                        <div class="product-info">
                            <h3><a href="">Bánh Muffi Socola</a></h3>
                            <div class="pro--cost">
                                <span class="cost">19.000đ</span>
                            </div>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="product-item">
                        <div class="product-top">
                            <a href="">
                                <img src="../img/banh 4_5.jpg" alt="">
                            </a>
                            <h4>-20%</h4>
                        </div>
                        <div class="product-info">
                            <h3><a href="">Bánh Gato Socola</a></h3>
                            <div class="pro--cost">
                                <span class="cost">40.000đ</span>
                                <strike>50.000đ</strike>
                            </div>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>

    <!-- <div class="danh_muc_sp">
        <a class="danh_muc" href="">1</a>
        <a class="danh_muc" href="home1.php">2</a>
    </div> -->
    <!-- </section> -->


    <footer>
        <div class="footer">
            <div id="footer">
                <div class="ft_pay">
                    <div>logo</div>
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

</html>